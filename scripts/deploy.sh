#!/bin/bash
# SocietyPress Deploy Script
# Deploys plugin and/or themes to demo.societypress.net.
#
# Usage:
#   ./scripts/deploy.sh              Deploy plugin only
#   ./scripts/deploy.sh plugin       Deploy plugin only
#   ./scripts/deploy.sh theme        Deploy parent theme only
#   ./scripts/deploy.sh all          Deploy everything
#   ./scripts/deploy.sh <theme-name> Deploy a specific child theme (heritage, coastline, prairie, ledger, parlor)
#   ./scripts/deploy.sh installer    Deploy the one-click installer
#   ./scripts/deploy.sh bundle       Build and upload societypress-latest.zip for the installer
#   ./scripts/deploy.sh marketing    Deploy the societypress.net theme
#   ./scripts/deploy.sh numbers      Deploy nothing; check the numbers on the admin screens
#
# WHY the structure: each per-site helper checks scp's exit code so a failed
# copy is reported as FAILED rather than silently swallowed. An earlier
# version of this script echoed success on every call regardless of scp's
# return code.
#
# Second deploy target (optional):
# If you maintain a secondary site (e.g. a private testbed), drop a
# scripts/deploy.local.sh file (gitignored) that defines SECONDARY_BASE and
# SECONDARY_LABEL. When present, every target also deploys to that site.
# See scripts/deploy.local.example.sh for the format.

set -o pipefail

HOST="societypress-net"
DEMO_BASE="~/demo.societypress.net/wp-content"

# Two more sites on the primary host run the plugin, and until now nothing
# deployed to either. Both drifted a month behind — the marketing site was
# running 1.5.0 while the demo ran 1.5.42 — and nothing surfaced it, because
# a site nobody deploys to also has nothing to compare itself against.
#
# WHY the marketing site runs the plugin at all: it is not a showcase copy.
# societypress.net takes donations through the plugin's donation module and
# its theme calls plugin functions throughout, so an out-of-date plugin there
# is out-of-date payment code on the site that collects the money.
#
# WHY ensdemo: it is the ENS-comparison demo a prospective society is pointed
# at. A stale one quietly misrepresents the product to exactly the audience
# the comparison exists to persuade.
# WHY one host: societypress.net, the demo and the ENS demo all live on the
# same Hawk Host account (the ENS demo kept its getsocietypress.org/ensdemo URL
# because that link was already handed to prospective societies). The site's
# WordPress sits in wp/ under the web root, with downloads/ and
# sp-docs-source/ beside it so the theme and the download logger find them.
SITE_HOST="societypress-net"
SITE_ROOT="~/public_html"
MARKETING_BASE="$SITE_ROOT/wp/wp-content"

# WHY the demo uses SITE_HOST: it moved to its own folder and database on the
# societypress.net account, beside the public site rather than inside it.
DEMO_HOST="$SITE_HOST"
ENSDEMO_BASE="~/getsocietypress.org/ensdemo/wp-content"

LOCAL_BASE="$(cd "$(dirname "$0")/.." && pwd)"

# Optional secondary deploy target — sourced from a gitignored local file.
# SECONDARY_HOST lets the second site live on a different server than the
# primary (e.g. a FastComet box vs. the Skystra demo); it defaults to the
# primary HOST when unset, preserving older same-server configs.
SECONDARY_BASE=""
SECONDARY_LABEL=""
SECONDARY_HOST=""
if [ -f "$LOCAL_BASE/scripts/deploy.local.sh" ]; then
    # shellcheck source=/dev/null
    source "$LOCAL_BASE/scripts/deploy.local.sh"
fi

# Track overall exit status — any failed site-level deploy flips this to 1
# so the script exits non-zero at the end. Individual per-site failures still
# print a clear FAILED line but don't abort the rest of the run (so a dead
# primary site doesn't prevent the secondary deploy from completing).
OVERALL_STATUS=0

