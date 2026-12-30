<?php
/**
 * Numbers check: does what the admin screens show match what is in the database?
 *
 * WHY: The browser test proves pages load. It never noticed that retention
 *      always read 0% or that the Dashboard and Membership Reports disagreed
 *      about how many members had lapsed. This draws each screen the way an
 *      administrator sees it, reads the numbers off it, and compares them with
 *      counts made separately here.
 *
 * WHY the queries are written out instead of calling the plugin's helpers: a
 *      check that shares code with the thing it checks would be wrong in the
 *      same way and pass. Keep it that way when adding to it.
 *
 * It changes nothing. Every database write, email and outside request is
 * blocked while it runs, and it prints only labels and numbers.
 *
 * Run by scripts/deploy.sh after each deploy, or on its own with:
 *   ./scripts/deploy.sh numbers
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    exit;
}

global $wpdb;
$p     = $wpdb->prefix . 'sp_';
$today = current_time( 'Y-m-d' );
$year  = substr( $today, 0, 4 );
$jan1  = $year . '-01-01';
$dec31 = $year . '-12-31';

// ---- Read-only guard --------------------------------------------------------

add_filter( 'query', function ( $q ) {
    $q_trim = ltrim( $q, " \t\r\n(" );
    $reads  = preg_match( '/^(SELECT|SHOW|DESCRIBE|DESC|EXPLAIN|SET)\b/i', $q_trim )
        && ! preg_match( '/\bFOR UPDATE\b|\bGET_LOCK\b|\bINTO\s+OUTFILE\b/i', $q_trim );
    // Saved copies of these counts last five minutes. Reading one would check
    // an old answer instead of the code that was just deployed.
    $cached = strpos( $q, '_transient_sp_dashboard' ) !== false || strpos( $q, '_transient_sp_insights' ) !== false;
    return $reads && ! $cached ? $q : 'SELECT 1 FROM DUAL WHERE 1 = 0';
}, PHP_INT_MAX );
add_filter( 'pre_wp_mail', '__return_false', PHP_INT_MAX );
add_filter( 'pre_http_request', static fn() => new WP_Error( 'blocked', 'Blocked during the numbers check' ), PHP_INT_MAX );
add_filter( 'wp_redirect', static function ( $to ) {
    throw new RuntimeException( 'redirected' );
}, 1 );

// ---- Reading the screens ----------------------------------------------------

/** A screen's text, one piece per line, or null when this site doesn't have it. */
function spnc_screen( string $slug, array $get = [] ): ?string {
    $_GET     = [ 'page' => $slug ] + $get;
    $_REQUEST = $_GET;
    $_POST    = [];
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI']    = '/wp-admin/admin.php?' . http_build_query( $_GET );
    $_SERVER['HTTP_HOST']      = (string) wp_parse_url( home_url(), PHP_URL_HOST );
    $GLOBALS['pagenow']     = 'admin.php';
    $GLOBALS['plugin_page'] = $slug;

    $hook = get_plugin_page_hookname( $slug, 'societypress' );
    if ( ! has_action( $hook ) ) {
        $hook = get_plugin_page_hookname( $slug, '' );
    }
    if ( ! has_action( $hook ) ) {
        return null;
    }
    set_current_screen( $hook );
    $level = ob_get_level();
    ob_start();
    try {
        do_action( 'load-' . $hook );
        do_action( $hook );
        $html = ob_get_clean();
    } catch ( Throwable $e ) {
        while ( ob_get_level() > $level ) {
            ob_end_clean();
        }
        return 'SCREEN FAILED: ' . $e->getMessage();
    }
    $html = preg_replace( [ '#<(script|style|select)\b.*?</\1>#is', '#<!--.*?-->#s' ], ' ', $html );
    $html = preg_replace( '#</(td|th|span|a|strong|label|b|em)>#i', ' ', $html );
    $html = preg_replace( '#<(br|/p|/div|/tr|/li|/h\d|/table)[^>]*>#i', "\n", $html );
    $text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $rows = array_map( static fn( $l ) => trim( preg_replace( '/\s+/u', ' ', $l ) ), explode( "\n", $text ) );
    return implode( "\n", array_filter( $rows, 'strlen' ) );
}

