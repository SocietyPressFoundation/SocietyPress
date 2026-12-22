<?php
/**
 * getsocietypress Theme Functions
 *
 * Sets up the theme: enqueues styles and fonts, registers nav menus,
 * disables the block editor, and configures theme supports.
 *
 * This is a classic PHP theme — no Gutenberg, no FSE, no theme.json.
 *
 * @package getsocietypress
 * @version 0.02d
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme Setup
 *
 * Runs on 'after_setup_theme' — registers all the core features WordPress
 * needs to know about: title tag, thumbnails, menus, custom logo, HTML5
 * markup, and content width.
 */
function gsp_theme_setup() {
    /* Let WordPress manage the document <title> tag */
    add_theme_support( 'title-tag' );

    /* Enable featured images on posts and pages */
    add_theme_support( 'post-thumbnails' );

    /* Advertise the blog's RSS feeds in <head> so feed readers find them */
    add_theme_support( 'automatic-feed-links' );

    /* Custom logo support for the site header */
    add_theme_support( 'custom-logo', array(
        'height'      => 72,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    /* HTML5 markup for search forms, comments, galleries, etc. */
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    /* Register navigation menus */
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'getsocietypress' ),
        'footer'  => __( 'Footer Navigation', 'getsocietypress' ),
    ) );

    /* Set the content width for embeds and images */
    if ( ! isset( $GLOBALS['content_width'] ) ) {
        $GLOBALS['content_width'] = 1200;
    }
}
add_action( 'after_setup_theme', 'gsp_theme_setup' );


/**
 * Enqueue Styles and Scripts
 *
 * Loads the Inter font from Google Fonts, the theme stylesheet, and
 * the theme's vanilla JS file. No jQuery, no frameworks — ever.
 */
function gsp_enqueue_assets() {
    /* Google Fonts — Inter, weights 300–800 */
    wp_enqueue_style(
        'gsp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
        array(),
        null
    );

    /* Main theme stylesheet */
    wp_enqueue_style(
        'gsp-style',
        get_stylesheet_uri(),
        array( 'gsp-google-fonts' ),
        wp_get_theme()->get( 'Version' )
    );

    /* Theme JavaScript — vanilla JS, no jQuery dependency */
    wp_enqueue_script(
        'gsp-theme-js',
        get_template_directory_uri() . '/js/theme.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'gsp_enqueue_assets' );


/**
 * Disable the Block Editor (Gutenberg) Entirely
 *
 * SocietyPress uses the classic editor. The block editor, Full Site Editing,
 * and theme.json are all prohibited per CLAUDE.md. These filters ensure
 * the block editor never loads for any post type.
 */
add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_block_editor_for_post_type', '__return_false' );

/* Remove block-related inline CSS that WordPress injects by default */
function gsp_remove_block_css() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-blocks-style' );
    wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'gsp_remove_block_css', 100 );


/**
 * Disable WordPress Emojis
 *
 * We don't need the emoji scripts and styles — they add extra HTTP
 * requests for functionality the site doesn't use.
 */
function gsp_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'gsp_disable_emojis' );


/**
 * Clean Up wp_head
 *
 * Remove unnecessary meta tags and links that WordPress outputs by default.
 * Keeps the markup clean and reduces information leakage.
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );


/**
 * Custom Nav Walker — Bare Links with Drop Down Menus
 *
 * Outputs plain <a> tags for top-level links (no <li>/<ul> chrome, so the
 * existing flat-row CSS keeps working). A top-level item that has children
 * is rendered as a drop down: a category <button> that toggles a panel of
 * child links beneath it. The parent label is a category, not a
 * destination — its children carry the real pages — so it's a button, not
 * a link, which keeps keyboard and screen-reader behavior honest.
 *
 * Only one level of nesting is supported (matching the 'depth' => 2 cap in
 * header.php); deeper trees would need additional markup.
 *
 * NOTE on OOP exception: the rest of this theme is function-based per
 * the project convention. A class is required here only because
 * WordPress's wp_nav_menu() Walker API mandates a class that extends
 * Walker_Nav_Menu — there is no function-based alternative.
 */
class GSP_Nav_Walker extends Walker_Nav_Menu {

    /**
     * Open a menu item. Drop down parents become a disclosure button wrapped
     * in a .nav-dropdown container; everything else is a bare <a>.
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $item_classes = (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $item_classes, true );
        $state        = array();

        /* Carry over WordPress built-in current-page CSS classes so theme CSS can target them */
        if ( in_array( 'current-menu-item', $item_classes, true ) ) {
            $state[] = 'current';
            $state[] = 'current-menu-item';
        }
        if ( in_array( 'current-menu-ancestor', $item_classes, true ) ) {
            $state[] = 'current-menu-ancestor';
        }
        if ( in_array( 'current-menu-parent', $item_classes, true ) ) {
            $state[] = 'current-menu-parent';
        }

        if ( 0 === $depth && $has_children ) {
            $panel_id     = 'nav-dd-' . $item->ID;
            $toggle_class = trim( 'nav-dropdown__toggle ' . implode( ' ', $state ) );
            /* Store panel id so start_lvl() can emit the matching id attribute. */
            if ( $args ) {
                $args->current_panel_id = $panel_id;
            }
            $output .= '<div class="nav-dropdown">';
            $output .= '<button type="button" class="' . esc_attr( $toggle_class ) . '" aria-expanded="false" aria-haspopup="menu" aria-controls="' . esc_attr( $panel_id ) . '">';
            $output .= esc_html( $item->title );
            $output .= '<span class="nav-dropdown__caret" aria-hidden="true"></span>';
            $output .= '</button>';
            return;
        }

        $class_attr = $state ? ' class="' . esc_attr( implode( ' ', $state ) ) . '"' : '';
        $output    .= '<a href="' . esc_url( $item->url ) . '"' . $class_attr . '>' . esc_html( $item->title ) . '</a>';
    }

    /* Close the .nav-dropdown wrapper opened for a drop down parent. */
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
            $output .= '</div>';
        }
    }

    /* The drop down panel that holds the child links. */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $panel_id = ( $args && ! empty( $args->current_panel_id ) ) ? $args->current_panel_id : '';
        $id_attr  = $panel_id ? ' id="' . esc_attr( $panel_id ) . '"' : '';
        $output  .= '<div class="nav-dropdown__menu"' . $id_attr . '>';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</div>';
    }
}


/**
 * Customizer — Announcement Bar
 *
 * Adds a "Site Announcement" section to Appearance > Customize with:
 * - Enable/disable toggle
 * - Text field for the announcement message
 *
 * When disabled (or empty), the bar simply doesn't render in header.php.
 */