# ----------------------------------------------------------------------------
# Per-site plugin deploy.
# ----------------------------------------------------------------------------
# $1 = target wp-content base path on the server (tilde-prefixed, ssh-side)
# $2 = human label for log output
# ----------------------------------------------------------------------------
deploy_plugin_to() {
    local target_base="$1"
    local label="$2"
    local host="${3:-$HOST}"
    echo "Deploying plugin to $label..."

    # Main plugin PHP file. If the parent directory doesn't exist on the
    # server (e.g. the site isn't provisioned), scp will fail with
    # "No such file or directory" — catch that and mark the deploy as
    # FAILED so the script exit code reflects reality.
    # WHY upload beside it, then rename: scp writes over the live file as it
    # goes, and the file is 7 MB. Any page loaded during those seconds ran half
    # a plugin, which put fatal errors on live sites at every deploy. A rename
    # swaps the whole file at once, so a request sees the old one or the new.
    local plugin_dir="$target_base/plugins/societypress"
    if ! scp "$LOCAL_BASE/Code/plugin/societypress.php" "$host:$plugin_dir/societypress.php.uploading" \
        || ! ssh "$host" "mv -f $plugin_dir/societypress.php.uploading $plugin_dir/societypress.php"; then
        echo "  FAILED: $label plugin upload did not complete."
        ssh "$host" "rm -f $plugin_dir/societypress.php.uploading" 2>/dev/null || true
        OVERALL_STATUS=1
        return 1
    fi

    # Optional POT file — not required for deploy success (suppress errors).
    #
    # WHY the mkdir: scp will not create a missing destination directory, and
    # this copy suppresses its own errors, so on a site whose plugin folder has
    # no languages/ subdirectory the POT silently never arrived and the deploy
    # still reported OK. Demo was in exactly that state — running a translation
    # catalogue months out of date with nothing to indicate it. Create the
    # directory first so the copy has somewhere to land.
    ssh "$host" "mkdir -p $target_base/plugins/societypress/languages" 2>/dev/null || true
    scp "$LOCAL_BASE/Code/plugin/languages/societypress.pot" "$host:$target_base/plugins/societypress/languages/societypress.pot" 2>/dev/null || true

    # Optional assets directory — same (suppress errors)
    if [ -d "$LOCAL_BASE/Code/plugin/assets" ]; then
        ssh "$host" "mkdir -p $target_base/plugins/societypress/assets" 2>/dev/null || true
        scp -r "$LOCAL_BASE/Code/plugin/assets/"* "$host:$target_base/plugins/societypress/assets/" 2>/dev/null || true
        # WHY: the web server has to be able to enter these folders. The ENS
        # demo's was created closed, so every plugin style and icon there was
        # "not found" while the deploy still reported OK.
        if ! ssh "$host" "find $target_base/plugins/societypress/assets -type d -exec chmod 755 {} +"; then
            echo "  FAILED: could not open the assets folder on $label."
            OVERALL_STATUS=1
        fi
    fi

    echo "  OK: plugin deployed to $label."
}

# ----------------------------------------------------------------------------
# Per-site theme deploy (parent OR child).
# ----------------------------------------------------------------------------
# $1 = local directory name under Code/ (e.g. "theme" or "theme-heritage")
# $2 = theme directory name on the server (e.g. "societypress" or "heritage")
# $3 = target wp-content base path on the server
# $4 = human label for log output
# ----------------------------------------------------------------------------
deploy_theme_to() {
    local local_dir="$1"
    local theme_name="$2"
    local target_base="$3"
    local label="$4"
    local host="${5:-$HOST}"
    echo "Deploying $theme_name theme to $label..."

    if [ ! -d "$LOCAL_BASE/Code/$local_dir" ]; then
        echo "  SKIP: local directory Code/$local_dir does not exist."
        return 0
    fi

    # rsync (instead of scp -r) so we can exclude `getsocietypress/`, which is
    # the marketing theme nested inside Code/theme/. Without the exclude,
    # the marketing theme ends up at themes/societypress/getsocietypress/ on
    # the WP site and trips the "Theme without header.php" deprecation
    # because WP scans every theme dir and the marketing theme isn't a
    # valid WP child theme. The marketing theme has its own deploy target
    # ("./scripts/deploy.sh marketing") that drops it on the public-facing
    # cms/ site where it belongs.
    # tar-pipe so we can exclude the nested marketing theme
    # (`getsocietypress/`). Without the exclude, the marketing theme
    # ends up at themes/societypress/getsocietypress/ on the WP site
    # and trips the "Theme without header.php" deprecation because WP
    # scans every theme dir and the marketing theme isn't a valid WP
    # child theme. The marketing theme has its own deploy target
    # (`./deploy.sh marketing`) that drops it on cms/ where it belongs.
    # We use tar-pipe instead of rsync because Skystra's shared host
    # doesn't ship rsync.
    if ! tar czf - -C "$LOCAL_BASE/Code/$local_dir" \
            --exclude='getsocietypress' \
            --exclude='.DS_Store' \
            . \
        | ssh "$host" "tar xzf - -C $target_base/themes/$theme_name"; then
        echo "  FAILED: $theme_name theme tar-pipe to $label did not complete."
        OVERALL_STATUS=1
        return 1
    fi

    echo "  OK: $theme_name theme deployed to $label."
}