/** Turn "$1,234.50", "19,866" or "73.7%" into a number. */
function spnc_number( string $s ): ?float {
    $s = preg_replace( '/[^\d.\-]/', '', $s );
    return is_numeric( $s ) ? (float) $s : null;
}

/** The number on the line before (or after) a label. */
function spnc_beside( ?string $text, string $label, string $side = 'before' ): ?float {
    $lines = explode( "\n", (string) $text );
    foreach ( $lines as $i => $line ) {
        if ( $line !== $label ) {
            continue;
        }
        $n = $lines[ 'before' === $side ? $i - 1 : $i + 1 ] ?? '';
        if ( preg_match( '/^-?\D?[\d,]+(\.\d+)?%?$/u', $n ) ) {
            return spnc_number( $n );
        }
    }
    return null;
}

/** The first number a pattern captures. */
function spnc_match( ?string $text, string $pattern ): ?float {
    return preg_match( $pattern, (string) $text, $m ) ? spnc_number( $m[1] ) : null;
}

/** Numbers sitting under a heading, up to the next heading, keyed by label. */
function spnc_between( ?string $text, string $from, string $to ): string {
    $text  = (string) $text;
    $start = strpos( $text, $from );
    if ( false === $start ) {
        return '';
    }
    $end = '' === $to ? false : strpos( $text, $to, $start + strlen( $from ) );
    return substr( $text, $start, false === $end ? null : $end - $start );
}

// ---- The checks -------------------------------------------------------------

$sql = static fn( string $q, ...$args ): float => (float) $wpdb->get_var( $args ? $wpdb->prepare( $q, ...$args ) : $q );

/**
 * Every check: what it's called, the number the screen shows, the right one.
 * Built by a function so a mismatch can be measured again from scratch: on a
 * busy site somebody may add a record between the two halves.
 */