function gsp_customizer_announcement( $wp_customize ) {

    /* Section */
    $wp_customize->add_section( 'gsp_announcement', array(
        'title'    => __( 'Site Announcement', 'getsocietypress' ),
        'priority' => 30,
    ) );

    /* Enable toggle */
    $wp_customize->add_setting( 'gsp_announce_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ) );

    $wp_customize->add_control( 'gsp_announce_enabled', array(
        'label'   => __( 'Show announcement bar', 'getsocietypress' ),
        'section' => 'gsp_announcement',
        'type'    => 'checkbox',
    ) );

    /* Hero badge text — the small pill above the hero headline */
    $wp_customize->add_setting( 'gsp_hero_badge', array(
        'default'           => 'Open Source & Free',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'gsp_hero_badge', array(
        'label'       => __( 'Hero badge text', 'getsocietypress' ),
        'description' => __( 'The small label above the homepage headline (e.g. "Open Source & Free"). Leave blank to hide.', 'getsocietypress' ),
        'section'     => 'gsp_announcement',
        'type'        => 'text',
    ) );

    /* Announcement text */
    $wp_customize->add_setting( 'gsp_announce_text', array(
        'default'           => 'SocietyPress is here — a free, open-source platform for genealogical societies.',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'gsp_announce_text', array(
        'label'   => __( 'Announcement text', 'getsocietypress' ),
        'section' => 'gsp_announcement',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'gsp_customizer_announcement' );


/**
 * Custom Excerpt Length
 *
 * Keep excerpts concise for the "Latest Updates" cards on the homepage.
 */
function gsp_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'gsp_excerpt_length' );


/**
 * Current SocietyPress plugin version.
 *
 * Reads the version from the SocietyPress plugin running on this same site.
 * deploy.sh ships the plugin here in the same run that rebuilds
 * downloads/societypress-latest.zip, so the installed plugin and the bundle
 * people download carry the same number.
 *
 * WHY not a hardcoded string: this used to return a literal that had to be
 * hand-edited on every release. Nobody did, and the download and features
 * pages advertised 1.1.11 while the bundle held 1.5.66 — fifty-five releases
 * stale. Reading the constant means the number can't drift.
 *
 * The literal below is only a fallback for when the plugin is deactivated
 * (e.g. mid-update). It may lag; that's acceptable for a rare edge case.
 *
 * We used to fetch this from GitHub's API, but the repo is private so the
 * request always fell through to the fallback anyway.
 *
 * Returns the version as a plain string (e.g. "1.5.66"), no "v" prefix.
 */
function gsp_get_sp_version() {
    if ( defined( 'SOCIETYPRESS_VERSION' ) ) {
        return SOCIETYPRESS_VERSION;
    }
    return '1.5.68';
}


/**
 * Recent GitHub releases for the SocietyPress repo.
 *
 * Powers the "Recently Shipped" section on the homepage. Cached for 6
 * hours so the homepage doesn't hit the GitHub API on every load (and
 * GitHub's anonymous rate limit is 60 req/hr — easily exceeded
 * without caching). On API failure, caches an empty array briefly so
 * a transient outage doesn't hammer the API on every page hit.
 *
 * Returns an array of release objects with: tag, name, date, url, body.
 * Skips drafts and prereleases. Limit defaults to 3 cards.
 */
function gsp_get_github_releases( int $limit = 3 ): array {
    $cached = get_transient( 'gsp_github_releases' );
    if ( false !== $cached && is_array( $cached ) ) {
        return array_slice( $cached, 0, $limit );
    }

    $response = wp_remote_get(
        'https://api.github.com/repos/SocietyPressFoundation/SocietyPress/releases?per_page=10',
        array(
            'timeout' => 5,
            'headers' => array( 'Accept' => 'application/vnd.github+json' ),
        )
    );

    if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        set_transient( 'gsp_github_releases', array(), 15 * MINUTE_IN_SECONDS );
        return array();
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( ! is_array( $data ) ) {
        set_transient( 'gsp_github_releases', array(), 15 * MINUTE_IN_SECONDS );
        return array();
    }

    $releases = array();
    foreach ( $data as $r ) {
        if ( ! empty( $r['draft'] ) || ! empty( $r['prerelease'] ) ) {
            continue;
        }
        $releases[] = array(
            'tag'  => (string) ( $r['tag_name']     ?? '' ),
            'name' => (string) ( $r['name']         ?? '' ),
            'date' => (string) ( $r['published_at'] ?? '' ),
            'url'  => (string) ( $r['html_url']     ?? '' ),
            'body' => (string) ( $r['body']         ?? '' ),
        );
    }

    set_transient( 'gsp_github_releases', $releases, 6 * HOUR_IN_SECONDS );
    return array_slice( $releases, 0, $limit );
}


/**
 * Download URL for the latest SocietyPress bundle.
 *
 * The bundle lives at /downloads/societypress-latest.zip on this domain and
 * is rebuilt by scripts/deploy.sh bundle. Centralized here so every page can
 * link to the same URL without hardcoding.
 */
function gsp_get_download_url() {
    return home_url( '/downloads/societypress-latest.zip' );
}


/**
 * Download URL for the one-click installer.
 *
 * Lives at /downloads/sp-installer.php. The /downloads/ directory has an
 * .htaccess that disables PHP parsing and forces Content-Disposition:
 * attachment, so clicking this link downloads the file instead of running it.
 */
function gsp_get_installer_url() {
    return home_url( '/downloads/sp-installer.php' );
}


/**
 * SocietyPress Hosting plans — the single source of truth for prices.
 *
 * WHY one function: prices appear on the Hosting page, on the download
 * page's "Two ways" cards ("from $15/month") and on the homepage. Keeping
 * them here means a price change is one edit, not a hunt through templates
 * that is guaranteed to miss one.
 *
 * Tiers follow membership size because that is how boards already think
 * about cost (and how ENS-R bills them), so the comparison is instant.
 * Annual price = ten months: "two months free" for societies that pay once
 * a year at the board meeting, which is most of them.
 *
 * The SOFTWARE is free either way. These prices are for the hosting
 * service only — Stricklin Development, LLC runs the servers, updates,
 * backups and support.
 *
 * Email: mailboxes are capped per tier and count toward storage, while
 * forwarders are unlimited. WHY: every hosted society shares one IP address
 * on the reseller server, so a single stolen mailbox password that starts
 * sending spam gets that IP blocklisted for EVERY society's dues reminders
 * and newsletters. Forwarders (president@ → the president's own inbox) have
 * no password to steal, use no storage, and are what most societies want.
 *
 * @return array[] Each plan: name, whmcs_pid, members, monthly, annual, storage, mailboxes.
 */
function gsp_get_hosting_plans(): array {
    return array(
        array(
            'name'    => 'Small Society',
            'whmcs_pid' => 1,
            'members' => 'Up to 250 members',
            'monthly' => 15,
            'annual'  => 150,
            'storage' => '5 GB',
            'mailboxes' => 10,
        ),
        array(
            'name'    => 'Growing Society',
            'whmcs_pid' => 2,
            'members' => '250 to 750 members',
            'monthly' => 25,
            'annual'  => 250,
            'storage' => '10 GB',
            'mailboxes' => 25,
        ),
        array(
            'name'    => 'Large Society',
            'whmcs_pid' => 3,
            'members' => 'More than 750 members',
            'monthly' => 40,
            'annual'  => 400,
            'storage' => '20 GB',
            'mailboxes' => 50,
        ),
    );
}


/**
 * Lowest monthly hosting price, for "from $15/month" copy.
 *
 * Derived from gsp_get_hosting_plans() so the teaser can never quote a
 * price the Hosting page doesn't offer.
 */
function gsp_get_hosting_from_price(): int {
    return (int) min( wp_list_pluck( gsp_get_hosting_plans(), 'monthly' ) );
}


/**
 * Last day the done-for-you move-in service is offered (Y-m-d).
 *
 * WHY a deadline: the migration service exists for the wave of societies
 * leaving ENS before ENS-C shuts down on 2027-05-31. Charles doesn't want to
 * be doing hand migrations indefinitely. After this date the offer drops off
 * the Hosting page by itself; the free self-serve spreadsheet import remains.
 * To extend the offer, change this date — nothing else.
 */
function gsp_get_hosting_migration_deadline(): string {
    return '2027-05-31';
}


/**
 * Is the done-for-you move-in service still offered today?
 *
 * Compared in the site's own timezone so the offer runs through the whole
 * last day, not until midnight UTC.
 */
function gsp_hosting_migration_offer_open(): bool {
    return current_time( 'Y-m-d' ) <= gsp_get_hosting_migration_deadline();
}


/**
 * Human-readable migration deadline, e.g. "May 31, 2027".
 */
function gsp_get_hosting_migration_deadline_label(): string {
    return wp_date( 'F j, Y', strtotime( gsp_get_hosting_migration_deadline() . ' 12:00:00' ) );
}


/**
 * Order page for one hosting plan in the WHMCS billing portal.
 *
 * WHY per plan: the visitor has already picked a plan on the Hosting page,
 * so the button should land on that plan's order form, not make them choose
 * again. The product ID is WHMCS's own and lives with the plan in
 * gsp_get_hosting_plans(). Orders wait for manual approval in WHMCS before
 * any hosting account is created.
 *
 * @param int $whmcs_pid WHMCS product ID.
 */
function gsp_get_hosting_order_url( int $whmcs_pid ): string {
    return 'https://account.societypress.net/cart.php?a=add&pid=' . $whmcs_pid;
}


/**
 * Community Pulse dashboard widget.
 *
 * Three-panel "what's happening in the forums" widget registered on the
 * WordPress admin Dashboard. Answers the three questions a moderator has
 * when they log in:
 *
 *   - What are people SAYING?       — latest topics & replies
 *   - What are they ASKING?          — unanswered topics
 *   - What are they TALKING ABOUT?   — most active threads (last 30 days)
 *
 * Gated to users with the `moderate` capability (bbPress moderators) and
 * to administrators. Regular members don't see it when they log in — they
 * have no reason to look at a moderation-oriented dashboard panel.
 *
 * Queries hit bbPress's native post types (topic, reply) and postmeta
 * (_bbp_reply_count, _bbp_last_active_time). No caching layer — the
 * dashboard is admin-side and the query volume is trivial.
 */
function gsp_dashboard_pulse_render() {
    // Defense in depth: gsp_register_dashboard_widgets() already gates the
    // callback registration on these caps, but a second check here means
    // the query-and-render path is safe even if the function is ever
    // called directly (e.g. by a misconfigured AJAX hook).
    if ( ! current_user_can( 'moderate' ) && ! current_user_can( 'manage_options' ) ) {
        return;
    }
    global $wpdb;

    // Latest 6 posts (topics + replies). 6 fits the widget column without scrolling.
    $saying = $wpdb->get_results(
        "SELECT ID, post_type, post_title, post_date, post_parent, post_author
           FROM {$wpdb->posts}
          WHERE post_type IN ('topic', 'reply')
            AND post_status = 'publish'
          ORDER BY post_date DESC
          LIMIT 6"
    );

    // Unanswered topics.
    $asking = $wpdb->get_results(
        "SELECT p.ID, p.post_title, p.post_date, p.post_parent, p.post_author
           FROM {$wpdb->posts} p
      LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_bbp_reply_count'
          WHERE p.post_type = 'topic'
            AND p.post_status = 'publish'
            AND ( m.meta_value IS NULL OR m.meta_value = '0' )
          ORDER BY p.post_date DESC
          LIMIT 6"
    );

    // Most-replied-to topics, last 30 days.
    $talking = $wpdb->get_results(
        "SELECT p.ID, p.post_title, p.post_date, p.post_parent, p.post_author,
                CAST(rc.meta_value AS UNSIGNED) AS reply_count
           FROM {$wpdb->posts} p
           JOIN {$wpdb->postmeta} rc ON rc.post_id = p.ID AND rc.meta_key = '_bbp_reply_count'
           JOIN {$wpdb->postmeta} la ON la.post_id = p.ID AND la.meta_key = '_bbp_last_active_time'
          WHERE p.post_type = 'topic'
            AND p.post_status = 'publish'
            AND CAST(rc.meta_value AS UNSIGNED) > 0
            AND la.meta_value >= DATE_SUB( NOW(), INTERVAL 30 DAY )
          ORDER BY reply_count DESC, la.meta_value DESC
          LIMIT 6"
    );

    /* Inline styles — kept here so the widget is self-contained.
       Using admin-compatible tokens (not our marketing theme's CSS vars)
       so the widget looks native inside /wp-admin/. */
    ?>
    <style>
        .gsp-pulse { margin: -12px; }
        .gsp-pulse__panel { border-top: 1px solid #dcdcde; padding: 10px 12px; }
        .gsp-pulse__panel:first-child { border-top: none; }
        .gsp-pulse__title { margin: 0 0 8px; font-size: 13px; font-weight: 600; color: #1d2327; text-transform: uppercase; letter-spacing: 0.04em; }
        .gsp-pulse__title small { display: block; font-size: 11px; font-weight: 400; color: #646970; text-transform: none; letter-spacing: 0; margin-top: 2px; }
        .gsp-pulse__list { list-style: none; padding: 0; margin: 0; }
        .gsp-pulse__item { padding: 6px 0; border-top: 1px solid #f0f0f1; }
        .gsp-pulse__item:first-child { border-top: none; }
        .gsp-pulse__link { display: block; color: #2271b1; text-decoration: none; font-weight: 500; line-height: 1.3; }
        .gsp-pulse__link:hover { color: #135e96; text-decoration: underline; }
        .gsp-pulse__meta { display: block; color: #646970; font-size: 11px; margin-top: 2px; }
        .gsp-pulse__meta a { color: #646970; text-decoration: none; }
        .gsp-pulse__meta a:hover { color: #135e96; }
        .gsp-pulse__count { background: #dcdcde; color: #1d2327; padding: 1px 6px; border-radius: 10px; font-size: 10px; margin-left: 4px; }
        .gsp-pulse__empty { color: #646970; font-size: 12px; font-style: italic; margin: 0; padding: 4px 0; }
        .gsp-pulse__footer { border-top: 1px solid #dcdcde; padding: 10px 12px; text-align: right; background: #f6f7f7; margin-top: 0; }
        .gsp-pulse__footer a { text-decoration: none; font-size: 12px; }
    </style>

    <div class="gsp-pulse">

        <!-- SAYING -->
        <div class="gsp-pulse__panel">
            <h3 class="gsp-pulse__title">
                <?php esc_html_e( 'What people are saying', 'getsocietypress' ); ?>
                <small><?php esc_html_e( 'Latest posts across every forum', 'getsocietypress' ); ?></small>
            </h3>
            <?php if ( ! empty( $saying ) ) : ?>
                <ul class="gsp-pulse__list">
                    <?php foreach ( $saying as $p ) : ?>
                        <?php gsp_dashboard_pulse_saying_row( $p ); ?>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="gsp-pulse__empty"><?php esc_html_e( 'Nothing posted yet.', 'getsocietypress' ); ?></p>
            <?php endif; ?>
        </div>

        <!-- ASKING -->
        <div class="gsp-pulse__panel">
            <h3 class="gsp-pulse__title">
                <?php esc_html_e( "What they're asking", 'getsocietypress' ); ?>
                <small><?php esc_html_e( 'Topics with no replies yet', 'getsocietypress' ); ?></small>
            </h3>
            <?php if ( ! empty( $asking ) ) : ?>
                <ul class="gsp-pulse__list">
                    <?php foreach ( $asking as $t ) : ?>
                        <?php gsp_dashboard_pulse_topic_row( $t ); ?>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="gsp-pulse__empty"><?php esc_html_e( 'No open questions right now.', 'getsocietypress' ); ?></p>
            <?php endif; ?>
        </div>

        <!-- TALKING ABOUT -->
        <div class="gsp-pulse__panel">
            <h3 class="gsp-pulse__title">
                <?php esc_html_e( "What they're talking about", 'getsocietypress' ); ?>
                <small><?php esc_html_e( 'Most active threads, last 30 days', 'getsocietypress' ); ?></small>
            </h3>
            <?php if ( ! empty( $talking ) ) : ?>
                <ul class="gsp-pulse__list">
                    <?php foreach ( $talking as $t ) : ?>
                        <?php gsp_dashboard_pulse_topic_row( $t, (int) $t->reply_count ); ?>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="gsp-pulse__empty"><?php esc_html_e( 'No active threads yet.', 'getsocietypress' ); ?></p>
            <?php endif; ?>
        </div>

        <div class="gsp-pulse__footer">
            <a href="<?php echo esc_url( home_url( '/forums/' ) ); ?>" target="_blank" rel="noopener">
                <?php esc_html_e( 'Open the forums', 'getsocietypress' ); ?> &rarr;
            </a>
        </div>

    </div>
    <?php
}

/**
 * Render one row of the SAYING panel (topics + replies, mixed).
 */
function gsp_dashboard_pulse_saying_row( $post ) {
    $author = get_the_author_meta( 'display_name', $post->post_author );

    $time_ago = function_exists( 'bbp_get_time_since' )
        ? bbp_get_time_since( get_gmt_from_date( $post->post_date ) )
        : human_time_diff( strtotime( $post->post_date ), time() ) . ' ago';

    if ( 'reply' === $post->post_type ) {
        $topic_id    = function_exists( 'bbp_get_reply_topic_id' )
            ? bbp_get_reply_topic_id( $post->ID )
            : $post->post_parent;
        $topic       = get_post( $topic_id );
        $topic_title = $topic ? $topic->post_title : '(topic)';
        $link        = function_exists( 'bbp_get_reply_url' )
            ? bbp_get_reply_url( $post->ID )
            : get_permalink( $topic_id );
        $action      = __( 'replied to', 'getsocietypress' );
    } else {
        $topic_title = $post->post_title;
        $link        = get_permalink( $post->ID );
        $action      = __( 'started', 'getsocietypress' );
    }
    ?>
    <li class="gsp-pulse__item">
        <a class="gsp-pulse__link" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $topic_title ); ?></a>
        <span class="gsp-pulse__meta">
            <?php echo esc_html( $author ); ?> <?php echo esc_html( $action ); ?> &middot; <?php echo esc_html( $time_ago ); ?>
        </span>
    </li>
    <?php
}

/**
 * Render one row of the ASKING or TALKING panel (topic-only).
 * Pass $reply_count to show it as a pill (used by TALKING).
 */
function gsp_dashboard_pulse_topic_row( $topic, $reply_count = null ) {
    $author = get_the_author_meta( 'display_name', $topic->post_author );
    $forum  = $topic->post_parent ? get_post( $topic->post_parent ) : null;
    $time_ago = function_exists( 'bbp_get_time_since' )
        ? bbp_get_time_since( get_gmt_from_date( $topic->post_date ) )
        : human_time_diff( strtotime( $topic->post_date ), time() ) . ' ago';
    ?>
    <li class="gsp-pulse__item">
        <a class="gsp-pulse__link" href="<?php echo esc_url( get_permalink( $topic->ID ) ); ?>">
            <?php echo esc_html( $topic->post_title ); ?>
            <?php if ( null !== $reply_count ) : ?>
                <span class="gsp-pulse__count"><?php echo (int) $reply_count; ?></span>
            <?php endif; ?>
        </a>
        <span class="gsp-pulse__meta">
            <?php if ( $forum ) : ?>
                <?php echo esc_html( $forum->post_title ); ?> &middot;
            <?php endif; ?>
            <?php echo esc_html( $author ); ?> &middot; <?php echo esc_html( $time_ago ); ?>
        </span>
    </li>
    <?php
}

/**
 * Register the widget on the admin dashboard.
 *
 * Gated: only moderators and administrators see the Community Pulse. Any
 * bbPress participant who logs into /wp-admin/ would otherwise see this,
 * and it's a moderation tool, not a member-facing surface.
 */
function gsp_register_dashboard_widgets() {
    if ( ! current_user_can( 'moderate' ) && ! current_user_can( 'manage_options' ) ) {
        return;
    }
    wp_add_dashboard_widget(
        'gsp_community_pulse',
        __( 'Community Pulse', 'getsocietypress' ),
        'gsp_dashboard_pulse_render'
    );
}
add_action( 'wp_dashboard_setup', 'gsp_register_dashboard_widgets' );


/**
 * Custom /sitemap.xml endpoint.
 *
 * WHY: WordPress 5.5+'s built-in /wp-sitemap.xml registers its providers on
 * the `init` action, but on this install the providers array comes back
 * empty (something in the load order on this host prevents
 * WP_Sitemaps::register_sitemaps() from running). That behavior is
 * hard to chase down remotely, so instead of fixing core we publish our
 * own sitemap — smaller, but sufficient for search engines on a
 * marketing site with mostly static pages.
 *
 * Rewrite maps /sitemap.xml -> index.php?gsp_sitemap=1. template_redirect
 * catches that query var, outputs the sitemap XML, and exits before WP
 * tries (and fails) to serve any template.
 */
function gsp_sitemap_rewrite_rules() {
    add_rewrite_rule( '^sitemap\.xml$', 'index.php?gsp_sitemap=1', 'top' );
}
add_action( 'init', 'gsp_sitemap_rewrite_rules' );

function gsp_sitemap_query_vars( $vars ) {
    $vars[] = 'gsp_sitemap';
    return $vars;
}
add_filter( 'query_vars', 'gsp_sitemap_query_vars' );

/*
 * Prevent WP's canonical redirect from adding a trailing slash to
 * /sitemap.xml — it would 301 the XML URL to /sitemap.xml/, which is
 * not a valid sitemap path for most crawlers even if the body is the
 * same XML. This runs early enough to short-circuit redirect_canonical.
 */
function gsp_sitemap_skip_canonical( $redirect_url ) {
    if ( get_query_var( 'gsp_sitemap' ) ) {
        return false;
    }
    return $redirect_url;
}
add_filter( 'redirect_canonical', 'gsp_sitemap_skip_canonical', 10, 1 );

function gsp_sitemap_render() {
    if ( ! get_query_var( 'gsp_sitemap' ) ) {
        return;
    }

    // Collect every public, published page + post. Forums and bbPress
    // topics get their own urlset so they appear in the crawl budget
    // alongside the static pages.
    $pages = get_posts( array(
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'numberposts'    => -1,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ) );
    $posts = get_posts( array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'numberposts'    => -1,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ) );
    $forums = get_posts( array(
        'post_type'      => 'forum',
        'post_status'    => 'publish',
        'numberposts'    => -1,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ) );
    $topics = get_posts( array(
        'post_type'      => 'topic',
        'post_status'    => 'publish',
        'numberposts'    => -1,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ) );

    $all = array_merge( $pages, $posts, $forums, $topics );

    // Priority/frequency hints. Homepage and hubs rank highest; deep
    // utility pages (privacy, terms) are lower-priority reference.
    $high_priority_slugs = array(
        'home', 'features', 'requirements', 'download', 'docs',
        'installation', 'setup', 'faq', 'ens-migration',
    );
    $low_priority_slugs = array(
        'privacy-policy', 'terms', 'accessibility', 'security-policy',
        'sitemap', 'status',
    );

    header( 'Content-Type: application/xml; charset=UTF-8' );
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // Homepage first, explicit so it gets the loudest priority even if
    // its post_date is older than recent changes.
    printf(
        "  <url>\n    <loc>%s</loc>\n    <priority>1.0</priority>\n    <changefreq>weekly</changefreq>\n  </url>\n",
        esc_url( home_url( '/' ) )
    );

    foreach ( $all as $p ) {
        // Skip the "home" page since we emitted home_url('/') already.
        if ( $p->post_name === 'home' ) {
            continue;
        }

        $priority = '0.6';
        if ( in_array( $p->post_name, $high_priority_slugs, true ) ) {
            $priority = '0.9';
        } elseif ( in_array( $p->post_name, $low_priority_slugs, true ) ) {
            $priority = '0.3';
        }

        // Forum topics decay — recent ones are more interesting than
        // months-old ones. Simple tier based on days since last modified.
        if ( 'topic' === $p->post_type ) {
            $days_old = ( time() - strtotime( $p->post_modified ) ) / DAY_IN_SECONDS;
            if ( $days_old > 90 ) {
                $priority = '0.3';
            } elseif ( $days_old > 30 ) {
                $priority = '0.5';
            } else {
                $priority = '0.7';
            }
        }

        $changefreq = 'monthly';
        if ( 'post' === $p->post_type || 'topic' === $p->post_type ) {
            $changefreq = 'weekly';
        }

        printf(
            "  <url>\n    <loc>%s</loc>\n    <lastmod>%s</lastmod>\n    <changefreq>%s</changefreq>\n    <priority>%s</priority>\n  </url>\n",
            esc_url( get_permalink( $p->ID ) ),
            esc_html( mysql2date( 'c', $p->post_modified_gmt ? $p->post_modified_gmt : $p->post_modified ) ),
            esc_html( $changefreq ),
            esc_html( $priority )
        );
    }

    echo '</urlset>';
    exit;
}
add_action( 'template_redirect', 'gsp_sitemap_render' );


/**
 * robots.txt enhancements.
 *
 * Points crawlers at our sitemap.xml (WP doesn't add this by default)
 * and disallows a few non-public paths that don't need crawling —
 * installer files, the wp-admin area (already default), and the
 * /feedback/ form since its only purpose is submission, not indexing.
 */
function gsp_robots_txt( $output, $public ) {
    if ( '0' === (string) $public ) {
        // Site is set to "Discourage search engines" — respect that.
        return $output;
    }
    $output .= "\nSitemap: " . home_url( '/sitemap.xml' ) . "\n";
    // WP core's robots_txt output already emits "Disallow: /cms/wp-admin/"
    // because siteurl is /cms (it respects the subdirectory install).
    // We only add what WP doesn't already cover.
    $output .= "Disallow: /cms/wp-includes/\n";
    $output .= "Disallow: /cms/xmlrpc.php\n";
    return $output;
}
add_filter( 'robots_txt', 'gsp_robots_txt', 10, 2 );


/**
 * Social meta tags — Open Graph and Twitter Card.
 *
 * Every page gets a meaningful title, description, type, URL, and
 * image for social-media shares (Facebook, LinkedIn, Twitter/X,
 * Mastodon, Slack previews, iMessage link unfurling). Without these,
 * shared links render as a bare URL with no preview.
 *
 * Strategy:
 *   - Title: the post/page title, or the site name on the home page.
 *   - Description: the post excerpt, a manual description (if set via
 *     a page-by-page filter), or the site tagline as fallback.
 *   - Image: the post's featured image, or the site logo PNG at 512×512
 *     that we generated for the favicon.
 *   - URL: canonical permalink.
 *   - Type: "article" for single posts, "website" otherwise.
 *
 * Values are filterable so child code can override per page if needed.
 */
function gsp_social_meta() {

    /* Title / description resolution order matters: the homepage must
       check is_front_page() FIRST because it's also is_singular(). A
       static front page would otherwise set og:title to "Home" (the
       page's title) instead of the site name. */

    // Title.
    if ( is_front_page() || is_home() ) {
        $title = get_bloginfo( 'name' );
        $tagline = get_bloginfo( 'description' );
        if ( ! empty( $tagline ) ) {
            $title .= ' — ' . $tagline;
        }
    } elseif ( is_singular() ) {
        $title = wp_strip_all_tags( get_the_title() );
    } else {
        $title = wp_get_document_title();
    }
    $title = apply_filters( 'gsp_social_title', $title );

    // Description.
    if ( is_front_page() || is_home() ) {
        $desc = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $desc = get_the_excerpt();
        if ( empty( $desc ) ) {
            // strip_shortcodes() first so shortcode-only pages (e.g. a donate
            // page whose entire body is [sp_donate]) don't leak the raw
            // shortcode text into the social-share description.
            $desc = wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ), 30, '' );
        }
        // Fall back to the site tagline if the page genuinely has no
        // content yet (empty template-driven pages would otherwise
        // emit an empty description).
        if ( empty( trim( $desc ) ) ) {
            $desc = get_bloginfo( 'description' );
        }
    } else {
        $desc = get_bloginfo( 'description' );
    }
    $desc = apply_filters( 'gsp_social_description', $desc );
    $desc = trim( wp_strip_all_tags( $desc ) );
    // Cap at ~300 chars to avoid awkward wrapping in previews.
    if ( mb_strlen( $desc ) > 300 ) {
        $desc = mb_substr( $desc, 0, 297 ) . '…';
    }

    // URL.
    $url = is_singular() ? get_permalink() : home_url( add_query_arg( null, null ) );
    $url = apply_filters( 'gsp_social_url', $url );

    /* Image resolution order:
     *   1. Featured image (singles only)
     *   2. Configured default OG banner — filterable via 'gsp_default_og_image_url'
     *      so a 1200×630 PNG can be wired in without code changes. The default
     *      check is a file at /wp-content/uploads/og-banner.png so Charles can
     *      drop one in via Media Library and it picks up automatically.
     *   3. Site icon (favicon — square, not ideal for previews but better than nothing)
     */
    $image        = '';
    $image_width  = 0;
    $image_height = 0;

    if ( is_singular() && has_post_thumbnail() ) {
        $image_arr = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
        if ( ! empty( $image_arr[0] ) ) {
            $image        = $image_arr[0];
            $image_width  = (int) ( $image_arr[1] ?? 0 );
            $image_height = (int) ( $image_arr[2] ?? 0 );
        }
    }
    if ( ! $image ) {
        $default_og = trailingslashit( content_url() ) . 'uploads/og-banner.png';
        $default_og = apply_filters( 'gsp_default_og_image_url', $default_og );
        $local_path = str_replace( content_url(), WP_CONTENT_DIR, $default_og );
        if ( $default_og && file_exists( $local_path ) ) {
            $image = $default_og;
            $size  = getimagesize( $local_path );
            if ( is_array( $size ) ) {
                $image_width  = (int) $size[0];
                $image_height = (int) $size[1];
            }
        }
    }
    if ( ! $image ) {
        $site_icon_id = (int) get_option( 'site_icon' );
        if ( $site_icon_id ) {
            $icon_arr = wp_get_attachment_image_src( $site_icon_id, 'full' );
            if ( ! empty( $icon_arr[0] ) ) {
                $image        = $icon_arr[0];
                $image_width  = (int) ( $icon_arr[1] ?? 0 );
                $image_height = (int) ( $icon_arr[2] ?? 0 );
            }
        }
    }
    $image = apply_filters( 'gsp_social_image', $image );

    // Type.
    $og_type = ( is_singular( 'post' ) ) ? 'article' : 'website';

    // Site name.
    $site_name = get_bloginfo( 'name' );

    ?>

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $url ); ?>">
    <meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
    <meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>">
    <?php if ( $image ) : ?>
        <meta property="og:image" content="<?php echo esc_url( $image ); ?>">
        <meta property="og:image:alt" content="<?php echo esc_attr( $site_name ); ?>">
        <?php if ( $image_width && $image_height ) : ?>
            <meta property="og:image:width" content="<?php echo (int) $image_width; ?>">
            <meta property="og:image:height" content="<?php echo (int) $image_height; ?>">
        <?php endif; ?>
    <?php endif; ?>
    <?php if ( is_singular( 'post' ) ) : ?>
        <meta property="article:published_time" content="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
        <meta property="article:modified_time" content="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
        <meta property="article:author" content="<?php echo esc_attr( get_the_author() ); ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="<?php echo esc_attr( $image ? 'summary_large_image' : 'summary' ); ?>">
    <meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
    <?php if ( $image ) : ?>
        <meta name="twitter:image" content="<?php echo esc_url( $image ); ?>">
    <?php endif; ?>

    <!-- Canonical -->
    <link rel="canonical" href="<?php echo esc_url( $url ); ?>">

    <?php
}
add_action( 'wp_head', 'gsp_social_meta', 5 );


/**
 * JSON-LD Organization + WebSite structured data.
 *
 * Outputs on the homepage only. Helps search engines build the
 * knowledge-graph card for SocietyPress and enables a sitelinks
 * search box in Google results. The Organization block carries the
 * project's canonical name, URL, logo, description, and links out to
 * where SocietyPress also appears (GitHub, eventually Mastodon, etc.).
 */
function gsp_structured_data() {
    if ( ! is_front_page() && ! is_home() ) {
        return;
    }

    $site_name = get_bloginfo( 'name' );
    $site_url  = home_url( '/' );
    $tagline   = get_bloginfo( 'description' );

    $logo_url = '';
    $site_icon_id = (int) get_option( 'site_icon' );
    if ( $site_icon_id ) {
        $icon_arr = wp_get_attachment_image_src( $site_icon_id, 'full' );
        if ( ! empty( $icon_arr[0] ) ) {
            $logo_url = $icon_arr[0];
        }
    }

    $organization = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => $site_name,
        'url'         => $site_url,
        'description' => $tagline,
        'sameAs'      => array(
            'https://github.com/SocietyPressFoundation/SocietyPress',
        ),
    );

    if ( $logo_url ) {
        $organization['logo'] = $logo_url;
    }

    $website = array(
        '@context'      => 'https://schema.org',
        '@type'         => 'WebSite',
        'name'          => $site_name,
        'url'           => $site_url,
        'description'   => $tagline,
        'potentialAction' => array(
            '@type'        => 'SearchAction',
            'target'       => array(
                '@type'       => 'EntryPoint',
                'urlTemplate' => $site_url . '?s={search_term_string}',
            ),
            'query-input'  => 'required name=search_term_string',
        ),
    );

    $software = array(
        '@context'     => 'https://schema.org',
        '@type'        => 'SoftwareApplication',
        'name'         => 'SocietyPress',
        'url'          => $site_url,
        'description'  => 'A free, open-source WordPress plugin and theme suite for genealogical and historical societies.',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem'     => 'Any (WordPress 6.0+)',
        'offers'       => array(
            '@type'    => 'Offer',
            'price'    => '0',
            'priceCurrency' => 'USD',
        ),
        'license'      => 'https://www.gnu.org/licenses/gpl-2.0.html',
    );

    echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $organization, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
    echo "<script type=\"application/ld+json\">" . wp_json_encode( $website,      JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
    echo "<script type=\"application/ld+json\">" . wp_json_encode( $software,     JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . "</script>\n";
}
add_action( 'wp_head', 'gsp_structured_data', 6 );


/**
 * Fallback favicon.
 *
 * WordPress's Site Identity Customizer lets an admin upload a real site
 * icon (PNG, generates the full favicon/apple-touch-icon/PWA set). If no
 * site icon is uploaded, we output an inline SVG favicon using the same
 * brand mark as the header's fallback logo. That way browser tabs always
 * show a recognizable icon rather than the generic document glyph.
 *
 * The inline SVG is base64-encoded into a data URL so no extra HTTP
 * request is needed.
 */
function gsp_fallback_favicon() {
    if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
        return; // Real site icon set in Customizer — WP outputs its own.
    }

    $svg =
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">' .
        '<rect x="16" y="16" width="480" height="480" rx="68" ry="68" fill="#C9973A"/>' .
        '<text x="256" y="384" font-family="Georgia, serif" font-size="360" font-weight="700" fill="#0D1F3C" text-anchor="middle">S</text>' .
        '</svg>';

    $data_url = 'data:image/svg+xml;base64,' . base64_encode( $svg );

    echo '<link rel="icon" type="image/svg+xml" href="' . esc_attr( $data_url ) . '">' . "\n";
    echo '<meta name="theme-color" content="#0D1F3C">' . "\n";
}
add_action( 'wp_head', 'gsp_fallback_favicon', 2 );


/**
 * Custom Excerpt "Read More" Text
 *
 * Replace the default "[...]" with something cleaner.
 */
function gsp_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'gsp_excerpt_more' );


/**
 * Inject a "Print as PDF" button on each one-pager / role-specific page.
 *
 * WHY: The four for-* pages (administrator, board members, librarians,
 *      treasurers) double as the role-specific PDF info sheets called
 *      out on the marketing roadmap. Print CSS already exists; this
 *      hook surfaces a clear "Print as PDF" button so visitors don't
 *      have to discover File → Print on their own. The button itself
 *      is hidden during print via @media print.
 */
add_action( 'wp_footer', function () {
    // Match by page slug — WordPress's template hierarchy auto-uses
    // page-{slug}.php for matching slugs, so most installs won't have
    // _wp_page_template meta set even though the right template renders.
    if ( ! is_page( [ 'for-administrators', 'for-board-members', 'for-librarians', 'for-treasurers' ] ) ) return;
    ?>
    <button class="gsp-print-btn" type="button" onclick="window.print()" aria-label="<?php esc_attr_e( 'Print as PDF', 'getsocietypress' ); ?>">
        <span aria-hidden="true">↓</span>
        <?php esc_html_e( 'Print as PDF', 'getsocietypress' ); ?>
    </button>
    <?php
} );


/* ==========================================================================
   MARKDOWN RENDERER — shared between page-ens-migration-guide.php and
   page-module-docs.php. Lightweight, handles only the subset our docs
   actually use; we're not shipping a 500KB library to render a few files.
   ========================================================================== */

if ( ! function_exists( 'gsp_render_simple_markdown' ) ) {
    /**
     * Render a Markdown string to HTML.
     *
     * Supported: ATX headers, horizontal rule, ordered/unordered lists,
     * blockquotes, fenced code blocks, pipe tables, images on a line of
     * their own, paragraphs. Inline: bold, italic, code, links, bare URLs
     * in angle brackets.
     *
     * @param string $md             The Markdown source.
     * @param int    $heading_offset Shift heading levels down by this many.
     *                               Use 1 if the page hero already has an
     *                               H1 and the markdown's "# Title" should
     *                               become H2.
     */
    function gsp_render_simple_markdown( $md, $heading_offset = 0 ) {
        $md    = str_replace( "\r\n", "\n", $md );
        $lines = explode( "\n", $md );

        $out             = array();
        $in_list         = null;
        $in_blockquote   = false;
        $in_code         = false;
        $code_buffer     = array();
        $para_buffer     = array();

        $flush_para = function () use ( &$para_buffer, &$out ) {
            if ( empty( $para_buffer ) ) return;
            $out[] = '<p>' . gsp_md_inline( implode( ' ', $para_buffer ) ) . '</p>';
            $para_buffer = array();
        };
        $li_text    = null; // The list item being collected, unformatted.
        $flush_li   = function () use ( &$li_text, &$out ) {
            if ( null === $li_text ) return;
            $out[]   = '<li>' . gsp_md_inline( $li_text ) . '</li>';
            $li_text = null;
        };
        $close_list = function () use ( &$in_list, &$out, $flush_li ) {
            $flush_li();
            if ( $in_list ) { $out[] = '</' . $in_list . '>'; $in_list = null; }
        };
        $close_blockquote = function () use ( &$in_blockquote, &$out ) {
            if ( $in_blockquote ) { $out[] = '</blockquote>'; $in_blockquote = false; }
        };

        // WHY tables: the migration guide's field-by-field reference is a
        // table, and before this it reached the site as paragraphs of pipes.
        $table_buffer = array();
        $flush_table  = function () use ( &$table_buffer, &$out ) {
            if ( empty( $table_buffer ) ) return;
            $out[] = gsp_md_table( $table_buffer );
            $table_buffer = array();
        };

        foreach ( $lines as $raw ) {
            $line = rtrim( $raw );

            if ( preg_match( '/^```/', $line ) ) {
                if ( $in_code ) {
                    $flush_para(); $close_list(); $close_blockquote();
                    $out[] = '<pre><code>' . esc_html( implode( "\n", $code_buffer ) ) . '</code></pre>';
                    $code_buffer = array();
                    $in_code = false;
                } else {
                    $flush_para(); $close_list(); $close_blockquote();
                    $in_code = true;
                }
                continue;
            }
            if ( $in_code ) { $code_buffer[] = $raw; continue; }

            if ( preg_match( '/^\s*\|/', $line ) ) {
                $flush_para(); $close_list(); $close_blockquote();
                $table_buffer[] = $line;
                continue;
            }
            $flush_table();

            if ( '' === trim( $line ) ) { $flush_para(); $close_list(); $close_blockquote(); continue; }

            if ( preg_match( '/^!\[([^\]]*)\]\(([^)\s]+)(?:\s+"([^"]*)")?\)\s*$/', $line, $m ) ) {
                $flush_para(); $close_list(); $close_blockquote();
                $out[] = gsp_md_figure( $m[1], $m[2], isset( $m[3] ) ? $m[3] : '' );
                continue;
            }

            if ( preg_match( '/^-{3,}\s*$/', $line ) ) {
                $flush_para(); $close_list(); $close_blockquote();
                $out[] = '<hr>';
                continue;
            }

            if ( preg_match( '/^(#{1,6})\s+(.+)$/', $line, $m ) ) {
                $flush_para(); $close_list(); $close_blockquote();
                $level = min( 6, strlen( $m[1] ) + $heading_offset );
                // The id matches the anchor GitHub gives the same heading, so
                // a doc's "see below" links work on the site as well.
                $out[] = '<h' . $level . ' id="' . esc_attr( sanitize_title( wp_strip_all_tags( gsp_md_inline( $m[2] ) ) ) ) . '">' . gsp_md_inline( $m[2] ) . '</h' . $level . '>';
                continue;
            }

            // An indented line inside a list continues the item above it —
            // how every wrapped bullet in the docs is written. The item is
            // formatted only once complete, so bold or a link that runs
            // across the wrap still closes.
            if ( $in_list && null !== $li_text && preg_match( '/^\s{2,}(\S.*)$/', $line, $m ) ) {
                $li_text .= ' ' . $m[1];
                continue;
            }

            if ( preg_match( '/^>\s?(.*)$/', $line, $m ) ) {
                $flush_para(); $close_list();
                if ( ! $in_blockquote ) { $out[] = '<blockquote>'; $in_blockquote = true; }
                $out[] = '<p>' . gsp_md_inline( $m[1] ) . '</p>';
                continue;
            }

            if ( preg_match( '/^\d+\.\s+(.+)$/', $line, $m ) ) {
                $flush_para(); $close_blockquote();
                $flush_li();
                if ( 'ol' !== $in_list ) { $close_list(); $out[] = '<ol>'; $in_list = 'ol'; }
                $li_text = $m[1];
                continue;
            }

            if ( preg_match( '/^-\s+(.+)$/', $line, $m ) ) {
                $flush_para(); $close_blockquote();
                $flush_li();
                if ( 'ul' !== $in_list ) { $close_list(); $out[] = '<ul>'; $in_list = 'ul'; }
                $li_text = $m[1];
                continue;
            }

            // Unindented text straight after an item still belongs to it,
            // as Markdown has it ("lazy" continuation).
            if ( $in_list && null !== $li_text ) {
                $li_text .= ' ' . trim( $line );
                continue;
            }

            $para_buffer[] = $line;
        }

        $flush_table(); $flush_para(); $close_list(); $close_blockquote();
        if ( $in_code ) $out[] = '<pre><code>' . esc_html( implode( "\n", $code_buffer ) ) . '</code></pre>';
        return implode( "\n", $out );
    }
}

if ( ! function_exists( 'gsp_md_table' ) ) {
    /**
     * Render a run of pipe-table lines. The second line is the header
     * separator (|---|---|); without one, every line is a body row.
     *
     * Wrapped in a scrolling div because a five-column reference table
     * cannot fit a phone, and the page itself must never scroll sideways.
     */
    function gsp_md_table( array $lines ) {
        $rows = array();
        foreach ( $lines as $l ) {
            $l      = trim( $l );
            $l      = preg_replace( '/^\||\|$/', '', $l );
            $rows[] = array_map( 'trim', explode( '|', $l ) );
        }
        $has_head = isset( $rows[1] ) && count( array_filter( $rows[1], function ( $c ) {
            return ! preg_match( '/^:?-{2,}:?$/', $c );
        } ) ) === 0;

        $html = '<div class="md-table"><table>';
        if ( $has_head ) {
            $html .= '<thead><tr>';
            foreach ( $rows[0] as $c ) {
                $html .= '<th scope="col">' . gsp_md_inline( $c ) . '</th>';
            }
            $html .= '</tr></thead>';
            $rows = array_slice( $rows, 2 );
        }
        $html .= '<tbody>';
        foreach ( $rows as $r ) {
            $html .= '<tr>';
            foreach ( $r as $c ) {
                $html .= '<td>' . gsp_md_inline( $c ) . '</td>';
            }
            $html .= '</tr>';
        }
        return $html . '</tbody></table></div>';
    }
}

if ( ! function_exists( 'gsp_md_figure' ) ) {
    /**
     * Render ![alt](src "caption") as a figure.
     *
     * WHY the path rewrite: the docs are written so their images also show
     * on GitHub, which means paths like
     * ../Code/theme/getsocietypress/images/walkthrough/01-upload.webp.
     * Everything up to the theme folder is dropped and the theme's own URL
     * put in its place, so one Markdown file works in both places.
     */
    function gsp_md_figure( $alt, $src, $caption = '' ) {
        $width = $height = 0;
        if ( ! preg_match( '/^(https?:)?\/\//', $src ) ) {
            $rel = preg_replace( '#^.*?getsocietypress/#', '', $src );
            $rel = ltrim( preg_replace( '#\.\./#', '', $rel ), '/' );
            $file = get_template_directory() . '/' . $rel;
            if ( is_readable( $file ) ) {
                $size = getimagesize( $file );
                if ( $size ) {
                    list( $width, $height ) = $size;
                }
                // Version by file time so a replaced screenshot is fetched
                // fresh instead of served from a visitor's cache.
                $rel = add_query_arg( 'v', filemtime( $file ), $rel );
            }
            $src = get_template_directory_uri() . '/' . $rel;
        }

        $img = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async"'
             . ( $width ? ' width="' . (int) $width . '" height="' . (int) $height . '"' : '' ) . '>';
        $cap = '' !== $caption ? '<figcaption>' . gsp_md_inline( $caption ) . '</figcaption>' : '';
        return '<figure class="md-figure">' . $img . $cap . '</figure>';
    }
}

if ( ! defined( 'GSP_MARKDOWN_RENDERER' ) ) {
    // Bump when the renderer's output changes, so cached pages re-render.
    define( 'GSP_MARKDOWN_RENDERER', '3' );
}

if ( ! function_exists( 'gsp_markdown_file_html' ) ) {
    /**
     * Render a Markdown file, cached until the file or the renderer changes.
     *
     * WHY the key includes the file's modified time and the renderer
     * version: a fixed key served the old page for up to an hour after
     * every deploy, so a corrected doc looked uncorrected. A new file or
     * a new renderer now simply misses the cache.
     *
     * @param string $path           Absolute path to the Markdown file.
     * @param int    $heading_offset See gsp_render_simple_markdown().
     * @param bool   $strip_h1       Drop the file's first "# Title" line,
     *                               for pages whose hero already shows it.
     * @return string|null HTML, or null if the file can't be read.
     */
    function gsp_markdown_file_html( $path, $heading_offset = 0, $strip_h1 = false ) {
        if ( ! is_readable( $path ) ) {
            return null;
        }
        $key  = 'gsp_md_' . md5( $path . '|' . filemtime( $path ) . '|' . $heading_offset . '|' . (int) $strip_h1 . '|' . GSP_MARKDOWN_RENDERER );
        $html = get_transient( $key );
        if ( false === $html ) {
            $raw = file_get_contents( $path );
            if ( $strip_h1 ) {
                $raw = preg_replace( '/^# .+?\n+/', '', $raw, 1 );
            }
            $html = gsp_render_simple_markdown( $raw, $heading_offset );
            set_transient( $key, $html, DAY_IN_SECONDS );
        }
        return $html;
    }
}

if ( ! function_exists( 'gsp_md_link_url' ) ) {
    /**
     * Where a relative link in a Markdown doc should go on this site.
     *
     * WHY: the docs link to each other by filename ("members.md",
     * "ENS-MIGRATION-GUIDE.md") so they work on GitHub. Prefixed with the
     * site address as they were, every one of those was a 404. Docs the site
     * publishes go to their page; anything else goes to the file on GitHub.
     */
    function gsp_md_link_url( $url ) {
        $anchor = '';
        if ( false !== strpos( $url, '#' ) ) {
            list( $url, $frag ) = explode( '#', $url, 2 );
            $anchor = '#' . $frag;
        }
        if ( ! preg_match( '/\.md$/i', $url ) ) {
            return home_url( '/' ) . ltrim( $url, '/' ) . $anchor;
        }

        $name  = basename( $url );
        $pages = array(
            'ENS-MIGRATION-GUIDE.md'       => '/docs/ens-migration-guide/',
            'ENS-MIGRATION-WALKTHROUGH.md' => '/docs/ens-migration-walkthrough/',
            'CHANGELOG.md'                 => '/changelog/',
            'ROADMAP.md'                   => '/roadmap/',
        );
        if ( isset( $pages[ $name ] ) ) {
            return home_url( $pages[ $name ] ) . $anchor;
        }

        $slug = strtolower( preg_replace( '/\.md$/i', '', $name ) );
        if ( preg_match( '/^[a-z0-9_-]+$/', $slug ) && file_exists( ABSPATH . '../sp-docs-source/modules/' . $slug . '.md' ) ) {
            return add_query_arg( 'guide', $slug, home_url( '/docs/modules/' ) ) . $anchor;
        }

        // Files the site doesn't publish, by where they live in the repo.
        $repo = array(
            'KNOWN-ISSUES.md'    => 'docs/KNOWN-ISSUES.md',
            'CHANGELOG-1.x.md'   => 'CHANGELOG-1.x.md',
            'CHANGELOG-pre1.md'  => 'CHANGELOG-pre1.md',
            'CONTRIBUTING.md'    => 'CONTRIBUTING.md',
        );
        $path = isset( $repo[ $name ] ) ? $repo[ $name ] : ltrim( str_replace( '../', '', $url ), '/' );
        return 'https://github.com/SocietyPressFoundation/SocietyPress/blob/main/' . $path . $anchor;
    }
}

if ( ! function_exists( 'gsp_md_inline' ) ) {
    /**
     * Inline markdown — bold, italic, code, links. Order matters: code
     * before italic/bold so backtick content isn't re-parsed.
     */
    function gsp_md_inline( $text ) {
        $text = esc_html( $text );
        $text = preg_replace( '/`([^`]+)`/', '<code>$1</code>', $text );
        $text = preg_replace( '/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text );
        $text = preg_replace( '/(?<![*\w])\*([^*\n]+)\*(?![*\w])/', '<em>$1</em>', $text );
        $text = preg_replace_callback(
            '/\[([^\]]+)\]\(([^)]+)\)/',
            function ( $m ) {
                $url = $m[2];
                if ( ! preg_match( '/^(https?:|mailto:|#|\/)/', $url ) ) {
                    $url = gsp_md_link_url( $url );
                }
                return '<a href="' . esc_url( $url ) . '">' . $m[1] . '</a>';
            },
            $text
        );
        $text = preg_replace_callback(
            '/&lt;(https?:\/\/[^&]+)&gt;/',
            function ( $m ) { return '<a href="' . esc_url( $m[1] ) . '">' . esc_html( $m[1] ) . '</a>'; },
            $text
        );
        return $text;
    }
}

/*
 * The /sitemap.xml endpoint is handled by gsp_sitemap_rewrite_rules() and
 * gsp_sitemap_render() above (lines 636–765). A second init-based handler
 * that previously lived here has been removed — it shadowed the rewrite
 * handler and produced different (incomplete) XML. The rewrite approach
 * is the WordPress-idiomatic solution and includes forums, topics, priority,
 * and changefreq attributes that the init handler omitted.
 *
 * If /sitemap.xml returns 404 after a theme update, flush the rewrite rules:
 * Settings → Permalinks → Save Changes.
 */


/**
 * Add the site search form to the header (next to / inside the nav).
 *
 * Wired by enqueuing a small helper that the header template will pick up
 * via the `gsp_render_search_form()` call. Kept minimal so it can be moved
 * later by editing one template.
 */
function gsp_render_search_form(): void {
    ?>
    <?php
    // WHY collapsed: a full-width field in the header crowded the menu into
    // wrapping. The magnifier stays put; the field opens when someone clicks
    // it (theme.js) or tabs into it (:focus-within in style.css). Without
    // JavaScript the button simply submits, so search still works.
    ?>
    <form role="search" method="get" class="gsp-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label for="gsp-search-input" class="screen-reader-text"><?php esc_html_e( 'Search the site', 'getsocietypress' ); ?></label>
        <input type="search" id="gsp-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search docs, FAQ, blog…', 'getsocietypress' ); ?>" autocomplete="off">
        <button type="submit" class="gsp-search-submit" aria-label="<?php esc_attr_e( 'Search', 'getsocietypress' ); ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/></svg>
        </button>
    </form>
    <?php
}


// ============================================================================
// INSTALL REGISTER — the receiving end
//
// WHY it lives in the marketing theme rather than the plugin: this is
//      societypress.net's job, not a society's. The plugin sends; this
//      receives, stores and shows. Keeping the two apart means a society's
//      install carries none of the code that runs the register.
//
// WHY a custom table rather than a post type: these are rows, not content.
//      They are never edited, never revised, never shown to the public, and a
//      site that grows to a few thousand societies should not put a few
//      thousand posts in front of anybody browsing wp-admin.
// ============================================================================

/**
 * Table name for the register.
 */
function gsp_installs_table(): string {
    global $wpdb;

    return $wpdb->prefix . 'gsp_installs';
}

/**
 * Create the table on theme activation, and on demand if it went missing.
 */
function gsp_create_installs_table(): void {
    global $wpdb;

    $table   = gsp_installs_table();
    $collate = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    // site_url is the identity: one row per site, updated in place, so the
    // register answers "who is running it now" rather than accumulating a
    // check-in log nobody reads.
    dbDelta(
        "CREATE TABLE {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            site_url VARCHAR(255) NOT NULL,
            society VARCHAR(255) NOT NULL DEFAULT '',
            city VARCHAR(80) NOT NULL DEFAULT '',
            state VARCHAR(40) NOT NULL DEFAULT '',
            version VARCHAR(32) NOT NULL DEFAULT '',
            wp_version VARCHAR(32) NOT NULL DEFAULT '',
            php_version VARCHAR(32) NOT NULL DEFAULT '',
            theme VARCHAR(120) NOT NULL DEFAULT '',
            modules TEXT NULL,
            members INT UNSIGNED NOT NULL DEFAULT 0,
            server_name VARCHAR(255) NOT NULL DEFAULT '',
            server_ip VARCHAR(64) NOT NULL DEFAULT '',
            host_company VARCHAR(120) NOT NULL DEFAULT '',
            first_seen DATETIME NOT NULL,
            last_seen DATETIME NOT NULL,
            check_ins BIGINT UNSIGNED NOT NULL DEFAULT 1,
            PRIMARY KEY (id),
            UNIQUE KEY site_url (site_url),
            KEY version (version),
            KEY last_seen (last_seen)
        ) {$collate};"
    );
}
add_action( 'after_switch_theme', 'gsp_create_installs_table' );

/**
 * Bring the table up to date when its shape changes.
 *
 * WHY: after_switch_theme only fires when the theme is activated, and this
 *      theme stays active across deploys, so new columns would never arrive.
 */
function gsp_maybe_upgrade_installs_table(): void {
    if ( '3' !== get_option( 'gsp_installs_schema' ) ) {
        gsp_create_installs_table();
        update_option( 'gsp_installs_schema', '3', false );
    }
}
add_action( 'admin_init', 'gsp_maybe_upgrade_installs_table' );
add_action( 'rest_api_init', 'gsp_maybe_upgrade_installs_table' );

/**
 * Work out a site's hosting company from its server.
 *
 * WHY from the address the check-in arrived from, not only what the site
 * says: the reverse lookup of the connecting address is set by the host
 * itself and can't be mistyped. The server name the site reports fills in
 * when the reverse lookup says nothing useful.
 */
function gsp_host_company( string $ip, string $server_name ): string {
    $rdns  = $ip ? (string) @gethostbyaddr( $ip ) : '';
    $hay   = strtolower( $rdns . ' ' . $server_name );
    $known = [
        'arandomserver' => 'Hawk Host', 'hawkhost' => 'Hawk Host', 'bluehost' => 'Bluehost', 'hostgator' => 'HostGator',
        'siteground' => 'SiteGround', 'sgvps' => 'SiteGround', 'secureserver' => 'GoDaddy', 'godaddy' => 'GoDaddy',
        'dreamhost' => 'DreamHost', 'dreamhostps' => 'DreamHost', 'a2hosting' => 'A2 Hosting', 'inmotionhosting' => 'InMotion Hosting',
        'webhostbox' => 'Namecheap', 'web-hosting.com' => 'Namecheap', 'namecheap' => 'Namecheap', 'hostinger' => 'Hostinger',
        'hstgr' => 'Hostinger', 'ionos' => 'IONOS', '1and1' => 'IONOS', 'kundenserver' => 'IONOS', 'greengeeks' => 'GreenGeeks',
        'liquidweb' => 'Liquid Web', 'wpengine' => 'WP Engine', 'kinsta' => 'Kinsta', 'cloudways' => 'Cloudways',
        'pressable' => 'Pressable', 'flywheel' => 'Flywheel', 'skystra' => 'Skystra', 'fastcomet' => 'FastComet',
        'interserver' => 'InterServer', 'websitewelcome' => 'HostGator', 'unifiedlayer' => 'Bluehost', 'hostmonster' => 'HostMonster',
        'justhost' => 'JustHost', 'ipage' => 'iPage', 'stablehost' => 'StableHost', 'scalahosting' => 'ScalaHosting',
        'chemicloud' => 'ChemiCloud', 'wordpress.com' => 'WordPress.com', 'digitalocean' => 'DigitalOcean',
        'amazonaws' => 'Amazon Web Services', 'googleusercontent' => 'Google Cloud', 'linode' => 'Akamai / Linode',
        'vultr' => 'Vultr', 'ovh' => 'OVHcloud', 'hetzner' => 'Hetzner', 'azure' => 'Microsoft Azure',
    ];
    foreach ( $known as $needle => $company ) {
        if ( false !== strpos( $hay, $needle ) ) {
            return $company;
        }
    }
    // Unknown: show the host's own domain so it can be added to the list.
    $name = $rdns && $rdns !== $ip ? $rdns : $server_name;
    $bits = array_slice( explode( '.', $name ), -2 );
    return count( $bits ) === 2 ? implode( '.', $bits ) : '';
}

/**
 * Accept a check-in.
 *
 * WHY it is open rather than authenticated: there is no credential a society's
 *      install could hold that would not also be in every copy of the plugin,
 *      so a shared secret would prove nothing while implying it proved
 *      something. The data is not sensitive and the endpoint only ever writes
 *      three short strings, so the honest design is an open endpoint with
 *      strict validation and a rate limit.
 */
function gsp_register_installs_route(): void {
    register_rest_route(
        'societypress/v1',
        '/installs',
        [
            'methods'             => 'POST',
            'callback'            => 'gsp_receive_install_report',
            'permission_callback' => '__return_true',
        ]
    );
}
add_action( 'rest_api_init', 'gsp_register_installs_route' );

/**
 * Store one check-in.
 */
function gsp_receive_install_report( WP_REST_Request $request ) {
    global $wpdb;

    $url = esc_url_raw( trim( (string) $request->get_param( 'url' ) ) );

    // Must be a real http(s) address with a host. Anything else is noise or
    // somebody poking at the endpoint.
    $parts = $url ? wp_parse_url( $url ) : [];
    if ( empty( $parts['host'] ) || ! in_array( $parts['scheme'] ?? '', [ 'http', 'https' ], true ) ) {
        // A refused check-in is still somebody trying to reach us. Storing
        // nothing made a misconfigured install look like no install at all.
        gsp_installs_log(
            'rejected',
            [
                'url'     => mb_substr( (string) $request->get_param( 'url' ), 0, 255 ),
                'society' => mb_substr( sanitize_text_field( (string) $request->get_param( 'society' ) ), 0, 255 ),
                'version' => mb_substr( sanitize_text_field( (string) $request->get_param( 'version' ) ), 0, 32 ),
                'reason'  => 'url_invalid',
            ]
        );

        return new WP_REST_Response( [ 'ok' => false ], 400 );
    }

    // One write per site per hour, whatever the sender does. The plugin checks
    // in weekly; anything faster is a loop or somebody testing.
    $throttle = 'gsp_install_seen_' . md5( $url );
    if ( get_transient( $throttle ) ) {
        gsp_installs_log( 'throttled', [ 'url' => $url ] );
        return new WP_REST_Response( [ 'ok' => true ], 200 );
    }
    set_transient( $throttle, 1, HOUR_IN_SECONDS );

    $society = sanitize_text_field( (string) $request->get_param( 'society' ) );
    $version = sanitize_text_field( (string) $request->get_param( 'version' ) );
    $now     = current_time( 'mysql' );
    $short   = static function ( string $key, int $len ) use ( $request ): string {
        return mb_substr( sanitize_text_field( (string) $request->get_param( $key ) ), 0, $len );
    };
    $modules = array_slice( array_filter( array_map( 'sanitize_key', (array) $request->get_param( 'modules' ) ) ), 0, 40 );
    $ip      = filter_var( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ), FILTER_VALIDATE_IP ) ?: '';
    $server  = $short( 'server', 255 );

    $wpdb->query(
        $wpdb->prepare(
            'INSERT INTO ' . gsp_installs_table() . ' (site_url, society, city, state, version, wp_version, php_version, theme, modules, members, server_name, server_ip, host_company, first_seen, last_seen, check_ins)
             VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %d, %s, %s, %s, %s, %s, 1)
             ON DUPLICATE KEY UPDATE society = VALUES(society), city = VALUES(city), state = VALUES(state), version = VALUES(version), wp_version = VALUES(wp_version),
                php_version = VALUES(php_version), theme = VALUES(theme), modules = VALUES(modules), members = VALUES(members),
                server_name = VALUES(server_name), server_ip = VALUES(server_ip), host_company = VALUES(host_company),
                last_seen = VALUES(last_seen), check_ins = check_ins + 1',
            mb_substr( $url, 0, 255 ),
            mb_substr( $society, 0, 255 ),
            $short( 'city', 80 ),
            $short( 'state', 40 ),
            mb_substr( $version, 0, 32 ),
            $short( 'wp_version', 32 ),
            $short( 'php_version', 32 ),
            $short( 'theme', 120 ),
            implode( ',', $modules ),
            min( 1000000, absint( $request->get_param( 'members' ) ) ),
            $server,
            $ip,
            mb_substr( gsp_host_company( $ip, $server ), 0, 120 ),
            $now,
            $now
        )
    );

    gsp_installs_log( 'accepted', [ 'url' => $url, 'society' => $society, 'version' => $version ] );

    return new WP_REST_Response( [ 'ok' => true ], 200 );
}

/**
 * A page to read the register on.
 */
function gsp_add_installs_page(): void {
    add_menu_page(
        'Societies using SocietyPress',
        'Societies',
        'manage_options',
        'gsp-installs',
        'gsp_render_installs_page',
        'dashicons-admin-multisite',
        3
    );
}
add_action( 'admin_menu', 'gsp_add_installs_page' );

/*
 * Problem reports — Help Desk tickets a society chose to send to the
 * SocietyPress team with the "Send to SocietyPress" button.
 *
 * WHY here rather than GitHub issues: GitHub is public, and a society's
 *      description of its own fault can name its own pages and people. A
 *      private queue lets the maintainer decide what becomes a public issue.
 * WHY a per-site key and a call-back: the endpoint has to be open (no
 *      secret survives being shipped in every copy of the plugin), and the
 *      install register is open too, so being listed proves nothing. Each
 *      site makes its own key, and gsp_report_key_ok() checks it with the
 *      site at its own address.
 */
function gsp_reports_table(): string {
    global $wpdb;

    return $wpdb->prefix . 'gsp_problem_reports';
}

function gsp_create_reports_table(): void {
    global $wpdb;

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $table   = gsp_reports_table();
    $collate = $wpdb->get_charset_collate();
    dbDelta(
        "CREATE TABLE {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            site_url VARCHAR(255) NOT NULL,
            society VARCHAR(255) NOT NULL DEFAULT '',
            ticket_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
            type VARCHAR(20) NOT NULL DEFAULT '',
            title VARCHAR(255) NOT NULL DEFAULT '',
            where_seen VARCHAR(255) NOT NULL DEFAULT '',
            body TEXT NULL,
            expected TEXT NULL,
            impact VARCHAR(20) NOT NULL DEFAULT '',
            screen VARCHAR(255) NOT NULL DEFAULT '',
            environment TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'new',
            received_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY site_ticket (site_url, ticket_id),
            KEY status (status)
        ) {$collate};"
    );
}

function gsp_maybe_create_reports_table(): void {
    if ( '1' !== get_option( 'gsp_reports_schema' ) ) {
        gsp_create_reports_table();
        update_option( 'gsp_reports_schema', '1', false );
    }
}
add_action( 'admin_init', 'gsp_maybe_create_reports_table' );
add_action( 'rest_api_init', 'gsp_maybe_create_reports_table' );

function gsp_register_reports_route(): void {
    register_rest_route(
        'societypress/v1',
        '/reports',
        [
            'methods'             => 'POST',
            'callback'            => 'gsp_receive_problem_report',
            'permission_callback' => '__return_true',
        ]
    );
}
add_action( 'rest_api_init', 'gsp_register_reports_route' );

/**
 * Does this key prove the report came from the site at $url?
 *
 * WHY a call-back: the install register is open, so being listed in it proves
 *      nothing. Anyone can add a made-up address. Each SocietyPress site keeps
 *      its own random key and answers /upstream-key at its own address with
 *      the key's fingerprint. A key matching what is on file is accepted
 *      straight away. Otherwise we ask the site itself, which only the real
 *      site can answer, and file the new fingerprint. That also covers a site
 *      reinstalled with a fresh key. A made-up address cannot answer, and
 *      nobody can send in a real site's name without that site's key.
 * WHY wp_safe_remote_get: the address comes from the sender, so the request
 *      must not be steerable at this server's own network.
 */
function gsp_report_key_ok( string $url, string $key ): bool {
    if ( strlen( $key ) < 32 ) {
        return false;
    }

    $fingerprint = hash( 'sha256', $key );
    $keys        = (array) get_option( 'gsp_report_keys', [] );
    if ( isset( $keys[ $url ] ) && hash_equals( (string) $keys[ $url ], $fingerprint ) ) {
        return true;
    }

    // rest_route works on plain permalinks too, where /wp-json/ does not.
    $response = wp_safe_remote_get(
        $url . '/?rest_route=/societypress/v1/upstream-key',
        [ 'timeout' => 8, 'redirection' => 2 ]
    );
    if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        return false;
    }
    $answer = json_decode( (string) wp_remote_retrieve_body( $response ), true );
    if ( ! is_array( $answer ) || ! hash_equals( $fingerprint, (string) ( $answer['fingerprint'] ?? '' ) ) ) {
        return false;
    }

    $keys[ $url ] = $fingerprint;
    update_option( 'gsp_report_keys', $keys, false );
    return true;
}

/**
 * Store one problem report.
 */
function gsp_receive_problem_report( WP_REST_Request $request ) {
    global $wpdb;

    $url   = untrailingslashit( esc_url_raw( trim( (string) $request->get_param( 'url' ) ) ) );
    $known = $url ? (int) $wpdb->get_var( $wpdb->prepare(
        'SELECT COUNT(*) FROM ' . gsp_installs_table() . ' WHERE TRIM(TRAILING "/" FROM site_url) = %s',
        $url
    ) ) : 0;
    if ( ! $known ) {
        return new WP_REST_Response( [ 'ok' => false, 'reason' => 'unknown_site' ], 403 );
    }

    // Twenty a day per site is far beyond any real society and well short of
    // a loop filling the table. Counted before the key check so a stranger
    // cannot make us call a site back without limit.
    $count_key = 'gsp_reports_' . md5( $url );
    $count     = (int) get_transient( $count_key );
    if ( $count >= 20 ) {
        return new WP_REST_Response( [ 'ok' => false, 'reason' => 'too_many' ], 429 );
    }
    set_transient( $count_key, $count + 1, DAY_IN_SECONDS );

    if ( ! gsp_report_key_ok( $url, (string) $request->get_param( 'key' ) ) ) {
        return new WP_REST_Response( [ 'ok' => false, 'reason' => 'unverified_site' ], 403 );
    }

    $text = static fn( string $k, int $len ) => mb_substr( sanitize_text_field( (string) $request->get_param( $k ) ), 0, $len );
    $long = static fn( string $k ) => mb_substr( sanitize_textarea_field( (string) $request->get_param( $k ) ), 0, 20000 );

    $env = [];
    foreach ( (array) $request->get_param( 'environment' ) as $k => $v ) {
        if ( is_scalar( $v ) && count( $env ) < 20 ) {
            $env[ sanitize_key( (string) $k ) ] = mb_substr( sanitize_text_field( (string) $v ), 0, 1000 );
        }
    }

    $title = $text( 'title', 255 );
    // REPLACE keyed on site + ticket: a society that sends the same ticket
    // twice updates the report instead of making a second one.
    $wpdb->replace(
        gsp_reports_table(),
        [
            'site_url'    => mb_substr( $url, 0, 255 ),
            'society'     => $text( 'society', 255 ),
            'ticket_id'   => absint( $request->get_param( 'ticket' ) ),
            'type'        => sanitize_key( (string) $request->get_param( 'type' ) ),
            'title'       => $title,
            'where_seen'  => $text( 'where_seen', 255 ),
            'body'        => $long( 'body' ),
            'expected'    => $long( 'expected' ),
            'impact'      => sanitize_key( (string) $request->get_param( 'impact' ) ),
            'screen'      => $text( 'screen', 255 ),
            'environment' => wp_json_encode( $env ),
            'status'      => 'new',
            'received_at' => current_time( 'mysql' ),
        ]
    );

    wp_mail(
        get_option( 'admin_email' ),
        'New SocietyPress problem report: ' . $title,
        $text( 'society', 255 ) . ' (' . $url . ")\n\n" . $title . "\n\n" . admin_url( 'admin.php?page=gsp-problem-reports' )
    );

    return new WP_REST_Response( [ 'ok' => true ], 200 );
}

function gsp_add_reports_page(): void {
    add_submenu_page(
        'gsp-installs',
        'Problem Reports',
        'Problem Reports',
        'manage_options',
        'gsp-problem-reports',
        'gsp_render_reports_page'
    );
}
add_action( 'admin_menu', 'gsp_add_reports_page', 20 );

/**
 * Mark a report done, or open it again.
 */
function gsp_handle_report_status(): void {
    if ( ( $_GET['page'] ?? '' ) !== 'gsp-problem-reports' || empty( $_POST['gsp_report_id'] ) ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Not allowed.' );
    }
    $id = absint( $_POST['gsp_report_id'] );
    check_admin_referer( 'gsp_report_status_' . $id );

    global $wpdb;
    $status = 'done' === ( $_POST['gsp_report_status'] ?? '' ) ? 'done' : 'new';
    $wpdb->update( gsp_reports_table(), [ 'status' => $status ], [ 'id' => $id ] );

    wp_safe_redirect( admin_url( 'admin.php?page=gsp-problem-reports' ) );
    exit;
}
add_action( 'admin_init', 'gsp_handle_report_status' );

function gsp_render_reports_page(): void {
    global $wpdb;

    $rows = (array) $wpdb->get_results(
        'SELECT * FROM ' . gsp_reports_table() . " ORDER BY status = 'done', received_at DESC LIMIT 200"
    );
    ?>
    <style>
        .gsp-report { background: #fff; border: 1px solid #dcdcde; border-radius: 4px; margin: 0 0 10px; padding: 0; max-width: 960px; }
        .gsp-report summary { cursor: pointer; padding: 12px 16px; font-weight: 600; }
        .gsp-report[data-done] summary { color: #6b7280; font-weight: 400; }
        .gsp-report-meta { color: #6b7280; font-weight: 400; margin-left: 8px; }
        .gsp-report-body { padding: 0 16px 16px; }
        .gsp-report-body pre { white-space: pre-wrap; background: #f6f7f7; padding: 10px; }
        .gsp-report-env td { padding: 2px 12px 2px 0; vertical-align: top; }
    </style>
    <div class="wrap">
        <h1>Problem Reports</h1>
        <p>Help Desk tickets that a society sent with "Send to SocietyPress". They never include the reporter's name or email.</p>
        <?php if ( ! $rows ) : ?>
            <p><em>No reports yet.</em></p>
        <?php endif; ?>
        <?php foreach ( $rows as $r ) :
            $env  = json_decode( (string) $r->environment, true );
            $done = 'done' === $r->status; ?>
            <details class="gsp-report" <?php echo $done ? 'data-done' : ''; ?>>
                <summary>
                    <?php echo esc_html( $r->title ?: '(no title)' ); ?>
                    <span class="gsp-report-meta"><?php echo esc_html( $r->society . ' · ' . mysql2date( 'M j, Y g:i a', $r->received_at ) . ( $done ? ' · done' : '' ) ); ?></span>
                </summary>
                <div class="gsp-report-body">
                    <p><strong>Site:</strong> <a href="<?php echo esc_url( $r->site_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $r->site_url ); ?></a>
                        · <strong>Kind:</strong> <?php echo esc_html( $r->type ); ?>
                        <?php if ( $r->impact ) : ?>· <strong>Impact:</strong> <?php echo esc_html( $r->impact ); ?><?php endif; ?>
                        · <strong>Their ticket:</strong> #<?php echo (int) $r->ticket_id; ?></p>
                    <?php if ( $r->where_seen ) : ?><p><strong>Where:</strong> <?php echo esc_html( $r->where_seen ); ?></p><?php endif; ?>
                    <?php if ( $r->body ) : ?><p><strong>What happened</strong></p><pre><?php echo esc_html( $r->body ); ?></pre><?php endif; ?>
                    <?php if ( $r->expected ) : ?><p><strong>What they expected</strong></p><pre><?php echo esc_html( $r->expected ); ?></pre><?php endif; ?>
                    <?php if ( is_array( $env ) && $env ) : ?>
                        <table class="gsp-report-env">
                            <?php foreach ( $env as $k => $v ) : if ( '' === $v ) { continue; } ?>
                                <tr><td><?php echo esc_html( $k ); ?></td><td><?php echo esc_html( $v ); ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                    <?php endif; ?>
                    <form method="post">
                        <?php wp_nonce_field( 'gsp_report_status_' . (int) $r->id ); ?>
                        <input type="hidden" name="gsp_report_id" value="<?php echo (int) $r->id; ?>">
                        <input type="hidden" name="gsp_report_status" value="<?php echo $done ? 'new' : 'done'; ?>">
                        <p><button type="submit" class="button"><?php echo $done ? 'Open again' : 'Mark done'; ?></button></p>
                    </form>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
    <?php
}

/*
 * Site tools — the admin home for this site.
 *
 * WHY: The SocietyPress plugin hides WordPress's own menus and takes over the
 * dashboard, which suits a society volunteer but not this site. Here the work
 * is blog posts, comment moderation, updates and the hosting panels. The plugin
 * has to stay active, because the email signup form and the donate page run on
 * it, so this hides its admin instead of switching it off.
 */
const GSP_SERVER_HOST = 'dal205.arandomserver.com';
const GSP_WHMCS_URL   = 'https://account.societypress.net/admin/';

function gsp_add_site_tools_menu(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    remove_menu_page( 'societypress' );

    add_menu_page( 'Site tools', 'Site tools', 'manage_options', 'gsp-site-tools', 'gsp_render_site_tools_page', 'dashicons-admin-tools', 2 );

    // SocietyPress removed these at priority 999; a slug that names a core
    // screen links straight to it, and its own submenu comes back with it.
    $pending = (int) wp_count_comments()->moderated;
    $updates = (int) wp_get_update_data()['counts']['total'];
    $bubble  = static fn( int $n ): string => $n ? ' <span class="awaiting-mod">' . $n . '</span>' : '';
    add_menu_page( 'Posts', 'Posts', 'edit_posts', 'edit.php', '', 'dashicons-admin-post', 4 );
    add_menu_page( 'Comments', 'Comments' . $bubble( $pending ), 'moderate_comments', 'edit-comments.php', '', 'dashicons-admin-comments', 5 );
    add_menu_page( 'Updates', 'Updates' . $bubble( $updates ), 'update_core', 'update-core.php', '', 'dashicons-update', 6 );

    add_submenu_page( 'gsp-site-tools', 'Society gallery', 'Society gallery', 'manage_options', 'edit.php?post_type=gsp_society_site' );
    add_submenu_page( 'gsp-site-tools', 'Donations', 'Donations', 'manage_options', 'admin.php?page=sp-donations' );
    add_submenu_page( 'gsp-site-tools', 'Email subscribers', 'Email subscribers', 'manage_options', 'admin.php?page=sp-subscribers' );
    add_submenu_page( 'gsp-site-tools', 'Website visitors', 'Website visitors', 'manage_options', 'admin.php?page=sp-visitors' );
}
add_action( 'admin_menu', 'gsp_add_site_tools_menu', 1000 );

/**
 * Send administrators to Site tools instead of the SocietyPress dashboard.
 *
 * WHY priority 1: the plugin redirects the WordPress dashboard to its own on
 * admin_init at the default priority, so this has to get there first.
 */
function gsp_redirect_to_site_tools(): void {
    global $pagenow;
    if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $on_sp_dashboard = 'admin.php' === $pagenow && 'societypress' === ( $_GET['page'] ?? '' );
    if ( 'index.php' === $pagenow || $on_sp_dashboard ) {
        wp_safe_redirect( admin_url( 'admin.php?page=gsp-site-tools' ) );
        exit;
    }
}
add_action( 'admin_init', 'gsp_redirect_to_site_tools', 1 );

function gsp_site_tools_login_redirect( $redirect_to, $requested, $user ) {
    if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) && ( '' === (string) $requested || admin_url() === $requested ) ) {
        return admin_url( 'admin.php?page=gsp-site-tools' );
    }
    return $redirect_to;
}
add_filter( 'login_redirect', 'gsp_site_tools_login_redirect', 100, 3 );

function gsp_render_site_tools_page(): void {
    $pending = (int) wp_count_comments()->moderated;
    $updates = (int) wp_get_update_data()['counts']['total'];
    $host    = 'https://' . GSP_SERVER_HOST;

    $groups = [
        'This site' => [
            [ 'Write a blog post', admin_url( 'post-new.php' ) ],
            [ 'All posts', admin_url( 'edit.php' ) ],
            [ sprintf( 'Comments to approve (%d)', $pending ), admin_url( 'edit-comments.php?comment_status=moderated' ) ],
            [ sprintf( 'WordPress updates (%d)', $updates ), admin_url( 'update-core.php' ) ],
            [ 'Society gallery', admin_url( 'edit.php?post_type=gsp_society_site' ) ],
            [ 'Donations', admin_url( 'admin.php?page=sp-donations' ) ],
            [ 'Email subscribers', admin_url( 'admin.php?page=sp-subscribers' ) ],
            [ 'Forums', admin_url( 'edit.php?post_type=forum' ) ],
            [ 'Website visitors', admin_url( 'admin.php?page=sp-visitors' ) ],
            [ 'Installs', admin_url( 'admin.php?page=gsp-installs' ) ],
        ],
        'Hosting' => [
            // WHY Hawk Host's address and not port 2087: their client area signs
            // straight in to WHM. WHM's own cpsess addresses die with the session.
            [ 'WHM', 'https://my.hawkhost.com/clientarea.php?action=productdetails&id=292700&dosinglesignon=1', true ],
            [ 'WHMCS', GSP_WHMCS_URL, true ],
            // The app value is what makes Hawk Host open cPanel instead of WHM.
            [ 'cPanel', 'https://my.hawkhost.com/clientarea.php?action=productdetails&id=292700&dosinglesignon=1&app=Email_Accounts', true ],
            // cPanel's login honors goto_uri, so this lands in phpMyAdmin
            // after signing in rather than on the cPanel home screen.
            [ 'phpMyAdmin', $host . ':2083/?goto_uri=' . rawurlencode( '/3rdparty/phpMyAdmin/' ), true ],
        ],
    ];
    ?>
    <style>
    /* WordPress stops a card at 520px, which left most of a wide screen empty. */
    .gsp-tools { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
    .gsp-tools .card { max-width: none; min-width: 0; margin: 0; }
    .gsp-tools__wide { grid-column: 1 / -1; }
    .gsp-tools .gsp-pulse { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
    .gsp-tools .gsp-pulse__panel { border-top: none; }
    .gsp-tools .gsp-pulse__footer { grid-column: 1 / -1; }
    .gsp-tools__numbers { display: flex; flex-wrap: wrap; gap: 8px 32px; margin: 0 0 16px; }
    .gsp-tools__numbers strong { display: block; font-size: 32px; line-height: 1.2; }
    .gsp-tools__pages li { display: flex; justify-content: space-between; gap: 16px; }
    </style>
    <div class="wrap">
        <h1>Site tools</h1>
        <div class="gsp-tools">
            <?php foreach ( $groups as $heading => $links ) : ?>
                <div class="card">
                    <h2 class="title"><?php echo esc_html( $heading ); ?></h2>
                    <ul>
                        <?php foreach ( $links as $link ) : ?>
                            <li><a href="<?php echo esc_url( $link[1] ); ?>"<?php echo empty( $link[2] ) ? '' : ' target="_blank" rel="noopener"'; ?>><?php echo esc_html( $link[0] ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
            <?php gsp_render_site_tools_visitors(); ?>
            <div class="card gsp-tools__wide">
                <h2 class="title">Community Pulse</h2>
                <?php gsp_dashboard_pulse_render(); ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * The last week's visitors, from SocietyPress's own count.
 */
function gsp_render_site_tools_visitors(): void {
    if ( ! function_exists( 'sp_visit_page_label' ) ) {
        return;
    }
    global $wpdb;
    $table = $wpdb->prefix . 'sp_visit_counts';
    $since = wp_date( 'Y-m-d', strtotime( '-6 days' ) );
    $sums  = $wpdb->get_results( $wpdb->prepare( "SELECT kind, SUM(total) AS n FROM {$table} WHERE kind IN ( 'visitors', 'views' ) AND day >= %s GROUP BY kind", $since ), OBJECT_K );
    $pages = $wpdb->get_results( $wpdb->prepare( "SELECT name, SUM(total) AS n FROM {$table} WHERE kind = 'page' AND day >= %s GROUP BY name ORDER BY n DESC LIMIT 5", $since ) );
    ?>
    <div class="card">
        <h2 class="title">Visitors, last 7 days</h2>
        <div class="gsp-tools__numbers">
            <div><strong><?php echo esc_html( number_format_i18n( (int) ( $sums['visitors']->n ?? 0 ) ) ); ?></strong> visitors</div>
            <div><strong><?php echo esc_html( number_format_i18n( (int) ( $sums['views']->n ?? 0 ) ) ); ?></strong> pages viewed</div>
        </div>
        <?php if ( $pages ) : ?>
            <ul class="gsp-tools__pages">
                <?php foreach ( $pages as $page ) : ?>
                    <li><a href="<?php echo esc_url( sp_visit_page_url( $page->name ) ); ?>"><?php echo esc_html( sp_visit_page_label( $page->name ) ); ?></a> <span><?php echo esc_html( number_format_i18n( (int) $page->n ) ); ?></span></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No visits counted yet.</p>
        <?php endif; ?>
        <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=sp-visitors' ) ); ?>">See the full report</a></p>
    </div>
    <?php
}

/**
 * Render the register.
 */
function gsp_render_installs_page(): void {
    global $wpdb;

    $table = gsp_installs_table();
    $rows  = (array) $wpdb->get_results( "SELECT * FROM {$table} ORDER BY last_seen DESC" );
    $ours  = gsp_own_sites();

    // "Using it now" means checked in within two weeks. Sites quiet for longer
    // move to their own list rather than vanishing, so a society that dropped
    // off is noticed, with the day it went quiet.
    $cut     = strtotime( '-14 days', current_time( 'timestamp' ) );
    $active  = [];
    $quiet   = [];
    $mine    = [];
    foreach ( $rows as $row ) {
        $host = (string) wp_parse_url( $row->site_url, PHP_URL_HOST );
        if ( in_array( $host, $ours, true ) || in_array( untrailingslashit( $row->site_url ), $ours, true ) ) {
            $mine[] = $row;
        } elseif ( strtotime( $row->last_seen ) >= $cut ) {
            $active[] = $row;
        } else {
            $quiet[] = $row;
        }
    }
    $latest    = defined( 'SOCIETYPRESS_VERSION' ) ? SOCIETYPRESS_VERSION : '';
    $on_latest = count( array_filter( $active, static function ( $r ) use ( $latest ) { return $r->version === $latest; } ) );
    $hosts     = array_count_values( array_filter( wp_list_pluck( $active, 'host_company' ) ) );
    arsort( $hosts );
    $members   = array_sum( array_map( 'intval', wp_list_pluck( $active, 'members' ) ) );
    $columns   = [ 'Society', 'Where', 'Website', 'SocietyPress', 'WordPress', 'PHP', 'Theme', 'Features on', 'Members', 'Host', 'Last seen' ];

    $table_for = static function ( array $list, string $empty ) use ( $columns ) {
        ?>
        <table class="widefat striped gsp-sortable">
            <thead><tr><?php foreach ( $columns as $c ) : ?><th scope="col"><button type="button" class="button-link"><?php echo esc_html( $c ); ?></button></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php if ( ! $list ) : ?>
                <tr><td colspan="<?php echo count( $columns ); ?>"><?php echo esc_html( $empty ); ?></td></tr>
            <?php endif; ?>
            <?php foreach ( $list as $row ) : ?>
                <tr>
                    <td><?php echo esc_html( $row->society !== '' ? $row->society : '—' ); ?></td>
                    <td><?php echo esc_html( implode( ', ', array_filter( [ $row->city, $row->state ] ) ) ?: '—' ); ?></td>
                    <td><a href="<?php echo esc_url( $row->site_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( preg_replace( '#^https?://#', '', $row->site_url ) ); ?></a></td>
                    <td><?php echo esc_html( $row->version ); ?></td>
                    <td><?php echo esc_html( $row->wp_version ); ?></td>
                    <td><?php echo esc_html( $row->php_version ); ?></td>
                    <td><?php echo esc_html( $row->theme ); ?></td>
                    <td><?php echo esc_html( str_replace( ',', ', ', (string) $row->modules ) ); ?></td>
                    <td data-sort="<?php echo (int) $row->members; ?>"><?php echo esc_html( number_format_i18n( (int) $row->members ) ); ?></td>
                    <td title="<?php echo esc_attr( $row->server_name ); ?>"><?php echo esc_html( $row->host_company ); ?></td>
                    <td data-sort="<?php echo esc_attr( (string) strtotime( $row->last_seen ) ); ?>"><?php echo esc_html( human_time_diff( strtotime( $row->last_seen ), current_time( 'timestamp' ) ) ); ?> ago</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    };
    ?>
    <div class="wrap">
        <h1>Societies using SocietyPress</h1>

        <p class="gsp-installs-headline">
            <strong><?php echo (int) count( $active ); ?></strong> societies using it now
            &nbsp;·&nbsp; <strong><?php echo (int) $on_latest; ?></strong> on the latest version (<?php echo esc_html( $latest ); ?>)
            &nbsp;·&nbsp; <strong><?php echo esc_html( number_format_i18n( $members ) ); ?></strong> active members between them
            <?php if ( $hosts ) : ?>
                &nbsp;·&nbsp; most common host: <strong><?php echo esc_html( (string) array_key_first( $hosts ) ); ?></strong>
            <?php endif; ?>
        </p>
        <p class="description">"Using it now" means it checked in within the last 14 days. Each site checks in once a day. Our own sites are counted separately below.</p>
        <p>
            <a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=gsp_export_installs' ), 'gsp_export_installs' ) ); ?>">Download as a spreadsheet</a>
        </p>

        <h2>Using it now</h2>
        <?php $table_for( $active, 'No societies have checked in during the last 14 days.' ); ?>

        <h2>Gone quiet</h2>
        <p class="description">Checked in before, but not in the last 14 days — uninstalled, or the site may be down.</p>
        <?php $table_for( $quiet, 'Nobody has gone quiet.' ); ?>

        <h2>Our own sites</h2>
        <?php $table_for( $mine, 'None of our own sites have checked in yet.' ); ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="gsp-own-sites">
            <?php wp_nonce_field( 'gsp_own_sites' ); ?>
            <input type="hidden" name="action" value="gsp_own_sites">
            <p>
                <label for="gsp-own-sites"><strong>Which sites are ours</strong> — one web address per line. These are left out of the counts above.</label><br>
                <textarea id="gsp-own-sites" name="sites" rows="4" class="large-text code"><?php echo esc_textarea( implode( "\n", $ours ) ); ?></textarea>
            </p>
            <p><button type="submit" class="button">Save</button></p>
        </form>

        <?php
        // The funnel, in the order a society walks it. The register alone only
        // ever shows the last step, which is why an empty one was impossible
        // to read: nobody could tell whether it meant nobody came, or nobody
        // got through.
        $attempts = $wpdb->get_results( 'SELECT * FROM ' . gsp_attempts_table() . ' ORDER BY last_seen DESC LIMIT 200' );
        $opened   = 0;
        $passed   = 0;
        $failed   = 0;

        foreach ( (array) $attempts as $a ) {
            if ( $a->event === 'opened' ) {
                $opened++;
            } elseif ( $a->event === 'requirements' ) {
                if ( $a->result === 'passed' ) {
                    $passed++;
                } else {
                    $failed++;
                }
            }
        }
        ?>

        <h2>Installer attempts</h2>

        <p>
            <strong><?php echo (int) $opened; ?></strong> opened the installer,
            <strong><?php echo (int) $passed; ?></strong> passed the requirements check,
            <strong><?php echo (int) $failed; ?></strong> were turned away by it.
        </p>

        <p class="description">
            A host that fails the requirements check never reaches WordPress, so it can
            never appear in the register below. That gap is the point of this table.
        </p>

        <table class="widefat striped" style="margin-bottom:2em">
            <thead>
                <tr>
                    <th>Host</th>
                    <th>Step</th>
                    <th>Result</th>
                    <th>Last seen</th>
                    <th>Attempts</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! $attempts ) : ?>
                    <tr><td colspan="5">No installer attempts recorded yet.</td></tr>
                <?php else : ?>
                    <?php foreach ( $attempts as $a ) : ?>
                        <tr>
                            <td><?php echo esc_html( $a->host ); ?></td>
                            <td><?php echo esc_html( $a->event ); ?></td>
                            <td><?php echo esc_html( $a->result ); ?></td>
                            <td><?php echo esc_html( human_time_diff( strtotime( $a->last_seen ) ) ); ?> ago</td>
                            <td><?php echo (int) $a->attempts; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
    <script>
    // Click a column heading to sort by it; click again to reverse.
    document.querySelectorAll( '.gsp-sortable' ).forEach( function ( table ) {
        table.querySelectorAll( 'thead button' ).forEach( function ( btn, col ) {
            btn.addEventListener( 'click', function () {
                var body = table.tBodies[0], rows = Array.prototype.slice.call( body.rows );
                if ( rows.length < 2 ) { return; }
                var dir = btn.dataset.dir === 'asc' ? -1 : 1;
                table.querySelectorAll( 'thead button' ).forEach( function ( b ) { delete b.dataset.dir; } );
                btn.dataset.dir = dir === 1 ? 'asc' : 'desc';
                var key = function ( r ) { var c = r.cells[ col ]; return c.dataset.sort !== undefined ? parseFloat( c.dataset.sort ) : c.textContent.trim().toLowerCase(); };
                rows.sort( function ( a, b ) { var x = key( a ), y = key( b ); return ( x > y ? 1 : x < y ? -1 : 0 ) * dir; } );
                rows.forEach( function ( r ) { body.appendChild( r ); } );
            } );
        } );
    } );
    </script>
    <?php
}

/**
 * Our own sites, kept out of the headline counts.
 *
 * WHY a saved list rather than written into the code: this theme is public,
 * and the list includes private test sites whose addresses must not appear
 * in the repository.
 *
 * @return string[] Hosts or full addresses, as entered.
 */
function gsp_own_sites(): array {
    $saved = get_option( 'gsp_own_sites', null );
    if ( null === $saved ) {
        $saved = [ 'societypress.net', 'demo.societypress.net', 'getsocietypress.org', 'demo.getsocietypress.org' ];
    }
    return array_values( array_filter( array_map( 'trim', (array) $saved ) ) );
}

/**
 * Save the "which sites are ours" list.
 */
function gsp_save_own_sites(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'You do not have permission to do that.' );
    }
    check_admin_referer( 'gsp_own_sites' );
    $lines = preg_split( '/\r\n|\r|\n/', (string) wp_unslash( $_POST['sites'] ?? '' ) );
    $clean = [];
    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( '' === $line ) {
            continue;
        }
        // Accept "example.org", "https://example.org/" or "example.org/sub".
        $clean[] = preg_match( '#^https?://#', $line ) ? untrailingslashit( esc_url_raw( $line ) ) : sanitize_text_field( $line );
    }
    update_option( 'gsp_own_sites', $clean, false );
    wp_safe_redirect( admin_url( 'admin.php?page=gsp-installs' ) );
    exit;
}
add_action( 'admin_post_gsp_own_sites', 'gsp_save_own_sites' );


/**
 * Hand the whole register over as a spreadsheet.
 *
 * WHY the full table rather than the 500 rows on screen: a report you can only
 *      read is half a report. This is the copy that goes into a board update or
 *      a grant application, and it should never be a truncated one.
 */
function gsp_export_installs(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'You do not have permission to do that.' );
    }
    check_admin_referer( 'gsp_export_installs' );

    global $wpdb;
    $rows = $wpdb->get_results( 'SELECT society, city, state, site_url, version, wp_version, php_version, theme, modules, members, host_company, server_name, first_seen, last_seen, check_ins FROM ' . gsp_installs_table() . ' ORDER BY last_seen DESC' );

    nocache_headers();
    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename=societypress-installs-' . gmdate( 'Y-m-d' ) . '.csv' );

    $out = fopen( 'php://output', 'w' );
    fputcsv( $out, [ 'Society', 'City', 'State', 'Website', 'SocietyPress', 'WordPress', 'PHP', 'Theme', 'Features on', 'Active members', 'Host', 'Server name', 'First seen', 'Last seen', 'Check-ins' ], ',', '"', '\\' );

    foreach ( (array) $rows as $row ) {
        fputcsv( $out, [ $row->society, $row->city, $row->state, $row->site_url, $row->version, $row->wp_version, $row->php_version, $row->theme, str_replace( ',', ', ', (string) $row->modules ), $row->members, $row->host_company, $row->server_name, $row->first_seen, $row->last_seen, $row->check_ins ], ',', '"', '\\' );
    }

    fclose( $out );
    exit;
}
add_action( 'admin_post_gsp_export_installs', 'gsp_export_installs' );


// ============================================================================
// INSTALL ATTEMPTS — the step before the register
//
// WHY it exists: the register can only hear from an install that finished. A
//      society whose host fails the installer's requirements gate never gets a
//      WordPress, never gets a plugin, and never checks in — so on our side it
//      is indistinguishable from somebody who downloaded the file and never
//      opened it. Those two are the same silence and completely different
//      problems. One means the funnel is empty; the other means it is leaking.
//
// WHY so little is sent: the register's three-facts rule applies here too. The
//      installer reports that it ran, whether the gate passed, and the host it
//      ran on. It does not report PHP versions, missing extensions or anything
//      else describing somebody's server. Knowing that a host bounced is worth
//      having; fingerprinting it is not worth what it costs in trust.
// ============================================================================

/**
 * Table name for install attempts.
 */
function gsp_attempts_table(): string {
    global $wpdb;

    return $wpdb->prefix . 'gsp_install_attempts';
}

/**
 * Create the attempts table.
 *
 * WHY host+event is the key: like the register, this answers "where does this
 *      host stand now", not "what happened every time". The history lives in
 *      the JSONL log, which is append-only and never truncated by an upsert.
 */
function gsp_create_attempts_table(): void {
    global $wpdb;

    $table   = gsp_attempts_table();
    $collate = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta(
        "CREATE TABLE {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            host VARCHAR(255) NOT NULL,
            event VARCHAR(32) NOT NULL DEFAULT '',
            result VARCHAR(16) NOT NULL DEFAULT '',
            first_seen DATETIME NOT NULL,
            last_seen DATETIME NOT NULL,
            attempts BIGINT UNSIGNED NOT NULL DEFAULT 1,
            PRIMARY KEY (id),
            UNIQUE KEY host_event (host, event),
            KEY result (result),
            KEY last_seen (last_seen)
        ) {$collate};"
    );
}
add_action( 'after_switch_theme', 'gsp_create_attempts_table' );

/**
 * Where the durable register history lives.
 *
 * WHY outside the web root: the same reason the download log is there — it is
 *      ours, not the public's, and a file under public_html is one bad rewrite
 *      rule away from being a download.
 */
function gsp_installs_log_path(): string {
    return dirname( ABSPATH, 2 ) . '/gsp-analytics/installs.jsonl';
}

/**
 * Write one line of register history.
 *
 * WHY this exists at all: the server's own access logs keep about five days,
 *      which is shorter than the plugin's weekly check-in interval. A register
 *      whose evidence expires before its next report cannot be investigated
 *      after the fact — the question "did anybody try last month" had no
 *      answer anywhere. This file is the answer.
 *
 * WHY rejects are logged too: a check-in refused for a bad URL is a society
 *      trying to reach us and failing. Storing nothing made a misconfigured
 *      install look exactly like an install that does not exist.
 */
function gsp_installs_log( string $outcome, array $data ): void {
    $path = gsp_installs_log_path();
    $dir  = dirname( $path );

    if ( ! is_dir( $dir ) ) {
        @mkdir( $dir, 0755, true );
    }

    $line = wp_json_encode(
        array_merge(
            [
                'time'    => gmdate( 'c' ),
                'outcome' => $outcome,
                'ip'      => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
                'ua'      => isset( $_SERVER['HTTP_USER_AGENT'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 200 ) : '',
            ],
            $data
        )
    );

    if ( $line ) {
        @file_put_contents( $path, $line . "\n", FILE_APPEND | LOCK_EX );
    }
}

/**
 * Accept an install attempt beacon.
 *
 * WHY it is open like the register: same reasoning, and less is at stake here
 *      — the endpoint writes one host and one of two words.
 */
function gsp_register_attempts_route(): void {
    register_rest_route(
        'societypress/v1',
        '/installs/attempt',
        [
            'methods'             => 'POST',
            'callback'            => 'gsp_receive_install_attempt',
            'permission_callback' => '__return_true',
        ]
    );
}
add_action( 'rest_api_init', 'gsp_register_attempts_route' );

/**
 * Store one attempt.
 */
function gsp_receive_install_attempt( WP_REST_Request $request ) {
    global $wpdb;

    $host   = sanitize_text_field( (string) $request->get_param( 'host' ) );
    $event  = sanitize_key( (string) $request->get_param( 'event' ) );
    $result = sanitize_key( (string) $request->get_param( 'result' ) );

    // Only the words this endpoint knows. Anything else is somebody poking at
    // it, and a register full of invented event names is worse than empty.
    $known_events  = [ 'opened', 'requirements' ];
    $known_results = [ 'passed', 'failed', 'ok' ];

    if ( $host === '' || ! in_array( $event, $known_events, true ) || ! in_array( $result, $known_results, true ) ) {
        gsp_installs_log( 'attempt_rejected', [ 'host' => mb_substr( $host, 0, 255 ), 'event' => $event, 'result' => $result ] );
        return new WP_REST_Response( [ 'ok' => false ], 400 );
    }

    $throttle = 'gsp_attempt_seen_' . md5( $host . '|' . $event );
    if ( get_transient( $throttle ) ) {
        gsp_installs_log( 'attempt_throttled', [ 'host' => $host, 'event' => $event, 'result' => $result ] );
        return new WP_REST_Response( [ 'ok' => true ], 200 );
    }
    set_transient( $throttle, 1, 10 * MINUTE_IN_SECONDS );

    $now = current_time( 'mysql' );

    $wpdb->query(
        $wpdb->prepare(
            'INSERT INTO ' . gsp_attempts_table() . ' (host, event, result, first_seen, last_seen, attempts)
             VALUES (%s, %s, %s, %s, %s, 1)
             ON DUPLICATE KEY UPDATE result = VALUES(result), last_seen = VALUES(last_seen), attempts = attempts + 1',
            mb_substr( $host, 0, 255 ),
            $event,
            $result,
            $now,
            $now
        )
    );

    gsp_installs_log( 'attempt', [ 'host' => $host, 'event' => $event, 'result' => $result ] );

    return new WP_REST_Response( [ 'ok' => true ], 200 );
}


/**
 * Create the ENS migration walkthrough page under Docs, once.
 *
 * WHY here rather than by hand: the template is matched by slug, so the page
 * must exist for /docs/ens-migration-walkthrough/ to resolve, and a page that
 * only appears after somebody remembers to make it in wp-admin is a deploy
 * step waiting to be missed. Runs on the first request after deploy; the
 * option (autoloaded, so checking it costs no query) stops it running again,
 * and means a page deliberately removed stays gone.
 */
function gsp_ensure_walkthrough_page() {
    if ( get_option( 'gsp_walkthrough_page_created' ) ) {
        return;
    }
    $parent = get_page_by_path( 'docs' );
    if ( ! $parent ) {
        return; // Try again once the Docs page exists.
    }
    if ( ! get_page_by_path( 'docs/ens-migration-walkthrough' ) ) {
        wp_insert_post( array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'A Migration, Start to Finish',
            'post_name'   => 'ens-migration-walkthrough',
            'post_parent' => $parent->ID,
        ) );
    }
    update_option( 'gsp_walkthrough_page_created', 1, true );
}
add_action( 'init', 'gsp_ensure_walkthrough_page' );


/**
 * Send the retired /news/ address to /blog/.
 *
 * WHY: the blog used to live at /news/, and old links, bookmarks and search
 *      results still point there. A permanent redirect keeps them working and
 *      tells search engines the new address. Pagination (/news/page/2/) maps
 *      across too.
 */
function gsp_redirect_news_to_blog(): void {
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( 'news' === $path || 0 === strpos( $path, 'news/' ) ) {
        wp_safe_redirect( home_url( '/blog/' . substr( $path, 5 ) ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'gsp_redirect_news_to_blog', 1 );


/**
 * Print one of the Arthur the Archivist owl illustrations.
 *
 * WHY: Arthur is decorative — he sets the tone but never carries meaning a
 *      screen reader would miss — so the image is hidden from assistive tech.
 *      Width and height are read from the file so the browser reserves the
 *      space before the image loads and the page doesn't jump.
 *
 * @param string $pose     File slug in images/arthur/ (e.g. 'welcoming').
 * @param string $modifier BEM modifier controlling size and placement.
 */
function gsp_arthur( string $pose, string $modifier = 'hero' ): void {
    $file = get_template_directory() . '/images/arthur/arthur-' . $pose . '.webp';
    if ( ! is_readable( $file ) ) {
        return;
    }
    $size = getimagesize( $file );
    printf(
        '<img class="arthur arthur--%1$s" src="%2$s" width="%3$d" height="%4$d" alt="" aria-hidden="true" decoding="async">',
        esc_attr( $modifier ),
        esc_url( get_template_directory_uri() . '/images/arthur/arthur-' . $pose . '.webp' ),
        (int) ( $size[0] ?? 0 ),
        (int) ( $size[1] ?? 0 )
    );
}


/**
 * Remember browsers that an administrator has logged in from.
 *
 * WHY: the header carries no Log In link — nearly every visitor here is a
 *      prospective society, not an account holder. The site's own admins
 *      still want one-click access, and the only way to know "this is an
 *      admin" before they log in is a marker left by a previous login.
 *      The cookie holds no identity or credentials; it only decides whether
 *      a Log In link is drawn.
 */
const GSP_ADMIN_BROWSER_COOKIE = 'gsp_admin_browser';

function gsp_mark_admin_browser( string $user_login, WP_User $user ): void {
    if ( user_can( $user, 'manage_options' ) ) {
        setcookie( GSP_ADMIN_BROWSER_COOKIE, '1', array(
            'expires'  => time() + 5 * YEAR_IN_SECONDS,
            'path'     => '/',
            'secure'   => is_ssl(),
            'httponly' => true,
            'samesite' => 'Lax',
        ) );
    }
}
add_action( 'wp_login', 'gsp_mark_admin_browser', 10, 2 );

/**
 * Header account links: shown only to admins, or to a browser an admin has
 * logged in from before. Everyone else sees nothing here.
 */
function gsp_render_admin_header_links(): void {
    if ( is_user_logged_in() ) {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        printf(
            '<a class="nav-actions__link" href="%1$s">%2$s</a><a class="nav-actions__link" href="%3$s">%4$s</a>',
            esc_url( admin_url() ),
            esc_html__( 'Admin', 'getsocietypress' ),
            esc_url( wp_logout_url( home_url( '/' ) ) ),
            esc_html__( 'Log Out', 'getsocietypress' )
        );
        return;
    }
    if ( ! empty( $_COOKIE[ GSP_ADMIN_BROWSER_COOKIE ] ) ) {
        printf(
            '<a class="nav-actions__link" href="%1$s">%2$s</a>',
            esc_url( wp_login_url( home_url( add_query_arg( array() ) ) ) ),
            esc_html__( 'Log In', 'getsocietypress' )
        );
    }
}


/* ==========================================================================
   GOOGLE DRIVE RELAY

   WHY this exists: SocietyPress copies each backup into the society's own
   Google Drive. Google only lets a registered app do that, and the app's
   secret cannot ship inside a plugin anyone can download. So the secret lives
   here, and this relay does the three things that need it: send the
   volunteer to Google, trade Google's one-time sign-in code for passes, and
   renew the hourly pass. It stores nothing. Backup files never come here —
   the society's site uploads straight to Google.

   The secret is read from a file outside the web root (gsp-secrets/), never
   from the theme or the database.
   ========================================================================== */

/**
 * The Google app's id and secret, or null when the file is missing.
 */
function gsp_drive_client(): ?array {
    static $client = null;
    if ( null === $client ) {
        $path   = defined( 'GSP_DRIVE_CLIENT_FILE' ) ? GSP_DRIVE_CLIENT_FILE : dirname( ABSPATH, 2 ) . '/gsp-secrets/google-drive-client.json';
        $data   = is_readable( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null;
        $web    = is_array( $data ) ? ( $data['web'] ?? [] ) : [];
        $client = ( ! empty( $web['client_id'] ) && ! empty( $web['client_secret'] ) ) ? $web : [];
    }
    return $client ?: null;
}

/**
 * Must match the redirect address registered with Google, character for
 * character, or Google refuses the sign-in.
 */
function gsp_drive_redirect_uri(): string {
    return 'https://societypress.net/wp-json/societypress/v1/drive/callback';
}

/**
 * Sign and unsign the round-trip state.
 *
 * WHY signed: the relay keeps no record between sending the volunteer to
 *      Google and Google sending them back, so the address to return them to
 *      rides along inside Google's state value. Signing it means nobody can
 *      swap in a different address and have a society's sign-in code
 *      delivered to them.
 */
function gsp_drive_state_key(): string {
    $client = gsp_drive_client();
    return hash_hmac( 'sha256', 'gsp-drive-state', (string) ( $client['client_secret'] ?? '' ) );
}

function gsp_drive_sign( array $data ): string {
    $payload = rtrim( strtr( base64_encode( (string) wp_json_encode( $data ) ), '+/', '-_' ), '=' );
    return $payload . '.' . hash_hmac( 'sha256', $payload, gsp_drive_state_key() );
}

function gsp_drive_unsign( string $signed ): ?array {
    $parts = explode( '.', $signed, 2 );
    if ( 2 !== count( $parts ) || ! hash_equals( hash_hmac( 'sha256', $parts[0], gsp_drive_state_key() ), $parts[1] ) ) {
        return null;
    }
    $data = json_decode( (string) base64_decode( strtr( $parts[0], '-_', '+/' ) ), true );
    return is_array( $data ) ? $data : null;
}

/**
 * The return address a society's site hands us, if it is one we accept.
 *
 * WHY so narrow: it must be the admin-post.php of the same site that is being
 *      connected. That is the only place a SocietyPress site ever asks to be
 *      sent back to, and refusing everything else keeps the relay from being
 *      used to bounce visitors to arbitrary addresses.
 */
function gsp_drive_valid_return( string $site, string $return ): bool {
    $s = wp_parse_url( $site );
    $r = wp_parse_url( $return );
    if ( empty( $s['host'] ) || empty( $r['host'] ) || empty( $r['scheme'] ) || empty( $r['path'] ) ) {
        return false;
    }
    return in_array( $r['scheme'], [ 'https', 'http' ], true )
        && strtolower( $s['host'] ) === strtolower( $r['host'] )
        && '/wp-admin/admin-post.php' === substr( $r['path'], -strlen( '/wp-admin/admin-post.php' ) );
}

/**
 * Per-address limit so the open endpoints cannot be hammered.
 */
function gsp_drive_throttled( string $bucket, int $limit ): bool {
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $key = 'gsp_drive_' . $bucket . '_' . md5( $ip );
    $n   = (int) get_transient( $key );
    if ( $n >= $limit ) {
        return true;
    }
    set_transient( $key, $n + 1, HOUR_IN_SECONDS );
    return false;
}

/**
 * The page a volunteer sees before Google: which site is asking.
 *
 * WHY a page at all, not a straight bounce to Google: Google's screen names
 *      SocietyPress, not the society. Without this step a stranger could send
 *      someone a link that connects THEIR Drive to the stranger's site.
 *      Naming the site first, in plain words, is the guard.
 *
 * URL: https://societypress.net/?gsp_drive_connect=1&site=…&return=…&state=…
 */
function gsp_drive_connect_page(): void {
    if ( empty( $_GET['gsp_drive_connect'] ) ) {
        return;
    }

    $site   = esc_url_raw( wp_unslash( $_GET['site'] ?? '' ) );
    $return = esc_url_raw( wp_unslash( $_GET['return'] ?? '' ) );
    $state  = preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_GET['state'] ?? '' ) );
    $client = gsp_drive_client();

    if ( ! $client || strlen( $state ) < 20 || ! gsp_drive_valid_return( $site, $return ) ) {
        wp_die(
            esc_html__( 'This Google Drive connection link is not valid. Go back to your society’s website and click “Connect Google Drive” again.', 'getsocietypress' ),
            esc_html__( 'Link not valid', 'getsocietypress' ),
            [ 'response' => 400 ]
        );
    }

    $google = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query(
        [
            'client_id'     => $client['client_id'],
            'redirect_uri'  => gsp_drive_redirect_uri(),
            'response_type' => 'code',
            'scope'         => 'https://www.googleapis.com/auth/drive.file',
            'access_type'   => 'offline',
            // WHY consent every time: Google only hands out the long-lived
            // pass on a consent screen. A volunteer reconnecting after a
            // disconnect would otherwise come back with nothing to keep.
            'prompt'        => 'consent',
            'state'         => gsp_drive_sign( [ 'r' => $return, 's' => $state, 't' => time() ] ),
        ],
        '',
        '&',
        PHP_QUERY_RFC3986
    );
    $cancel = add_query_arg( 'sp_drive_error', 'cancelled', $return );
    $host   = (string) wp_parse_url( $site, PHP_URL_HOST );

    status_header( 200 );
    nocache_headers();
    get_header();
    ?>
    <div class="page-header">
        <div class="container">
            <h1><?php esc_html_e( 'Connect Google Drive', 'getsocietypress' ); ?></h1>
        </div>
    </div>
    <div class="page-content">
        <div class="container container--narrow">
            <p>
                <?php
                printf(
                    /* translators: %s: website address, e.g. example.org */
                    esc_html__( 'The website %s wants to save copies of its backups in your Google Drive.', 'getsocietypress' ),
                    '<strong>' . esc_html( $host ) . '</strong>'
                );
                ?>
            </p>
            <p><?php esc_html_e( 'It will only be able to see the files it puts there. Nothing else in your Drive.', 'getsocietypress' ); ?></p>
            <p><?php esc_html_e( 'If you didn’t just click “Connect Google Drive” on that website yourself, close this page.', 'getsocietypress' ); ?></p>
            <p>
                <a class="btn btn-primary" href="<?php echo esc_url( $google ); ?>"><?php esc_html_e( 'Continue to Google', 'getsocietypress' ); ?></a>
                &nbsp; <a href="<?php echo esc_url( $cancel ); ?>"><?php esc_html_e( 'Cancel', 'getsocietypress' ); ?></a>
            </p>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}
add_action( 'template_redirect', 'gsp_drive_connect_page' );

function gsp_register_drive_routes(): void {
    register_rest_route( 'societypress/v1', '/drive/callback', [
        'methods'             => 'GET',
        'callback'            => 'gsp_drive_callback',
        'permission_callback' => '__return_true',
    ] );
    register_rest_route( 'societypress/v1', '/drive/token', [
        'methods'             => 'POST',
        'callback'            => 'gsp_drive_token',
        'permission_callback' => '__return_true',
    ] );
    register_rest_route( 'societypress/v1', '/drive/refresh', [
        'methods'             => 'POST',
        'callback'            => 'gsp_drive_refresh',
        'permission_callback' => '__return_true',
    ] );
}
add_action( 'rest_api_init', 'gsp_register_drive_routes' );

/**
 * Google sends the volunteer here; pass them and the one-time code home.
 *
 * WHY hand over the code and not the passes: the code is single-use, dies in
 * minutes, and is worthless without the secret. The society's site then
 * trades it for passes server to server, so the long-lived pass never
 * travels through a browser address bar.
 */
function gsp_drive_callback( WP_REST_Request $request ) {
    $state = gsp_drive_unsign( (string) $request->get_param( 'state' ) );
    if ( ! $state || empty( $state['r'] ) || empty( $state['s'] ) || time() - (int) ( $state['t'] ?? 0 ) > 30 * MINUTE_IN_SECONDS ) {
        return new WP_REST_Response( [ 'error' => 'invalid_state' ], 400 );
    }

    $code = (string) $request->get_param( 'code' );
    $args = ( '' === $code )
        ? [ 'sp_drive_error' => 'cancelled' ]
        : [ 'sp_drive_code' => rawurlencode( $code ), 'sp_drive_state' => rawurlencode( (string) $state['s'] ) ];

    wp_redirect( add_query_arg( $args, (string) $state['r'] ) );
    exit;
}

/**
 * Ask Google for passes with the secret attached; return only what the site needs.
 */
function gsp_drive_google_token( array $params ) {
    $client = gsp_drive_client();
    if ( ! $client ) {
        return new WP_REST_Response( [ 'error' => 'relay_not_configured' ], 503 );
    }

    $response = wp_remote_post( 'https://oauth2.googleapis.com/token', [
        'timeout' => 20,
        'body'    => array_merge( $params, [
            'client_id'     => $client['client_id'],
            'client_secret' => $client['client_secret'],
        ] ),
    ] );
    if ( is_wp_error( $response ) ) {
        return new WP_REST_Response( [ 'error' => 'google_unreachable' ], 502 );
    }

    $body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
    if ( empty( $body['access_token'] ) ) {
        // Pass Google's reason through: "invalid_grant" means the society
        // removed access or the pass expired, and the site tells the
        // volunteer to connect again rather than reporting an outage.
        return new WP_REST_Response( [ 'error' => sanitize_key( (string) ( $body['error'] ?? 'google_error' ) ) ], 400 );
    }

    return new WP_REST_Response( array_filter( [
        'access_token'  => (string) $body['access_token'],
        'expires_in'    => (int) ( $body['expires_in'] ?? 3600 ),
        'refresh_token' => (string) ( $body['refresh_token'] ?? '' ),
    ] ), 200 );
}

function gsp_drive_token( WP_REST_Request $request ) {
    if ( gsp_drive_throttled( 'token', 30 ) ) {
        return new WP_REST_Response( [ 'error' => 'rate_limited' ], 429 );
    }
    $code = (string) $request->get_param( 'code' );
    if ( '' === $code ) {
        return new WP_REST_Response( [ 'error' => 'missing_code' ], 400 );
    }
    return gsp_drive_google_token( [
        'grant_type'   => 'authorization_code',
        'code'         => $code,
        'redirect_uri' => gsp_drive_redirect_uri(),
    ] );
}

function gsp_drive_refresh( WP_REST_Request $request ) {
    if ( gsp_drive_throttled( 'refresh', 120 ) ) {
        return new WP_REST_Response( [ 'error' => 'rate_limited' ], 429 );
    }
    $refresh = (string) $request->get_param( 'refresh_token' );
    if ( '' === $refresh ) {
        return new WP_REST_Response( [ 'error' => 'missing_refresh_token' ], 400 );
    }
    return gsp_drive_google_token( [
        'grant_type'    => 'refresh_token',
        'refresh_token' => $refresh,
    ] );
}


/*
 * Society gallery — the cards at the top of /showcase/.
 *
 * WHY the cards live in the database and never in this theme: the theme is in
 * a public repo, and no society gets named anywhere public until it has said
 * yes in writing. The permission box below enforces that.
 */
function gsp_register_society_sites(): void {
    register_post_type( 'gsp_society_site', [
        'labels'       => [
            'name'                  => 'Society gallery',
            'singular_name'         => 'Society',
            'add_new'               => 'Add a society',
            'add_new_item'          => 'Add a society',
            'edit_item'             => 'Edit society',
            'search_items'          => 'Search societies',
            'not_found'             => 'No societies yet.',
            'featured_image'        => 'Homepage screenshot',
            'set_featured_image'    => 'Choose a screenshot',
            'remove_featured_image' => 'Remove screenshot',
            'use_featured_image'    => 'Use as screenshot',
        ],
        // No page of its own: a society appears on /showcase/ and nowhere else.
        'public'       => false,
        'show_ui'      => true,
        // Site tools adds the menu link, after SocietyPress clears the sidebar.
        'show_in_menu' => false,
        'supports'     => [ 'title', 'thumbnail', 'page-attributes' ],
    ] );
}
add_action( 'init', 'gsp_register_society_sites' );

function gsp_society_title_placeholder( $text, $post ) {
    return 'gsp_society_site' === $post->post_type ? 'Name of the society' : $text;
}
add_filter( 'enter_title_here', 'gsp_society_title_placeholder', 10, 2 );

function gsp_is_gallery_preview(): bool {
    return isset( $_GET['gallery-preview'] ) && current_user_can( 'manage_options' );
}

/**
 * The societies to show, in the order set on each card.
 */
function gsp_get_society_sites( bool $include_drafts = false ): array {
    $args = [
        'post_type'   => 'gsp_society_site',
        'post_status' => $include_drafts ? [ 'publish', 'draft', 'pending' ] : 'publish',
        'numberposts' => -1,
        'orderby'     => [ 'menu_order' => 'ASC', 'title' => 'ASC' ],
    ];
    if ( ! $include_drafts ) {
        // Checked again here so a card published by some other route, such as
        // an import, still stays off the page without permission.
        $args['meta_key']   = '_gsp_society_permission';
        $args['meta_value'] = '1';
    }
    return get_posts( $args );
}

function gsp_add_society_box(): void {
    add_meta_box( 'gsp-society-details', 'About this society', 'gsp_render_society_box', 'gsp_society_site', 'normal', 'high' );
}
add_action( 'add_meta_boxes_gsp_society_site', 'gsp_add_society_box' );

function gsp_render_society_box( WP_Post $post ): void {
    $value = static fn( string $key ): string => (string) get_post_meta( $post->ID, '_gsp_society_' . $key, true );
    wp_nonce_field( 'gsp_society_save', 'gsp_society_nonce' );
    ?>
    <p>
        <label for="gsp-society-city"><strong>City and state</strong></label>
        <input type="text" class="widefat" id="gsp-society-city" name="gsp_society_city" value="<?php echo esc_attr( $value( 'city' ) ); ?>">
    </p>
    <p>
        <label for="gsp-society-uses"><strong>What they use SocietyPress for, in one sentence</strong></label>
        <textarea class="widefat" rows="2" id="gsp-society-uses" name="gsp_society_uses"><?php echo esc_textarea( $value( 'uses' ) ); ?></textarea>
    </p>
    <p>
        <label for="gsp-society-url"><strong>Website address</strong></label>
        <input type="url" class="widefat" id="gsp-society-url" name="gsp_society_url" placeholder="https://" value="<?php echo esc_attr( $value( 'url' ) ); ?>">
    </p>
    <p>
        <label for="gsp-society-note"><strong>Disclosure (optional)</strong></label>
        <input type="text" class="widefat" id="gsp-society-note" name="gsp_society_note" value="<?php echo esc_attr( $value( 'note' ) ); ?>">
        <span class="description">Shown in small print on the card. Use it if you hold a role at this society.</span>
    </p>
    <p>
        <label>
            <input type="checkbox" name="gsp_society_permission" value="1" <?php checked( $value( 'permission' ), '1' ); ?>>
            <strong>This society gave written permission to appear here</strong>
        </label><br>
        <span class="description">Without this, the card stays a draft.</span>
    </p>
    <p>
        <a href="<?php echo esc_url( home_url( '/showcase/?gallery-preview=1' ) ); ?>" target="_blank" rel="noopener">Preview the gallery with drafts</a> (save first)
    </p>
    <?php
}

function gsp_society_form_submitted(): bool {
    return isset( $_POST['gsp_society_nonce'] )
        && wp_verify_nonce( sanitize_key( $_POST['gsp_society_nonce'] ), 'gsp_society_save' );
}

/**
 * Keep a card in draft until permission is recorded.
 */
function gsp_hold_society_without_permission( array $data, array $postarr ): array {
    if ( 'gsp_society_site' !== $data['post_type'] || ! in_array( $data['post_status'], [ 'publish', 'future', 'private' ], true ) ) {
        return $data;
    }
    // Quick Edit does not send the box, so it goes by what was saved before.
    $allowed = gsp_society_form_submitted()
        ? ! empty( $_POST['gsp_society_permission'] )
        : '1' === get_post_meta( (int) ( $postarr['ID'] ?? 0 ), '_gsp_society_permission', true );
    if ( ! $allowed ) {
        $data['post_status'] = 'draft';
    }
    return $data;
}
add_filter( 'wp_insert_post_data', 'gsp_hold_society_without_permission', 10, 2 );

function gsp_save_society_box( int $post_id ): void {
    if ( ! gsp_society_form_submitted() || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    $post = wp_unslash( $_POST );
    // wp_slash because update_post_meta strips a layer of slashes itself.
    update_post_meta( $post_id, '_gsp_society_city', wp_slash( sanitize_text_field( $post['gsp_society_city'] ?? '' ) ) );
    update_post_meta( $post_id, '_gsp_society_uses', wp_slash( sanitize_textarea_field( $post['gsp_society_uses'] ?? '' ) ) );
    update_post_meta( $post_id, '_gsp_society_url', wp_slash( esc_url_raw( $post['gsp_society_url'] ?? '', [ 'https', 'http' ] ) ) );
    update_post_meta( $post_id, '_gsp_society_note', wp_slash( sanitize_text_field( $post['gsp_society_note'] ?? '' ) ) );
    update_post_meta( $post_id, '_gsp_society_permission', empty( $post['gsp_society_permission'] ) ? '0' : '1' );
}
add_action( 'save_post_gsp_society_site', 'gsp_save_society_box' );