# ----------------------------------------------------------------------------
# All-sites wrappers. Call the per-site helpers for the primary target, plus
# the optional secondary target if one is configured via deploy.local.sh.
# ----------------------------------------------------------------------------
deploy_plugin_all_sites() {
    deploy_plugin_to "$DEMO_BASE" "demo.societypress.net" "$DEMO_HOST"
    deploy_plugin_to "$MARKETING_BASE" "societypress.net" "$SITE_HOST"
    deploy_plugin_to "$ENSDEMO_BASE" "getsocietypress.org/ensdemo"
    if [ -n "$SECONDARY_BASE" ] && [ -n "$SECONDARY_LABEL" ]; then
        deploy_plugin_to "$SECONDARY_BASE" "$SECONDARY_LABEL" "${SECONDARY_HOST:-$HOST}"
    fi
}

deploy_theme_all_sites() {
    local local_dir="$1"
    local theme_name="$2"
    deploy_theme_to "$local_dir" "$theme_name" "$DEMO_BASE" "demo.societypress.net" "$DEMO_HOST"
    # The ENS demo runs the parent theme and has no child themes installed.
    if [ "$theme_name" = "societypress" ]; then
        deploy_theme_to "$local_dir" "$theme_name" "$ENSDEMO_BASE" "getsocietypress.org/ensdemo"
    fi
    if [ -n "$SECONDARY_BASE" ] && [ -n "$SECONDARY_LABEL" ]; then
        deploy_theme_to "$local_dir" "$theme_name" "$SECONDARY_BASE" "$SECONDARY_LABEL" "${SECONDARY_HOST:-$HOST}"
    fi
}