$build = static function () use ( $wpdb, $p, $sql, $today, $year, $jan1, $dec31 ): array {
    $checks = [];
    $add    = static function ( string $name, ?float $shown, $right ) use ( &$checks ) {
        $checks[ $name ] = [ $shown, $right ];
    };
    // Money that never arrived.
    $unpaid  = "'pending','failed','expired','cancelled','refunded'";
    $lapsed  = "status IN ('expired','lapsed') AND deceased = 0";
    $ago30   = gmdate( 'Y-m-d', strtotime( $today . ' -30 days' ) );
    $in30    = gmdate( 'Y-m-d', strtotime( $today . ' +30 days' ) );

    $members  = $sql( "SELECT COUNT(*) FROM {$p}members" );
    $active   = $sql( "SELECT COUNT(*) FROM {$p}members WHERE status = 'active'" );
    $n_lapsed = $sql( "SELECT COUNT(*) FROM {$p}members WHERE {$lapsed}" );
    $new_year = $sql( "SELECT COUNT(*) FROM {$p}members WHERE join_date BETWEEN %s AND %s", $jan1, $dec31 );
    $donated  = $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}donations WHERE date >= %s AND status NOT IN ({$unpaid})", $jan1 )
              + $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE type = 'donation' AND date >= %s", $jan1 );
    $events   = $sql( "SELECT COUNT(*) FROM {$p}events WHERE YEAR(event_date) = %d", $year );
    $library  = $sql( "SELECT COUNT(*) FROM {$p}library_items" );
    $hours    = $sql( "SELECT COALESCE(SUM(hours),0) FROM {$p}volunteer_hours WHERE YEAR(activity_date) = %d", $year );

    // Dashboard. Read from the tiles themselves, because each person can hide
    // or move them on the screen.
    $tiles = sp_get_dashboard_tiles();
    $right = [
        'members_total'       => $members,
        'members_active'      => $active,
        'members_expired'     => $n_lapsed,
        'members_expiring'    => $sql( "SELECT COUNT(*) FROM {$p}members WHERE status = 'active' AND expiration_date >= %s AND expiration_date <= %s", $today, $in30 ),
        'members_new'         => $sql( "SELECT COUNT(*) FROM {$p}members WHERE join_date >= %s", $ago30 ),
        'dues_ytd'            => $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE type = 'dues' AND date >= %s", $jan1 ),
        'donations_ytd'       => $donated,
        'orders_awaiting'     => $sql( "SELECT COUNT(*) FROM {$p}orders WHERE status = 'paid'" ),
        'research_unpaid'     => $sql( "SELECT COUNT(*) FROM {$p}research_invoices WHERE status = 'pending'" ),
        'events_upcoming'     => $sql( "SELECT COUNT(*) FROM {$p}events WHERE status = 'scheduled' AND event_date >= %s", $today ),
        'event_registrations' => $sql( "SELECT COUNT(*) FROM {$p}event_registrations WHERE status = 'confirmed' AND registered_at >= %s", $ago30 ),
        'volunteer_openings'  => $sql( "SELECT COUNT(*) FROM {$p}volunteer_opportunities WHERE status = 'open'" ),
        'committees_no_chair' => $sql( "SELECT COUNT(*) FROM {$p}committees WHERE active = 1 AND COALESCE(chair_user_id,0) = 0" ),
        'ballots_open'        => $sql( "SELECT COUNT(*) FROM {$p}ballots WHERE status = 'open'" ),
        'library_items'       => $library,
        'record_collections'  => $sql( "SELECT COUNT(*) FROM {$p}record_collections" ),
        'records_indexed'     => $sql( "SELECT COUNT(*) FROM {$p}records" ),
        'subscribers'         => $sql( "SELECT COUNT(*) FROM {$p}subscribers WHERE status = 'confirmed'" ),
        'documents_count'     => $sql( "SELECT COUNT(*) FROM {$p}documents WHERE status = 'published'" ),
        'newsletters_count'   => $sql( "SELECT COUNT(*) FROM {$p}newsletters" ),
        'photos_count'        => $sql( "SELECT COUNT(*) FROM {$p}photo_album_items" ),
        'resources_count'     => $sql( "SELECT COUNT(*) FROM {$p}resources" ),
        'help_open'           => $sql( "SELECT COUNT(*) FROM {$p}help_requests WHERE status = 'open'" ),
        'lineage_pending'     => $sql( "SELECT COUNT(*) FROM {$p}lineage_applications WHERE status IN ('submitted','in_review')" ),
        'research_open'       => $sql( "SELECT COUNT(*) FROM {$p}research_cases WHERE status = 'open'" ),
    ];
    foreach ( $right as $id => $n ) {
        $value = $tiles[ $id ]['value'] ?? null;
        $add( 'Dashboard: ' . ( $tiles[ $id ]['label'] ?? $id ), is_callable( $value ) ? (float) $value() : null, $n );
    }

    // Clicking a Dashboard number should list that many people.
    foreach ( [ 'members_total', 'members_active', 'members_expired' ] as $id ) {
        if ( empty( $tiles[ $id ] ) ) {
            continue;
        }
        parse_str( (string) wp_parse_url( html_entity_decode( $tiles[ $id ]['url']() ), PHP_URL_QUERY ), $link );
        unset( $link['page'] );
        $list  = spnc_screen( 'sp-members', $link );
        $shown = spnc_match( $list, '/^([\d,]+) items?$/m' );
        if ( null === $shown && null !== $list && 0.0 === $right[ $id ] ) {
            $shown = 0.0;
        }
        $add( 'Members list behind ' . $tiles[ $id ]['label'], $shown, (float) $tiles[ $id ]['value']() );
    }

    // Overview.
    $t = spnc_screen( 'sp-reports' );
    $add( 'Overview: Active Members', spnc_beside( $t, 'Active Members' ), $active );
    $add( 'Overview: total members', spnc_match( $t, '/^([\d,]+) total$/m' ), $members );
    $add( 'Overview: Events This Year', spnc_beside( $t, 'Events This Year' ), $events );
    $add( 'Overview: Volunteer Hours', spnc_beside( $t, 'Volunteer Hours' ), round( $hours, 1 ) );
    $add( 'Overview: Library Items', spnc_beside( $t, 'Library Items' ), $library );
    $add( 'Overview: Donations This Year', spnc_beside( $t, 'Donations This Year' ), $donated );

    // Annual Report.
    $t = spnc_screen( 'sp-annual-report' );
    $add( 'Annual Report: Active Members', spnc_beside( $t, 'Active Members' ), $active );
    $add( 'Annual Report: New Members', spnc_beside( $t, 'New Members' ), $new_year );
    $add( 'Annual Report: Events', spnc_beside( $t, 'Events' ), $events );
    $add( 'Annual Report: Volunteer Hours', spnc_beside( $t, 'Volunteer Hours' ), round( $hours ) );

    // Membership Reports.
    $t = spnc_screen( 'sp-membership-reports' );
    $add( 'Membership Reports: Total Members', spnc_beside( $t, 'Total Members' ), $members );
    $add( 'Membership Reports: Active', spnc_beside( $t, 'Active' ), $active );
    $add( 'Membership Reports: Expired / Lapsed', spnc_beside( $t, 'Expired / Lapsed' ), $sql( "SELECT COUNT(*) FROM {$p}members WHERE status IN ('expired','lapsed','grace')" ) );
    $add( 'Membership Reports: Deceased', spnc_beside( $t, 'Deceased' ), $sql( "SELECT COUNT(*) FROM {$p}members WHERE deceased = 1" ) );
    $add( 'Membership Reports: Lifetime', spnc_beside( $t, 'Lifetime' ), $sql( "SELECT COUNT(*) FROM {$p}members WHERE lifetime = 1" ) );
    $add( 'Membership Reports: New This Month', spnc_beside( $t, 'New This Month' ), $sql( "SELECT COUNT(*) FROM {$p}members WHERE join_date >= %s", substr( $today, 0, 8 ) . '01' ) );
    $add( 'Membership Reports: New This Year', spnc_beside( $t, 'New This Year' ), $sql( "SELECT COUNT(*) FROM {$p}members WHERE join_date >= %s", $jan1 ) );
    $add( 'Membership Reports: Revenue', spnc_match( spnc_between( $t, 'Revenue — ', '' ), '/^\D?([\d,]+\.\d\d)$/m' ), $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE date BETWEEN %s AND %s", $jan1, $today ) );
    preg_match_all( '/^.+\n[\d,]+\n[\d,]+\n([\d,]+)\n[\d.]+%$/m', spnc_between( $t, 'Membership by Tier', 'Renewal Pipeline' ), $tiers );
    $add( 'Membership Reports: plans add up', $tiers[1] ? (float) array_sum( array_map( 'spnc_number', $tiers[1] ) ) : null, $members );

    // Retention can't be recounted exactly without copying the plugin's method,
    // so it gets limits. At least: members from before this year whose current
    // year-long term began this year. At most: everyone paid past today.
    $renewed = spnc_match( $t, '/^([\d,]+) renewed out of/m' );
    $floor   = $sql(
        "SELECT COUNT(*) FROM {$p}members m JOIN {$p}membership_tiers t ON t.id = m.tier_id
          WHERE m.status = 'active' AND m.lifetime = 0 AND m.deceased = 0 AND t.duration_months = 12
            AND m.join_date < DATE_SUB(%s, INTERVAL 1 YEAR) AND m.expiration_date > %s
            AND DATE_SUB(m.expiration_date, INTERVAL 1 YEAR) BETWEEN %s AND %s",
        $jan1, $today, $jan1, $today
    );
    $ceiling = $sql( "SELECT COUNT(*) FROM {$p}members WHERE lifetime = 0 AND deceased = 0 AND expiration_date > %s", $today );
    $add( 'Membership Reports: renewed this year', $renewed, [ $floor, $ceiling ] );

    // How We're Doing: the last 90 days, ending today.
    $t     = spnc_screen( 'sp-insights', [ 'window' => '90d' ] );
    $ago90 = gmdate( 'Y-m-d', strtotime( $today . ' -90 days' ) );
    $range = [ $ago90 . ' 00:00:00', $today . ' 23:59:59' ];
    $dated = static fn( string $d ) => wp_date( get_option( 'date_format' ), strtotime( $d . ' 12:00:00 UTC' ), new DateTimeZone( 'UTC' ) );
    $add( "How We're Doing: range runs through today", null === $t ? null : (float) ( false !== strpos( $t, $dated( $ago90 ) ) && false !== strpos( $t, $dated( $today ) ) ), 1.0 );
    $add( "How We're Doing: Events held", spnc_beside( $t, 'Events held' ), $sql( "SELECT COUNT(*) FROM {$p}events WHERE event_date BETWEEN %s AND %s", $ago90, $today ) );
    $add( "How We're Doing: Catalog items added", spnc_beside( $t, 'Catalog items added' ), $sql( "SELECT COUNT(*) FROM {$p}library_items WHERE created_at BETWEEN %s AND %s", ...$range ) );
    $add( "How We're Doing: Total raised", spnc_beside( $t, 'Total raised' ), $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}donations WHERE date BETWEEN %s AND %s AND status NOT IN ({$unpaid})", $ago90, $today )
        + $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE type = 'donation' AND date BETWEEN %s AND %s", $ago90, $today ) );

    // Money.
    $t = spnc_screen( 'sp-donations' );
    $add( 'Donations: This Year', spnc_beside( $t, 'This Year', 'after' ), $donated );
    $t = spnc_screen( 'sp-finances' );
    // Written out from each table, not through the plugin's combined list.
    $kept_orders = "status IN ('paid','shipped','completed') AND total > 0";
    $paid_regs   = "payment_status = 'paid' AND fee_amount > 0";
    $paid_apps   = "payment_status IN ('paid','check_received') AND payment_amount > 0";
    $cash_gifts  = "type <> 'in_kind' AND status NOT IN ({$unpaid})";
    $add( 'Payment History: Transactions', spnc_beside( $t, 'Transactions', 'after' ),
        $sql( "SELECT COUNT(*) FROM {$p}member_payments" ) + $sql( "SELECT COUNT(*) FROM {$p}donations WHERE {$cash_gifts}" )
        + $sql( "SELECT COUNT(*) FROM {$p}orders WHERE {$kept_orders}" ) + $sql( "SELECT COUNT(*) FROM {$p}event_registrations WHERE {$paid_regs}" )
        + $sql( "SELECT COUNT(*) FROM {$p}lineage_applications WHERE {$paid_apps}" ) );
    $add( 'Payment History: Total Income', spnc_beside( $t, 'Total Income', 'after' ),
        $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments" ) + $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}donations WHERE {$cash_gifts}" )
        + $sql( "SELECT COALESCE(SUM(total),0) FROM {$p}orders WHERE {$kept_orders}" ) + $sql( "SELECT COALESCE(SUM(fee_amount),0) FROM {$p}event_registrations WHERE {$paid_regs}" )
        + $sql( "SELECT COALESCE(SUM(payment_amount),0) FROM {$p}lineage_applications WHERE {$paid_apps}" ) );
    // A society can rename its categories, so look for the name it uses.
    $names = (array) ( get_option( 'societypress_settings', [] )['income_categories'] ?? [] );
    $add( 'Payment History: Dues', spnc_beside( $t, $names['dues'] ?? 'Dues', 'after' ), $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE type = 'dues'" ) );
    $add( 'Payment History: Store Products', spnc_beside( $t, $names['store'] ?? 'Store Products', 'after' ), $sql( "SELECT COALESCE(SUM(total),0) FROM {$p}orders WHERE {$kept_orders}" )
        + $sql( "SELECT COALESCE(SUM(amount),0) FROM {$p}member_payments WHERE type = 'store'" ) );
    $t = spnc_screen( 'sp-orders' );
    $add( 'Store Orders: All', spnc_match( $t, '/\bAll \(([\d,]+)\)/' ), $sql( "SELECT COUNT(*) FROM {$p}orders" ) );

    // Library, files, email.
    $t = spnc_screen( 'sp-library-catalog' );
    // The box's own move and close buttons sit between its title and its number.
    $add( 'Library Catalog: Total Items', spnc_match( $t, '/^Total Items\n(?:.*\n){0,8}?([\d,]+)$/m' ), $library );
    $add( 'Library Catalog: items found', spnc_match( $t, '/^([\d,]+) items? found/m' ), $library );
    $t = spnc_screen( 'sp-documents' );
    $add( 'Documents', spnc_match( $t, '/([\d,]+) document\(s\)/' ), $sql( "SELECT COUNT(*) FROM {$p}documents" ) );
    $t = spnc_screen( 'sp-events', [ 'view' => 'list' ] );
    $add( 'Events list', spnc_match( $t, '/^([\d,]+) items?$/m' ), $sql( "SELECT COUNT(*) FROM {$p}events WHERE event_date >= %s", $today ) );

    // Committees: the list, the Leadership screen and the records must agree,
    // and nobody may be filed under a committee that doesn't exist.
    $t     = spnc_screen( 'sp-governance' );
    $names = $wpdb->get_results( "SELECT committee AS name, COUNT(DISTINCT NULLIF(user_id,0)) AS n FROM {$p}volunteer_roles WHERE role_type = 'committee' AND status = 'active' AND committee <> '' GROUP BY committee" );
    foreach ( $names as $c ) {
        $add( 'Leadership: ' . $c->name, spnc_match( $t, '/^' . preg_quote( $c->name, '/' ) . '\n([\d,]+) members?$/m' ), (float) $c->n );
    }
    $add( 'Committee members filed under an unknown committee', $sql( "SELECT COUNT(*) FROM {$p}volunteer_roles r LEFT JOIN {$p}committees c ON c.name = r.committee WHERE r.role_type = 'committee' AND r.status = 'active' AND r.committee <> '' AND c.id IS NULL" ), 0.0 );

    return $checks;
};