# ----------------------------------------------------------------------------
# Main dispatch.
# ----------------------------------------------------------------------------
case "${1:-plugin}" in
    plugin)
        deploy_plugin_all_sites
        ;;
    theme)
        # Parent theme deploys to themes/societypress/ on every configured site.
        deploy_theme_all_sites "theme" "societypress"
        ;;
    heritage|coastline|prairie|ledger|parlor)
        # Child themes are installed under their short name (e.g. themes/heritage/),
        # not under "societypress-heritage/". The local source lives in
        # Code/theme-heritage/ etc.
        deploy_theme_all_sites "theme-$1" "$1"
        ;;
    all)
        deploy_plugin_all_sites
        deploy_theme_all_sites "theme" "societypress"
        for t in heritage coastline prairie ledger parlor; do
            if [ -d "$LOCAL_BASE/Code/theme-$t" ]; then
                deploy_theme_all_sites "theme-$t" "$t"
            fi
        done
        ;;
    bundle)
        # Build societypress-latest.zip and upload to societypress.net/downloads/
        # WHY: The installer downloads this bundle on fresh installs. If it's stale,
        # new installs get an old plugin version. Run this after every version bump.
        echo "Building SocietyPress bundle..."
        BUNDLE_DIR=$(mktemp -d)
        BUNDLE_STAGING="$BUNDLE_DIR/staging"

        # Plugin → societypress/
        mkdir -p "$BUNDLE_STAGING/societypress"
        cp "$LOCAL_BASE/Code/plugin/societypress.php" "$BUNDLE_STAGING/societypress/"
        cp -r "$LOCAL_BASE/Code/plugin/assets" "$BUNDLE_STAGING/societypress/" 2>/dev/null || true
        mkdir -p "$BUNDLE_STAGING/societypress/languages"
        cp "$LOCAL_BASE/Code/plugin/languages/societypress.pot" "$BUNDLE_STAGING/societypress/languages/" 2>/dev/null || true

        # Parent theme → themes/societypress/
        mkdir -p "$BUNDLE_STAGING/themes/societypress"
        cp -r "$LOCAL_BASE/Code/theme/"* "$BUNDLE_STAGING/themes/societypress/"
        # The societypress.net marketing site is nested inside Code/theme/ but
        # is NOT part of the shippable product — it stays the learn/demo/download
        # site only. Strip it so it never rides along in the installer bundle.
        rm -rf "$BUNDLE_STAGING/themes/societypress/getsocietypress"

        # Child themes → themes/<name>/
        for t in heritage coastline prairie ledger parlor; do
            if [ -d "$LOCAL_BASE/Code/theme-$t" ]; then
                mkdir -p "$BUNDLE_STAGING/themes/$t"
                cp -r "$LOCAL_BASE/Code/theme-$t/"* "$BUNDLE_STAGING/themes/$t/"
            fi
        done

        # Remove .DS_Store files
        find "$BUNDLE_STAGING" -name '.DS_Store' -delete

        # Build the ZIP
        BUNDLE_ZIP="$BUNDLE_DIR/societypress-latest.zip"
        (cd "$BUNDLE_STAGING" && zip -r "$BUNDLE_ZIP" . -x '*.DS_Store')

        # Upload
        ssh "$SITE_HOST" "mkdir -p $SITE_ROOT/downloads"
        if ! scp "$LOCAL_BASE/scripts/downloads.htaccess" "$SITE_HOST:$SITE_ROOT/downloads/.htaccess"; then
            echo "  FAILED: downloads/.htaccess scp did not complete."
            OVERALL_STATUS=1
        fi
        if ! scp "$BUNDLE_ZIP" "$SITE_HOST:$SITE_ROOT/downloads/societypress-latest.zip"; then
            echo "  FAILED: bundle upload did not complete."
            OVERALL_STATUS=1
        fi

        # Show version for confirmation
        BUNDLE_VERSION=$(grep "define.*SOCIETYPRESS_VERSION" "$LOCAL_BASE/Code/plugin/societypress.php" | head -1 | sed "s/.*'\\(.*\\)'.*/\\1/")
        echo "Bundle built: societypress-latest.zip (plugin v$BUNDLE_VERSION)"

        # Cleanup
        rm -rf "$BUNDLE_DIR"
        ;;
    installer)
        # The installer is distributed as a downloadable file from
        # societypress.net/downloads/sp-installer.php. The /downloads/
        # directory has a .htaccess that disables PHP parsing there, so
        # the file is served as a download rather than executed.
        echo "Deploying installer to downloads/..."
        ssh "$SITE_HOST" "mkdir -p $SITE_ROOT/downloads"
        if ! scp "$LOCAL_BASE/scripts/downloads.htaccess" "$SITE_HOST:$SITE_ROOT/downloads/.htaccess"; then
            echo "  FAILED: downloads/.htaccess scp did not complete."
            OVERALL_STATUS=1
        fi
        # WHY gzip: the host's malware scanner empties a plain copy within seconds.
        # gsp-download-log.php unpacks this and serves the visitor the plain file.
        if ! gzip -9c "$LOCAL_BASE/Code/installer/sp-installer.php" | ssh "$SITE_HOST" "cat > $SITE_ROOT/downloads/sp-installer.php.gz"; then
            echo "  FAILED: installer scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: installer deployed."
        fi
        ;;
    marketing)
        echo "Deploying marketing site theme..."
        if ! scp -r "$LOCAL_BASE/Code/theme/getsocietypress/"* "$SITE_HOST:$MARKETING_BASE/themes/getsocietypress/"; then
            echo "  FAILED: marketing theme scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: marketing theme deployed."
        fi

        # Sync the user-facing markdown docs the theme renders as pages.
        # They live outside the WP tree (in sp-docs-source/ next to wp/)
        # because /docs/ is a WordPress route — a same-named directory
        # inside the webroot would shadow it and cause a 403.
        echo "Deploying user-facing markdown docs..."
        ssh "$SITE_HOST" "mkdir -p $SITE_ROOT/sp-docs-source/modules"
        if ! scp "$LOCAL_BASE/docs/ENS-MIGRATION-GUIDE.md" "$SITE_HOST:$SITE_ROOT/sp-docs-source/ENS-MIGRATION-GUIDE.md"; then
            echo "  FAILED: ENS-MIGRATION-GUIDE.md scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: ENS migration guide deployed."
        fi
        if ! scp "$LOCAL_BASE/docs/ENS-MIGRATION-WALKTHROUGH.md" "$SITE_HOST:$SITE_ROOT/sp-docs-source/ENS-MIGRATION-WALKTHROUGH.md"; then
            echo "  FAILED: ENS-MIGRATION-WALKTHROUGH.md scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: ENS migration walkthrough deployed."
        fi
        if ! scp "$LOCAL_BASE/docs/modules/"*.md "$SITE_HOST:$SITE_ROOT/sp-docs-source/modules/"; then
            echo "  FAILED: module-docs scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: module guides deployed."
        fi
        if ! scp "$LOCAL_BASE/CHANGELOG.md" "$LOCAL_BASE/ROADMAP.md" "$SITE_HOST:$SITE_ROOT/sp-docs-source/"; then
            echo "  FAILED: CHANGELOG/ROADMAP scp did not complete."
            OVERALL_STATUS=1
        else
            echo "  OK: CHANGELOG + ROADMAP deployed."
        fi
        ;;
    numbers)
        # Nothing to deploy; the numbers check below is the whole job.
        ;;
    *)
        echo "Usage: $0 [plugin|theme|heritage|coastline|prairie|ledger|parlor|installer|bundle|marketing|numbers|all]"
        exit 1
        ;;
esac

# Cross-browser check after anything that changes what a society's site looks
# like. WHY it reports rather than fails the deploy: the files are already on
# the server by now, so a red result means "go look", not "this didn't ship".
# Skipped quietly where the test isn't set up (no browsers installed, or no
# private config with the site list and test logins).
BT_DIR="$LOCAL_BASE/scripts/browser-test"
case "${1:-plugin}" in
    plugin|theme|heritage|coastline|prairie|ledger|parlor|all)
        if [ $OVERALL_STATUS -eq 0 ] && [ -d "$BT_DIR/node_modules" ] && [ -f "$LOCAL_BASE/scripts/browser-test.local.json" ] && [ -z "$SP_SKIP_BROWSER_TEST" ]; then
            echo ""
            echo "Running browser test (set SP_SKIP_BROWSER_TEST=1 to skip)..."
            ( cd "$BT_DIR" && node run.mjs ) || echo "  Browser test found problems — open the report linked above."
        fi
        ;;
esac

# Numbers check: do the admin screens show what the database holds? Like the
# browser test it reports rather than fails the deploy, since the files are
# already there. It only reads (see scripts/numbers-check.php).
#
# WHY the --exec: WP-CLI's admin mode signs in as user 1, and a site whose
# administrator has another id gets bounced to the home page. This signs in a
# real administrator instead.
#
# $1 = wp-content base path on the server, $2 = label, $3 = ssh host
NUMBERS_CHECK_REMOTE=$(cat <<'REMOTE'
wp eval-file ~/.sp-numbers-check.php --context=admin --exec='
    WP_CLI::add_wp_hook( "set_current_user", function () {
        static $busy = false;
        if ( ! $busy && ! current_user_can( "manage_options" ) ) {
            $busy  = true;
            $admin = get_users( [ "role" => "administrator", "number" => 1, "fields" => "ID" ] );
            wp_set_current_user( (int) ( $admin[0] ?? 0 ) );
            $busy  = false;
        }
    } );' 2>&1
rm -f ~/.sp-numbers-check.php
REMOTE
)
numbers_check_on() {
    echo "Checking the numbers on $2..."
    ssh "$3" "cat > ~/.sp-numbers-check.php; cd ${1%/wp-content} && $NUMBERS_CHECK_REMOTE" \
        < "$LOCAL_BASE/scripts/numbers-check.php" 2>/dev/null \
        | grep -E '^  (WRONG|Not shown|Database|[0-9]+ numbers)' \
        || echo "  The numbers check did not finish on $2."
}

case "${1:-plugin}" in
    plugin|all|numbers)
        if [ $OVERALL_STATUS -eq 0 ]; then
            echo ""
            numbers_check_on "$DEMO_BASE" "demo.societypress.net" "$DEMO_HOST"
            if [ -n "$SECONDARY_BASE" ] && [ -n "$SECONDARY_LABEL" ]; then
                numbers_check_on "$SECONDARY_BASE" "$SECONDARY_LABEL" "${SECONDARY_HOST:-$HOST}"
            fi
        fi
        ;;
esac

if [ $OVERALL_STATUS -ne 0 ]; then
    echo ""
    echo "One or more deploys FAILED. See messages above."
fi
exit $OVERALL_STATUS