// ---- Run and report ---------------------------------------------------------

$agrees = static function ( float $shown, $right ): bool {
    return is_array( $right )
        ? $shown >= $right[0] && $shown <= $right[1]
        : abs( $shown - $right ) < 0.005;
};
$bad = static fn( array $checks ): array => array_filter( $checks, static fn( $c ) => null !== $c[0] && ! $agrees( $c[0], $c[1] ) );

$checks = $build();
$wrong  = $bad( $checks );
if ( $wrong ) {
    wp_cache_flush_runtime();
    $checks = $build();
    $wrong  = array_intersect_key( $bad( $checks ), $wrong );
}
$unread = array_keys( array_filter( $checks, static fn( $c ) => null === $c[0] ) );

foreach ( $wrong as $name => [ $shown, $right ] ) {
    $want = is_array( $right ) ? "between {$right[0]} and {$right[1]}" : (string) $right;
    echo "  WRONG  {$name}: shows {$shown}, should be {$want}\n";
}
printf( "  %d numbers right, %d wrong, %d not shown on this site\n", count( $checks ) - count( $wrong ) - count( $unread ), count( $wrong ), count( $unread ) );
if ( $unread ) {
    echo '  Not shown: ' . implode( ', ', $unread ) . "\n";
}
if ( $wpdb->last_error ) {
    echo "  Database error: {$wpdb->last_error}\n";
}
exit( $wrong ? 1 : 0 );
