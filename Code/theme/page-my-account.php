<?php
/**
 * Template Name: My Account
 *
 * WHY: This is the frontend profile page that replaces wp-admin/profile.php
 * for regular members. It lets users manage every aspect of their own
 * account without ever seeing the WordPress backend.
 *
 * Sections:
 *   1. Profile Photo — upload / change / remove
 *   2. Personal Information — name fields (prefix, first, preferred, middle,
 *      last, maiden, suffix) and date of birth
 *   3. Contact Information — email, phone, cell, website
 *   4. Address — street, city, state, zip, country
 *   5. Seasonal Address — toggle + seasonal address fields + date range
 *   6. Communication Preferences — print newsletter, email categories, blast opt-out
 *   7. Directory Privacy — which fields appear in the membership directory
 *   8. Interests & Skills — free-text fields for member expertise and hobbies
 *  8a. Research Surnames — surnames with county/state/country/year range + notes
 *  8b. Research Areas — geographic areas with type/year range/notes
 *  8c. Family Connections — read-only display of member relationships
 *   9. My Events — upcoming with cancel, past 6 months
 *  10. Change Password — current + new + confirm
 *
 * Fields the member CANNOT change (admin-only):
 *   - member_number, status, tier_id, household_id
 *   - join_date, expiration_date
 *   - created_at, updated_at
 *
 * All form processing happens in societypress.php via sp_handle_account_forms()
 * hooked to template_redirect. By the time this template renders, any
 * submitted changes have already been saved.
 *
 * @package SocietyPress
 */

// Redirect logged-out visitors to login, then back here after they log in
if ( ! is_user_logged_in() ) {
    wp_redirect( wp_login_url( get_permalink() ) );
    exit;
}

get_header();

$user = wp_get_current_user();

// -------------------------------------------------------------------------
// Load the member record from sp_members (if one exists for this user).
// Not every WP user is necessarily a member — the admin account, for example,
// might not have a row in sp_members. We handle that gracefully below.
// -------------------------------------------------------------------------
global $wpdb;
$member = $wpdb->get_row(
    $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}sp_members WHERE user_id = %d", $user->ID ),
    ARRAY_A
);
// Decrypt sensitive contact/address fields that are encrypted at rest.
// WHY: We need plaintext values for the form fields so the member can see
// and edit their own phone numbers and addresses.
if ( function_exists( 'sp_member_decrypt_row' ) ) {
    $member = sp_member_decrypt_row( $member );
}

// Profile photo: check sp_members.photo_url first, then WP user meta, then Gravatar
$custom_photo = '';
if ( $member && ! empty( $member['photo_url'] ) ) {
    $custom_photo = $member['photo_url'];
} else {
    $custom_photo = get_user_meta( $user->ID, 'sp_profile_photo_url', true );
}
$photo_url = $custom_photo ? $custom_photo : get_avatar_url( $user->ID, [ 'size' => 150 ] );

// Flash messages set by sp_handle_account_forms() in societypress.php
$success = isset( $_GET['sp-updated'] ) ? sanitize_text_field( $_GET['sp-updated'] ) : '';
$error   = isset( $_GET['sp-error'] )   ? sanitize_text_field( $_GET['sp-error'] )   : '';
$pending = isset( $_GET['sp-pending'] ) ? true : false;

// Helper: safely get a member field or empty string
// WHY: Avoids repeated isset() checks throughout the template
function sp_m( $member, $field ) {
    return ( $member && isset( $member[ $field ] ) ) ? $member[ $field ] : '';
}

// Whether a My Account section is locked by society policy (Settings → Privacy).
// Locked sections show a read-only notice instead of their edit form; the save
// handlers enforce the same lock server-side. function_exists guards the case
// where the theme is somehow active without the plugin.
$sp_section_locked = function ( $section ) {
    return function_exists( 'sp_member_section_locked' ) && sp_member_section_locked( $section );
};
?>

<!--
    WHY: Scoped styles for sections that were previously using inline styles
    (surnames, events). Keeps presentation in CSS where it belongs while staying
    self-contained in this template — consistent with how the rest of the page
    uses class-based styling defined in the theme's style.css.
-->
<style>
/* ---- Genealogy Profiles ---- */
/* WHY: The form shows up to 26+ genealogy sites grouped by category. Each row
   has an icon, site name, URL input, and visibility toggle. Sites without a
   URL entered are visually muted so Harold can scan past them quickly. */
.sp-gen-category-group {
    margin-bottom: 20px;
}
.sp-gen-category-label {
    font-size: calc(var(--sp-font-size-base, 18px) * 0.78);
    font-weight: 600;
    color: var(--sp-text-muted, #666);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0 0 8px 0;
    padding-bottom: 4px;
    border-bottom: 1px solid var(--sp-border, #e0e0e0);
}
.sp-gen-profile-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 0;
    opacity: 0.6;
    transition: opacity 0.15s;
}
.sp-gen-profile-row:hover,
.sp-gen-profile-row:focus-within,
.sp-gen-profile-row.sp-gen-has-value {
    opacity: 1;
}
.sp-gen-profile-label {
    display: flex;
    align-items: center;
    gap: 6px;
    flex: 0 0 200px;
    font-size: calc(var(--sp-font-size-base, 18px) * 0.78);
    white-space: nowrap;
}
.sp-gen-icon {
    width: 16px;
    height: 16px;
    border-radius: 2px;
}
.sp-gen-icon-fallback {
    font-size: 16px;
    width: 16px;
    height: 16px;
    color: var(--sp-text-muted, #999);
}
.sp-gen-profile-fields {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}
.sp-gen-url-input {
    flex: 1;
    min-width: 0;
}
.sp-gen-public-toggle {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
    color: var(--sp-text-muted, #666);
    white-space: nowrap;
    cursor: pointer;
}
/* Responsive: stack label and fields on narrow screens */
@media screen and (max-width: 600px) {
    .sp-gen-profile-row {
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        padding: 8px 0;
    }
    .sp-gen-profile-label {
        flex: none;
    }
    .sp-gen-profile-fields {
        flex-direction: row;
    }
}

/* ---- Research Surnames ---- */
.sp-surname-row {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 6px;
    padding: 8px 12px;
    background: var(--sp-surface, #f9f9f9);
    border: 1px solid var(--sp-border, #e0e0e0);
    border-radius: 4px;
    flex-wrap: wrap;
}
.sp-surname-row strong {
    flex: 0 0 auto;
    min-width: 120px;
}
.sp-surname-row .sp-surname-detail {
    flex: 1;
    color: var(--sp-text-muted, #666);
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
}
.sp-surname-row .sp-surname-remove {
    background: none;
    border: none;
    color: var(--sp-danger, #b32d2e);
    cursor: pointer;
    font-size: 16px;
    padding: 2px 6px;
    line-height: 1;
}
.sp-surname-row .sp-surname-remove:hover {
    opacity: 0.7;
}
.sp-surname-list {
    margin-bottom: 16px;
}
.sp-surname-empty {
    color: var(--sp-text-muted, #999);
    font-style: italic;
}
.sp-surname-add-form {
    display: flex;
    gap: 8px;
    align-items: flex-end;
    flex-wrap: wrap;
}
.sp-surname-add-form .sp-form-field {
    flex: 1;
    min-width: 120px;
}
.sp-surname-add-form .sp-form-field--surname {
    flex: 1.5;
}
.sp-surname-add-form .sp-form-field--year {
    flex: 0 0 80px;
    min-width: 80px;
}

/* ---- My Events ---- */
.sp-events-subheading {
    font-size: 16px;
    margin-bottom: 12px;
}
.sp-events-subheading--past {
    margin-top: 20px;
}
.sp-event-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    margin-bottom: 8px;
    background: var(--sp-surface, #f9f9f9);
    border: 1px solid var(--sp-border, #e0e0e0);
    border-radius: 4px;
    flex-wrap: wrap;
    gap: 8px;
}
.sp-event-card__details {
    color: var(--sp-text-muted, #666);
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
}
.sp-event-badge--waitlisted {
    display: inline-block;
    margin-left: 8px;
    padding: 1px 8px;
    background: #fef8ee;
    color: #996800;
    border: 1px solid #dba617;
    border-radius: 3px;
    font-size: 12px;
}
.sp-event-card__actions {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-shrink: 0;
}
.sp-event-ics-btn {
    background: var(--sp-color-primary, #2271b1);
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
    padding: 6px 14px;
    text-decoration: none;
}
.sp-event-ics-btn:hover { opacity: 0.85; }
.sp-event-cancel-btn {
    background: var(--sp-danger, #b32d2e);
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
    padding: 6px 14px;
}
.sp-events-empty {
    color: var(--sp-text-muted, #999);
    font-style: italic;
}
.sp-events-table {
    width: 100%;
    border-collapse: collapse;
    font-size: calc(var(--sp-font-size-base, 18px) * 0.72);
}
.sp-events-table thead tr {
    border-bottom: 2px solid var(--sp-border, #e0e0e0);
    text-align: left;
}
.sp-events-table th,
.sp-events-table td {
    padding: 6px 8px;
}
.sp-events-table tbody tr {
    border-bottom: 1px solid var(--sp-border, #e0e0e0);
}
.sp-status--cancelled { color: var(--sp-danger, #b32d2e); }
.sp-status--attended  { color: #00a32a; }
.sp-status--noshow    { color: #996800; }
.sp-status--registered { color: var(--sp-text-muted, #666); }

/* ---- Section description (reusable) ---- */
.sp-section-hint {
    color: var(--sp-text-muted, #666);
    margin-bottom: 16px;
}

/* ---- AJAX save feedback messages ---- */
/* WHY inline messages instead of a page-top banner: The member might be
   saving address info halfway down the page. A banner at the top wouldn't
   be visible. Inline messages appear right next to the save button. */
.sp-ajax-msg {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 4px;
    font-size: calc(var(--sp-font-size-base, 18px) * 0.78);
    margin-right: 12px;
    animation: sp-fade-in 0.2s ease-out;
}
.sp-ajax-msg--success {
    background: #edfaef;
    color: #00703c;
    border: 1px solid #b8e6c0;
}
.sp-ajax-msg--error {
    background: #fef0f0;
    color: #b32d2e;
    border: 1px solid #f0c0c0;
}
@keyframes sp-fade-in {
    from { opacity: 0; transform: translateY(-4px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<main id="main-content" class="site-content">
    <div class="content-area-full">

        <article class="sp-my-account">
            <header class="entry-header">
                <h1 class="entry-title"><?php esc_html_e( 'My Account', 'societypress' ); ?></h1>
            </header>

            <?php
            // ----------------------------------------------------------------
            // RENEWAL BANNER
            // WHY: This is the page where a member manages their membership, so
            // an expiring/expired member earns a louder, escalating banner here
            // than the nav "Renew Now" CTA — amber while expiring, red once
            // expired. Status comes from sp_user_renewal_status(), which uses
            // the society's own reminder-window thresholds, so the banner and
            // the email reminders agree on what "expiring" means.
            // ----------------------------------------------------------------
            $sp_renewal = function_exists( 'sp_user_renewal_status' ) ? sp_user_renewal_status() : 'none';
            if ( in_array( $sp_renewal, [ 'expiring', 'expired' ], true ) ) :
                $sp_exp_raw = sp_m( $member, 'expiration_date' );
                $sp_exp_fmt = ( $sp_exp_raw && '0000-00-00' !== $sp_exp_raw )
                    ? date_i18n( get_option( 'date_format' ), strtotime( $sp_exp_raw ) )
                    : '';
                // Renewal runs through the join form (it links existing
                // accounts). Look for the page that actually holds the form:
                // a society may keep /join/ as an information page and put the
                // form on a page of its own.
                $sp_join_id   = function_exists( 'sp_find_feature_page_id' ) ? sp_find_feature_page_id( 'join' ) : 0;
                $sp_join_page = $sp_join_id ? get_post( $sp_join_id ) : get_page_by_path( 'join' );
                $sp_renew_url = $sp_join_page ? get_permalink( $sp_join_page ) : home_url( '/join/' );
            ?>
                <?php /* role="status", not "alert": this banner is present on every
                         page load for the whole renewal window, so an assertive alert
                         would interrupt a screen-reader user each visit. The save
                         success/error notices below correctly use role="alert" because
                         they only appear as a result of an action. */ ?>
                <div class="sp-renewal-banner sp-renewal-banner--<?php echo esc_attr( $sp_renewal ); ?>" role="status">
                    <div class="sp-renewal-banner__text">
                        <strong class="sp-renewal-banner__title">
                            <?php
                            if ( 'expired' === $sp_renewal ) {
                                esc_html_e( 'Your membership has expired.', 'societypress' );
                            } else {
                                esc_html_e( 'Your membership is expiring soon.', 'societypress' );
                            }
                            ?>
                        </strong>
                        <span class="sp-renewal-banner__detail">
                            <?php
                            if ( 'expired' === $sp_renewal && $sp_exp_fmt ) {
                                /* translators: %s: expiration date */
                                printf( esc_html__( 'It ended on %s. Renew now to keep your benefits and your place in the directory.', 'societypress' ), esc_html( $sp_exp_fmt ) );
                            } elseif ( 'expired' === $sp_renewal ) {
                                esc_html_e( 'Renew now to keep your benefits and your place in the directory.', 'societypress' );
                            } elseif ( $sp_exp_fmt ) {
                                /* translators: %s: expiration date */
                                printf( esc_html__( 'It expires on %s. Renew now to avoid a lapse in your benefits.', 'societypress' ), esc_html( $sp_exp_fmt ) );
                            } else {
                                esc_html_e( 'Renew now to avoid a lapse in your benefits.', 'societypress' );
                            }
                            ?>
                        </span>
                    </div>
                    <a class="sp-button sp-renewal-banner__btn" href="<?php echo esc_url( $sp_renew_url ); ?>"><?php esc_html_e( 'Renew Now', 'societypress' ); ?></a>
                </div>
            <?php endif; ?>

            <?php
            // ----------------------------------------------------------------
            // SUCCESS / ERROR MESSAGES
            // WHY: We use URL parameters (sp-updated, sp-error) instead of
            // session variables because WordPress doesn't start sessions by
            // default. The Post-Redirect-Get pattern prevents form
            // resubmission on browser refresh.
            // ----------------------------------------------------------------
            ?>
            <?php if ( $success ) : ?>
                <div class="sp-notice sp-notice--success" role="alert">
                    <?php
                    switch ( $success ) {
                        case 'profile':
                            esc_html_e( 'Your information has been updated.', 'societypress' );
                            break;
                        case 'photo':
                            esc_html_e( 'Your profile photo has been updated.', 'societypress' );
                            break;
                        case 'photo-removed':
                            esc_html_e( 'Your profile photo has been removed.', 'societypress' );
                            break;
                        case 'password':
                            esc_html_e( 'Your password has been changed.', 'societypress' );
                            break;
                        case 'preferences':
                            esc_html_e( 'Your preferences have been saved.', 'societypress' );
                            break;
                        case 'privacy':
                            esc_html_e( 'Your directory privacy settings have been saved.', 'societypress' );
                            break;
                        case 'interests':
                            esc_html_e( 'Your interests and skills have been saved.', 'societypress' );
                            break;
                        case 'surnames':
                            esc_html_e( 'Your research surnames have been updated.', 'societypress' );
                            break;
                        case 'event-cancelled':
                            esc_html_e( 'Your event registration has been cancelled.', 'societypress' );
                            break;
                        default:
                            esc_html_e( 'Changes saved.', 'societypress' );
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if ( $pending ) : ?>
                <div class="sp-notice sp-notice--info sp-notice--pending" role="status">
                    <?php esc_html_e( 'Your changes have been submitted for review. An administrator will approve them shortly.', 'societypress' ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $error ) : ?>
                <div class="sp-notice sp-notice--error" role="alert">
                    <?php
                    switch ( $error ) {
                        case 'password-mismatch':
                            esc_html_e( 'The new passwords do not match. Please try again.', 'societypress' );
                            break;
                        case 'password-wrong':
                            esc_html_e( 'Your current password is incorrect.', 'societypress' );
                            break;
                        case 'password-short':
                            esc_html_e( 'Your new password must be at least 8 characters.', 'societypress' );
                            break;
                        case 'password-breached':
                            // The wording is the society's own, set under Settings → Security.
                            echo esc_html( function_exists( 'sp_breached_password_message' ) ? sp_breached_password_message() : __( 'That password has shown up in a known data breach. Please choose a different one.', 'societypress' ) );
                            break;
                        case 'email-invalid':
                            esc_html_e( 'Please enter a valid email address.', 'societypress' );
                            break;
                        case 'email-taken':
                            esc_html_e( 'Another member already uses that email address. If you share it, please ask us to add it to your record.', 'societypress' );
                            break;
                        case 'photo-type':
                            esc_html_e( 'Please upload a JPG, PNG, or GIF image.', 'societypress' );
                            break;
                        case 'photo-size':
                            esc_html_e( 'The image is too large. Maximum file size is 2 MB.', 'societypress' );
                            break;
                        case 'photo-upload':
                            esc_html_e( 'There was a problem uploading your photo. Please try again.', 'societypress' );
                            break;
                        case 'no-member':
                            esc_html_e( 'Your membership record was not found. Please contact an administrator.', 'societypress' );
                            break;
                        case 'nonce':
                            esc_html_e( 'Your session has expired. Please try again.', 'societypress' );
                            break;
                        default:
                            esc_html_e( 'Something went wrong. Please try again.', 'societypress' );
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if ( $success || $error || $pending ) : ?>
                <script>
                // After a save, bring the status banner into view and move focus
                // to it. The page is long and the banner sits at the top, so
                // without this a member who just saved a lower section sees no
                // confirmation. role="alert"/"status" already announces to AT.
                (function () {
                    var n = document.querySelector('.sp-notice');
                    if (!n) return;
                    n.setAttribute('tabindex', '-1');
                    n.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    n.focus({ preventScroll: true });
                })();
                </script>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 1: PROFILE PHOTO
            // ================================================================

            // Nudge new members who haven't uploaded a photo yet.
            // WHY: Members who add a photo are more recognizable in the directory
            //      and at meetings. A gentle prompt on their first visit helps.
            if ( ! $custom_photo && $member ) :
            ?>
            <div class="sp-notice sp-notice--info">
                <p><?php esc_html_e( 'Your profile is missing a photo. Adding one helps other members recognize you!', 'societypress' ); ?></p>
                <a href="#photo" class="sp-button sp-button--secondary sp-button--small"><?php esc_html_e( 'Add a Photo', 'societypress' ); ?></a>
            </div>
            <?php endif; ?>

            <section class="sp-account-section" id="photo">
                <h2><?php esc_html_e( 'Profile Photo', 'societypress' ); ?></h2>

                <div class="sp-photo-section">
                    <div class="sp-photo-current">
                        <img src="<?php echo esc_url( $photo_url ); ?>"
                             alt="<?php echo esc_attr( $user->display_name ); ?>"
                             class="sp-photo-preview" />
                    </div>

                    <div class="sp-photo-actions">
                        <form method="post" enctype="multipart/form-data" class="sp-photo-form">
                            <?php wp_nonce_field( 'sp_update_photo', 'sp_photo_nonce' ); ?>

                            <label for="sp-photo-upload" class="sp-button sp-button--secondary">
                                <?php echo $custom_photo ? esc_html__( 'Choose Photo', 'societypress' ) : esc_html__( 'Choose Photo', 'societypress' ); ?>
                            </label>
                            <input type="file"
                                   id="sp-photo-upload"
                                   name="sp_profile_photo"
                                   accept="image/jpeg,image/png,image/gif"
                                   class="sp-file-input" />
                            <span id="sp-photo-selected" class="sp-photo-selected" aria-live="polite"></span>
                            <button type="submit" id="sp-photo-upload-submit" class="sp-button sp-button--primary" hidden><?php esc_html_e( 'Upload', 'societypress' ); ?></button>

                            <input type="hidden" name="sp_action" value="update_photo" />
                        </form>
                        <script>
                            // WHY explicit Upload button: the previous build auto-submitted
                            // the moment a file was chosen. A non-technical user (Harold)
                            // who clicked the wrong file in the picker had no chance to
                            // cancel. Now selecting a file reveals an explicit submit
                            // button and shows the filename so he can confirm before
                            // committing.
                            (function () {
                                var input  = document.getElementById('sp-photo-upload');
                                var status = document.getElementById('sp-photo-selected');
                                var btn    = document.getElementById('sp-photo-upload-submit');
                                if (!input || !status || !btn) return;
                                input.addEventListener('change', function () {
                                    if (input.files && input.files.length) {
                                        status.textContent = input.files[0].name;
                                        btn.hidden = false;
                                    } else {
                                        status.textContent = '';
                                        btn.hidden = true;
                                    }
                                });
                            })();
                        </script>

                        <?php if ( $custom_photo ) : ?>
                            <form method="post" class="sp-photo-remove-form">
                                <?php wp_nonce_field( 'sp_remove_photo', 'sp_remove_photo_nonce' ); ?>
                                <input type="hidden" name="sp_action" value="remove_photo" />
                                <button type="submit" class="sp-button sp-button--text"><?php esc_html_e( 'Remove Photo', 'societypress' ); ?></button>
                            </form>
                        <?php endif; ?>

                        <p class="sp-photo-hint"><?php esc_html_e( 'JPG, PNG, or GIF. Max 2 MB.', 'societypress' ); ?></p>
                    </div>
                </div>
            </section>

            <?php
            // ================================================================
            // SECTION 2: PERSONAL INFORMATION
            // WHY: These are the name fields and DOB. Members may need to
            // update these for marriage, divorce, legal name changes, or
            // just to fix a typo from import.
            // ================================================================
            ?>
            <section class="sp-account-section" id="info">
                <h2><?php esc_html_e( 'Personal Information', 'societypress' ); ?></h2>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_profile', 'sp_profile_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_profile" />

                    <!-- Prefix and Suffix on one row -->
                    <div class="sp-form-row sp-form-row--thirds">
                        <div class="sp-form-field">
                            <label for="sp-prefix"><?php esc_html_e( 'Prefix', 'societypress' ); ?></label>
                            <select id="sp-prefix" name="prefix">
                                <option value="">&mdash;</option>
                                <?php
                                // Use the society's admin-managed picklist; fall back
                                // to the standard list if the plugin helper is absent.
                                $prefixes = function_exists( 'sp_get_name_prefixes' )
                                    ? sp_get_name_prefixes()
                                    : [ 'Mr.', 'Mrs.', 'Ms.', 'Miss', 'Dr.', 'Rev.', 'Hon.' ];
                                $cur_prefix = sp_m( $member, 'prefix' );
                                if ( $cur_prefix !== '' && ! in_array( $cur_prefix, $prefixes, true ) ) {
                                    array_unshift( $prefixes, $cur_prefix );
                                }
                                foreach ( $prefixes as $p ) {
                                    $selected = ( $cur_prefix === $p ) ? ' selected' : '';
                                    echo '<option value="' . esc_attr( $p ) . '"' . $selected . '>' . esc_html( $p ) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-suffix"><?php esc_html_e( 'Suffix', 'societypress' ); ?></label>
                            <select id="sp-suffix" name="suffix">
                                <option value="">&mdash;</option>
                                <?php
                                $suffixes = function_exists( 'sp_get_name_suffixes' )
                                    ? sp_get_name_suffixes()
                                    : [ 'Jr.', 'Sr.', 'II', 'III', 'IV', 'Esq.', 'Ph.D.', 'M.D.' ];
                                $cur_suffix = sp_m( $member, 'suffix' );
                                if ( $cur_suffix !== '' && ! in_array( $cur_suffix, $suffixes, true ) ) {
                                    array_unshift( $suffixes, $cur_suffix );
                                }
                                foreach ( $suffixes as $s ) {
                                    $selected = ( $cur_suffix === $s ) ? ' selected' : '';
                                    echo '<option value="' . esc_attr( $s ) . '"' . $selected . '>' . esc_html( $s ) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- First / Middle / Last -->
                    <div class="sp-form-row sp-form-row--thirds">
                        <div class="sp-form-field">
                            <label for="sp-first-name"><?php esc_html_e( 'First Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-first-name" name="first_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'first_name' ) ?: $user->first_name ); ?>"
                                   required />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-middle-name"><?php esc_html_e( 'Middle Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-middle-name" name="middle_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'middle_name' ) ); ?>" />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-last-name"><?php esc_html_e( 'Last Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-last-name" name="last_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'last_name' ) ?: $user->last_name ); ?>"
                                   required />
                        </div>
                    </div>

                    <!-- Preferred Name / Maiden Name -->
                    <div class="sp-form-row sp-form-row--half">
                        <div class="sp-form-field">
                            <label for="sp-preferred-name"><?php esc_html_e( 'Preferred Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-preferred-name" name="preferred_name"
                                   aria-describedby="sp-preferred-name-hint"
                                   value="<?php echo esc_attr( sp_m( $member, 'preferred_name' ) ); ?>" />
                            <p class="sp-field-hint" id="sp-preferred-name-hint"><?php esc_html_e( 'What you\'d like to be called (e.g., "Bob" instead of "Robert").', 'societypress' ); ?></p>
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-maiden-name"><?php esc_html_e( 'Maiden Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-maiden-name" name="maiden_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'maiden_name' ) ); ?>" />
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="sp-form-row sp-form-row--half">
                        <div class="sp-form-field">
                            <label for="sp-dob"><?php esc_html_e( 'Date of Birth', 'societypress' ); ?></label>
                            <input type="date" id="sp-dob" name="date_of_birth"
                                   value="<?php echo esc_attr( sp_m( $member, 'date_of_birth' ) ); ?>" />
                        </div>
                        <!-- For members who'd rather not give their age. -->
                        <fieldset class="sp-form-field sp-form-fieldset">
                            <legend><?php esc_html_e( 'Or just your birthday (no year)', 'societypress' ); ?></legend>
                            <?php sp_render_birthday_no_year_fields( $member, 'sp-account-birth' ); ?>
                        </fieldset>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Personal Information', 'societypress' ); ?></button>
                </form>
            </section>

            <?php
            // ================================================================
            // SECTION 3: CONTACT INFORMATION
            // WHY: Separated from personal info because contact details
            // change more frequently (new email, new phone) while names
            // are mostly stable.
            // ================================================================
            ?>
            <section class="sp-account-section" id="contact">
                <h2><?php esc_html_e( 'Contact Information', 'societypress' ); ?></h2>

                <?php if ( $sp_section_locked( 'contact' ) ) : ?>
                    <p class="sp-notice sp-notice--info"><?php esc_html_e( 'Your contact information is managed by your society. Please contact an administrator to update it.', 'societypress' ); ?></p>
                    <dl class="sp-account-readonly">
                        <dt><?php esc_html_e( 'Email Address', 'societypress' ); ?></dt>
                        <dd><?php echo esc_html( function_exists( 'sp_real_email' ) ? sp_real_email( $user->user_email ) : $user->user_email ); ?></dd>
                        <?php if ( sp_m( $member, 'phone' ) ) : ?>
                            <dt><?php esc_html_e( 'Home Phone', 'societypress' ); ?></dt>
                            <dd><?php echo esc_html( sp_format_phone( (string) sp_m( $member, 'phone' ) ) ); ?></dd>
                        <?php endif; ?>
                        <?php if ( sp_m( $member, 'cell' ) ) : ?>
                            <dt><?php esc_html_e( 'Cell Phone', 'societypress' ); ?></dt>
                            <dd><?php echo esc_html( sp_format_phone( (string) sp_m( $member, 'cell' ) ) ); ?></dd>
                        <?php endif; ?>
                        <?php if ( sp_m( $member, 'work_phone' ) ) : ?>
                            <dt><?php esc_html_e( 'Work Phone', 'societypress' ); ?></dt>
                            <dd><?php echo esc_html( sp_format_phone( (string) sp_m( $member, 'work_phone' ) ) ); ?></dd>
                        <?php endif; ?>
                        <?php if ( sp_m( $member, 'website' ) ) : ?>
                            <dt><?php esc_html_e( 'Website', 'societypress' ); ?></dt>
                            <dd><?php echo esc_html( sp_m( $member, 'website' ) ); ?></dd>
                        <?php endif; ?>
                    </dl>
                <?php else : ?>
                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_contact', 'sp_contact_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_contact" />

                    <div class="sp-form-field">
                        <label for="sp-email"><?php esc_html_e( 'Email Address', 'societypress' ); ?></label>
                        <input type="email" id="sp-email" name="user_email"
                               value="<?php echo esc_attr( function_exists( 'sp_real_email' ) ? sp_real_email( $user->user_email ) : $user->user_email ); ?>"
                               aria-describedby="sp-email-hint"
                               required />
                        <p class="sp-field-hint" id="sp-email-hint"><?php esc_html_e( 'This is used for logging in and receiving communications.', 'societypress' ); ?></p>
                    </div>

                    <div class="sp-form-row sp-form-row--thirds">
                        <div class="sp-form-field">
                            <label for="sp-phone"><?php esc_html_e( 'Home Phone', 'societypress' ); ?></label>
                            <input type="tel" id="sp-phone" name="phone"
                                   value="<?php echo esc_attr( sp_m( $member, 'phone' ) ); ?>"
                                   placeholder="<?php esc_attr_e( '(210) 555-1234', 'societypress' ); ?>"
                                   class="sp-phone-input" />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-cell"><?php esc_html_e( 'Cell Phone', 'societypress' ); ?></label>
                            <input type="tel" id="sp-cell" name="cell"
                                   value="<?php echo esc_attr( sp_m( $member, 'cell' ) ); ?>"
                                   placeholder="<?php esc_attr_e( '(210) 555-1234', 'societypress' ); ?>"
                                   class="sp-phone-input" />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-work-phone"><?php esc_html_e( 'Work Phone', 'societypress' ); ?></label>
                            <input type="tel" id="sp-work-phone" name="work_phone"
                                   value="<?php echo esc_attr( sp_m( $member, 'work_phone' ) ); ?>"
                                   placeholder="<?php esc_attr_e( '(210) 555-1234', 'societypress' ); ?>"
                                   class="sp-phone-input" />
                        </div>
                    </div>

                    <?php
                    // Preferred phone — tells the system which number to use
                    // when Harold needs to call a member or send SMS notifications.
                    // WHY: Many older members have both a landline and cell.
                    //      Rather than guess, we ask which one they prefer.
                    $pref_phone = sp_m( $member, 'preferred_phone' ) ?: 'cell';
                    ?>
                    <fieldset class="sp-form-field sp-form-fieldset">
                        <legend><?php esc_html_e( 'Preferred Phone', 'societypress' ); ?></legend>
                        <div class="sp-radio-row">
                            <label class="sp-radio-row__option">
                                <input type="radio" name="preferred_phone" value="phone"
                                       <?php checked( $pref_phone, 'phone' ); ?>>
                                <?php esc_html_e( 'Home', 'societypress' ); ?>
                            </label>
                            <label class="sp-radio-row__option">
                                <input type="radio" name="preferred_phone" value="cell"
                                       <?php checked( $pref_phone, 'cell' ); ?>>
                                <?php esc_html_e( 'Cell', 'societypress' ); ?>
                            </label>
                            <label class="sp-radio-row__option">
                                <input type="radio" name="preferred_phone" value="work_phone"
                                       <?php checked( $pref_phone, 'work_phone' ); ?>>
                                <?php esc_html_e( 'Work', 'societypress' ); ?>
                            </label>
                        </div>
                    </fieldset>

                    <div class="sp-form-field">
                        <label for="sp-website"><?php esc_html_e( 'Website', 'societypress' ); ?></label>
                        <input type="url" id="sp-website" name="website"
                               value="<?php echo esc_attr( sp_m( $member, 'website' ) ); ?>"
                               placeholder="https://" />
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Contact Information', 'societypress' ); ?></button>
                </form>
                <?php endif; ?>
            </section>

            <?php
            // ================================================================
            // SECTION 4: ADDRESS
            // ================================================================
            ?>
            <section class="sp-account-section" id="address">
                <h2><?php esc_html_e( 'Mailing Address', 'societypress' ); ?></h2>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_address', 'sp_address_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_address" />

                    <div class="sp-form-field">
                        <label for="sp-address1"><?php esc_html_e( 'Street Address', 'societypress' ); ?></label>
                        <input type="text" id="sp-address1" name="address_1"
                               value="<?php echo esc_attr( sp_m( $member, 'address_1' ) ); ?>" />
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-address2"><?php esc_html_e( 'Address Line 2', 'societypress' ); ?></label>
                        <input type="text" id="sp-address2" name="address_2"
                               value="<?php echo esc_attr( sp_m( $member, 'address_2' ) ); ?>"
                               placeholder="<?php esc_attr_e( 'Apt, Suite, Unit, etc.', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-row sp-form-row--city-state">
                        <div class="sp-form-field sp-form-field--city">
                            <label for="sp-city"><?php esc_html_e( 'City', 'societypress' ); ?></label>
                            <input type="text" id="sp-city" name="city"
                                   value="<?php echo esc_attr( sp_m( $member, 'city' ) ); ?>" />
                        </div>
                        <div class="sp-form-field sp-form-field--state">
                            <label for="sp-state"><?php esc_html_e( 'State', 'societypress' ); ?></label>
                            <input type="text" id="sp-state" name="state"
                                   value="<?php echo esc_attr( sp_m( $member, 'state' ) ); ?>"
                                   maxlength="100" />
                        </div>
                        <div class="sp-form-field sp-form-field--zip">
                            <label for="sp-postal"><?php esc_html_e( 'Zip / Postal Code', 'societypress' ); ?></label>
                            <input type="text" id="sp-postal" name="postal_code"
                                   value="<?php echo esc_attr( sp_m( $member, 'postal_code' ) ); ?>" />
                        </div>
                    </div>

                    <div class="sp-form-row sp-form-row--half">
                        <div class="sp-form-field">
                            <label for="sp-country"><?php esc_html_e( 'Country', 'societypress' ); ?></label>
                            <input type="text" id="sp-country" name="country"
                                   value="<?php echo esc_attr( sp_m( $member, 'country' ) ?: 'US' ); ?>" />
                        </div>
                        <div class="sp-form-field">
                            <!-- spacer -->
                        </div>
                    </div>

                    <!-- Seasonal address toggle -->
                    <div class="sp-form-field sp-seasonal-toggle">
                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="seasonal" value="1"
                                   id="sp-seasonal"
                                   <?php checked( sp_m( $member, 'seasonal' ), '1' ); ?> />
                            <?php esc_html_e( 'I have a seasonal / alternate address', 'societypress' ); ?>
                        </label>
                    </div>

                    <!--
                        WHY the seasonal fields are inside the same form:
                        Keeps it simple — one Save button for all address info.
                        The JS toggle just shows/hides the seasonal fields.
                        If JS is disabled, the fields are always visible (safe fallback).
                    -->
                    <div class="sp-seasonal-fields" id="sp-seasonal-fields"
                         <?php echo sp_m( $member, 'seasonal' ) ? '' : 'style="display:none;"'; ?>>

                        <h3 class="sp-subsection-heading"><?php esc_html_e( 'Seasonal Address', 'societypress' ); ?></h3>

                        <div class="sp-form-row sp-form-row--half">
                            <div class="sp-form-field">
                                <label for="sp-seasonal-from"><?php esc_html_e( 'From (Month)', 'societypress' ); ?></label>
                                <select id="sp-seasonal-from" name="seasonal_from">
                                    <option value="">&mdash;</option>
                                    <?php
                                    $months = [
                                        '01' => __( 'January', 'societypress' ),   '02' => __( 'February', 'societypress' ),  '03' => __( 'March', 'societypress' ),
                                        '04' => __( 'April', 'societypress' ),     '05' => __( 'May', 'societypress' ),       '06' => __( 'June', 'societypress' ),
                                        '07' => __( 'July', 'societypress' ),      '08' => __( 'August', 'societypress' ),    '09' => __( 'September', 'societypress' ),
                                        '10' => __( 'October', 'societypress' ),   '11' => __( 'November', 'societypress' ),  '12' => __( 'December', 'societypress' ),
                                    ];
                                    // WHY (string): PHP stores the keys '10'–'12' as integers,
                                    // so a strict compare never selected October–December.
                                    foreach ( $months as $num => $name ) {
                                        $selected = ( sp_seasonal_month( sp_m( $member, 'seasonal_from' ) ) === (string) $num ) ? ' selected' : '';
                                        echo '<option value="' . $num . '"' . $selected . '>' . esc_html( $name ) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="sp-form-field">
                                <label for="sp-seasonal-to"><?php esc_html_e( 'To (Month)', 'societypress' ); ?></label>
                                <select id="sp-seasonal-to" name="seasonal_to">
                                    <option value="">&mdash;</option>
                                    <?php
                                    foreach ( $months as $num => $name ) {
                                        $selected = ( sp_seasonal_month( sp_m( $member, 'seasonal_to' ) ) === (string) $num ) ? ' selected' : '';
                                        echo '<option value="' . $num . '"' . $selected . '>' . esc_html( $name ) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="sp-form-field">
                            <label for="sp-seasonal-address1"><?php esc_html_e( 'Street Address', 'societypress' ); ?></label>
                            <input type="text" id="sp-seasonal-address1" name="seasonal_address_1"
                                   value="<?php echo esc_attr( sp_m( $member, 'seasonal_address_1' ) ); ?>" />
                        </div>

                        <div class="sp-form-row sp-form-row--city-state">
                            <div class="sp-form-field sp-form-field--city">
                                <label for="sp-seasonal-city"><?php esc_html_e( 'City', 'societypress' ); ?></label>
                                <input type="text" id="sp-seasonal-city" name="seasonal_city"
                                       value="<?php echo esc_attr( sp_m( $member, 'seasonal_city' ) ); ?>" />
                            </div>
                            <div class="sp-form-field sp-form-field--state">
                                <label for="sp-seasonal-state"><?php esc_html_e( 'State', 'societypress' ); ?></label>
                                <input type="text" id="sp-seasonal-state" name="seasonal_state"
                                       value="<?php echo esc_attr( sp_m( $member, 'seasonal_state' ) ); ?>" />
                            </div>
                            <div class="sp-form-field sp-form-field--zip">
                                <label for="sp-seasonal-postal"><?php esc_html_e( 'Zip / Postal Code', 'societypress' ); ?></label>
                                <input type="text" id="sp-seasonal-postal" name="seasonal_postal_code"
                                       value="<?php echo esc_attr( sp_m( $member, 'seasonal_postal_code' ) ); ?>" />
                            </div>
                        </div>

                        <div class="sp-form-row sp-form-row--half">
                            <div class="sp-form-field">
                                <label for="sp-seasonal-country"><?php esc_html_e( 'Country', 'societypress' ); ?></label>
                                <input type="text" id="sp-seasonal-country" name="seasonal_country"
                                       value="<?php echo esc_attr( sp_m( $member, 'seasonal_country' ) ?: 'US' ); ?>" />
                            </div>
                            <div class="sp-form-field">
                                <!-- spacer -->
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Address', 'societypress' ); ?></button>
                </form>
            </section>

            <?php
            // ================================================================
            // SECTION 4b: JOINT MEMBER (COUPLE / HOUSEHOLD)
            // WHY: Joint memberships let couples share one account. The primary
            // member can view and update their partner's name, email, and phone
            // right here. Both names show in the directory and both people can
            // attend events under this membership.
            //
            // Only shown if the member's tier allows joint membership (the
            // allows_joint flag on sp_membership_tiers).
            // ================================================================
            $show_joint_section = false;
            if ( $member ) {
                // Check if this member's tier allows joint membership
                $member_tier_id = sp_m( $member, 'tier_id' );
                if ( $member_tier_id ) {
                    global $wpdb;
                    $tier_allows_joint = (int) $wpdb->get_var( $wpdb->prepare(
                        "SELECT allows_joint FROM {$wpdb->prefix}sp_membership_tiers WHERE id = %d",
                        $member_tier_id
                    ) );
                    if ( $tier_allows_joint ) {
                        $show_joint_section = true;
                    }
                }
                // Also show if they already have joint member data (e.g., tier changed later)
                if ( ! $show_joint_section && ! empty( sp_m( $member, 'joint_member' ) ) ) {
                    $show_joint_section = true;
                }
            }
            ?>
            <?php if ( $show_joint_section ) : ?>
            <section class="sp-account-section" id="joint-member">
                <h2><?php esc_html_e( 'Joint Member', 'societypress' ); ?></h2>
                <p class="sp-section-description">
                    <?php esc_html_e( 'Your membership plan includes a second household member. Both names will appear in the directory and both people can attend events.', 'societypress' ); ?>
                </p>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_joint', 'sp_joint_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_joint" />

                    <div class="sp-form-row">
                        <div class="sp-form-field">
                            <label for="sp-joint-fn"><?php esc_html_e( 'First Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-joint-fn" name="joint_first_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'joint_first_name' ) ); ?>" />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-joint-ln"><?php esc_html_e( 'Last Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-joint-ln" name="joint_last_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'joint_last_name' ) ); ?>" />
                        </div>
                    </div>
                    <div class="sp-form-row">
                        <div class="sp-form-field">
                            <label for="sp-joint-pn"><?php esc_html_e( 'Preferred Name', 'societypress' ); ?></label>
                            <input type="text" id="sp-joint-pn" name="joint_preferred_name"
                                   value="<?php echo esc_attr( sp_m( $member, 'joint_preferred_name' ) ); ?>"
                                   placeholder="<?php esc_attr_e( 'Optional — if different from first name', 'societypress' ); ?>" />
                        </div>
                        <div class="sp-form-field">
                            <!-- spacer -->
                        </div>
                    </div>
                    <div class="sp-form-row">
                        <div class="sp-form-field">
                            <label for="sp-joint-em"><?php esc_html_e( 'Email', 'societypress' ); ?></label>
                            <input type="email" id="sp-joint-em" name="joint_email"
                                   value="<?php echo esc_attr( sp_m( $member, 'joint_email' ) ); ?>"
                                   placeholder="<?php esc_attr_e( 'Optional', 'societypress' ); ?>" />
                        </div>
                        <div class="sp-form-field">
                            <label for="sp-joint-ph"><?php esc_html_e( 'Phone', 'societypress' ); ?></label>
                            <input type="tel" id="sp-joint-ph" name="joint_phone"
                                   value="<?php echo esc_attr( sp_m( $member, 'joint_phone' ) ); ?>"
                                   placeholder="<?php esc_attr_e( 'Optional', 'societypress' ); ?>" />
                        </div>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Joint Member', 'societypress' ); ?></button>
                </form>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 5: COMMUNICATION PREFERENCES
            // WHY: Let members control what emails they receive. Respecting
            // preferences builds trust and reduces unsubscribe complaints.
            // Blast email opt-out gives members a way to silence mass emails
            // without turning off targeted category notifications.
            // ================================================================
            ?>
            <?php if ( $member ) : ?>
            <section class="sp-account-section" id="preferences">
                <h2><?php esc_html_e( 'Communication Preferences', 'societypress' ); ?></h2>

                <?php if ( $sp_section_locked( 'preferences' ) ) : ?>
                    <p class="sp-notice sp-notice--info"><?php esc_html_e( 'Your email preferences are managed by your society. Please contact an administrator to change them.', 'societypress' ); ?></p>
                <?php else : ?>
                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_preferences', 'sp_preferences_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_preferences" />

                    <?php
                    // The master switch leads the section. WHY: it overrides the four
                    // category choices below it, and a control that overrides other
                    // controls has to be read before them, not discovered underneath.
                    $sp_email_muted = (string) sp_m( $member, 'blast_email_opt_out' ) === '1';
                    ?>
                    <div class="sp-checkbox-group">
                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="blast_email_opt_out" value="1"
                                   id="sp-email-mute"
                                   aria-controls="sp-email-categories"
                                   <?php checked( $sp_email_muted ); ?> />
                            <?php esc_html_e( 'Do not send me any email', 'societypress' ); ?>
                        </label>
                        <p class="sp-field-hint" id="sp-email-mute-hint">
                            <?php esc_html_e( 'You will still receive anything you have asked for by mail.', 'societypress' ); ?>
                        </p>
                    </div>

                    <div class="sp-checkbox-group sp-checkbox-group--dependent<?php echo $sp_email_muted ? ' is-disabled' : ''; ?>"
                         id="sp-email-categories">
                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="pref_email_notices" value="1"
                                   <?php checked( sp_m( $member, 'pref_email_notices' ), '1' ); ?>
                                   <?php disabled( $sp_email_muted ); ?> />
                            <?php esc_html_e( 'Email me general notices and announcements', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="pref_email_events" value="1"
                                   <?php checked( sp_m( $member, 'pref_email_events' ), '1' ); ?>
                                   <?php disabled( $sp_email_muted ); ?> />
                            <?php esc_html_e( 'Email me about upcoming events', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="pref_email_newsletters" value="1"
                                   <?php checked( sp_m( $member, 'pref_email_newsletters' ), '1' ); ?>
                                   <?php disabled( $sp_email_muted ); ?> />
                            <?php esc_html_e( 'Email me when new newsletters are published', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="pref_email_surnames" value="1"
                                   <?php checked( sp_m( $member, 'pref_email_surnames' ), '1' ); ?>
                                   <?php disabled( $sp_email_muted ); ?> />
                            <?php esc_html_e( 'Email me when someone is researching one of my surnames', 'societypress' ); ?>
                        </label>
                    </div>

                    <div class="sp-checkbox-group">
                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="receive_print" value="1"
                                   <?php checked( sp_m( $member, 'receive_print' ), '1' ); ?> />
                            <?php esc_html_e( 'Receive our publications by mail', 'societypress' ); ?>
                        </label>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Preferences', 'societypress' ); ?></button>
                </form>
                <?php endif; // section lock ?>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 6: DIRECTORY PRIVACY
            // WHY: Two-layer privacy — the society controls which columns the
            // directory shows at all, and each member controls which of their
            // OWN fields are visible within those columns. This section lets
            // the member manage their layer.
            // ================================================================
            ?>
            <?php if ( $member ) : ?>
            <section class="sp-account-section" id="privacy">
                <h2><?php esc_html_e( 'Directory Privacy', 'societypress' ); ?></h2>
                <p class="sp-section-description">
                    <?php esc_html_e( 'Choose which of your details are visible to other members in the membership directory. Unchecked items will be hidden.', 'societypress' ); ?>
                </p>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_privacy', 'sp_privacy_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_privacy" />

                    <div class="sp-checkbox-group">
                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_name" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_name' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my name', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_address" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_address' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my address', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_phone" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_phone' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my phone number', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_email" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_email' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my email address', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_website" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_website' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my website', 'societypress' ); ?>
                        </label>

                        <label class="sp-checkbox-label">
                            <input type="checkbox" name="dir_show_photo" value="1"
                                   <?php checked( sp_m( $member, 'dir_show_photo' ), '1' ); ?> />
                            <?php esc_html_e( 'Show my photo', 'societypress' ); ?>
                        </label>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Privacy Settings', 'societypress' ); ?></button>
                </form>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 7: INTERESTS & SKILLS
            // WHY: Lets members share what they're interested in and what
            // expertise they bring. Society admins can use this to match
            // volunteers to committees, find speakers, or connect members
            // with shared interests. Free-text keeps it flexible — every
            // society's needs are different.
            // ================================================================
            ?>
            <?php if ( $member ) : ?>
            <section class="sp-account-section" id="interests">
                <h2><?php esc_html_e( 'Interests, Skills & Volunteering', 'societypress' ); ?></h2>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_interests', 'sp_interests_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_interests" />

                    <?php
                    // The same checklists the join form asks, so a member can
                    // change their answers here (see the plugin's MEMBER CHOICES).
                    if ( function_exists( 'sp_member_choices_fields' ) ) {
                        echo sp_member_choices_fields( sp_get_member_choices( (int) $user->ID ), 'account' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper.
                    }
                    ?>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save', 'societypress' ); ?></button>
                </form>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 7b: GENEALOGY SERVICE PROFILES
            // WHY: Many members maintain profiles on external genealogy
            //      platforms. Linking them here lets other members find
            //      and connect with them across services — the genealogy
            //      equivalent of sharing your LinkedIn or GitHub.
            //      Stored as user_meta (sp_genealogy_<key>), one optional URL
            //      per service — see the plugin's update_genealogy_services
            //      handler and the profile reader.
            // ================================================================
            ?>
            <?php if ( $member ) : ?>
            <?php
                // Supported genealogy services come from the plugin's single
                // source of truth so this form, the save handlers, and the
                // profile reader can never drift apart.
                $sp_gen_services = function_exists( 'sp_genealogy_services' ) ? sp_genealogy_services() : [];
            ?>
            <section class="sp-account-section" id="genealogy-services">
                <h2><?php esc_html_e( 'Genealogy Service Profiles', 'societypress' ); ?></h2>
                <p class="sp-section-hint">
                    <?php esc_html_e( 'Link your profiles on genealogy research platforms so other members can find and connect with you. Leave a field blank to keep it off your profile.', 'societypress' ); ?>
                </p>

                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_genealogy_services', 'sp_genealogy_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_genealogy_services" />

                    <?php foreach ( $sp_gen_services as $sp_gen_key => $sp_gen_label ) :
                        $sp_gen_field = 'sp-genealogy-' . $sp_gen_key;
                        $sp_gen_value = get_user_meta( $user->ID, 'sp_genealogy_' . $sp_gen_key, true );
                    ?>
                    <div class="sp-form-field">
                        <label for="<?php echo esc_attr( $sp_gen_field ); ?>"><?php echo esc_html( $sp_gen_label ); ?></label>
                        <input type="url"
                               id="<?php echo esc_attr( $sp_gen_field ); ?>"
                               name="genealogy_<?php echo esc_attr( $sp_gen_key ); ?>"
                               value="<?php echo esc_attr( $sp_gen_value ); ?>"
                               placeholder="https://" />
                    </div>
                    <?php endforeach; ?>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Save Genealogy Profiles', 'societypress' ); ?></button>
                </form>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 8: RESEARCH SURNAMES
            // WHY: Members register the surnames they're researching so
            // other members researching the same names can connect. This
            // is the core social feature of a genealogical society.
            // ================================================================
            ?>

            <section class="sp-account-section" id="surnames">
                <h2><?php esc_html_e( 'Research Surnames', 'societypress' ); ?></h2>
                <p class="sp-section-hint">
                    <?php esc_html_e( 'Add the surnames you\'re researching so other members can find and contact you.', 'societypress' ); ?>
                </p>

                <?php
                // Load this member's current research surnames with full location columns
                $surnames = $wpdb->get_results( $wpdb->prepare(
                    "SELECT id, surname, county, state, country, year_from, year_to, note, soundex_code, metaphone_code
                     FROM {$wpdb->prefix}sp_member_surnames
                     WHERE user_id = %d
                     ORDER BY surname ASC",
                    $user->ID
                ) );

                // WHY: For each surname, count how many OTHER members are
                // researching the same or similar surnames. This is the connective
                // tissue of a genealogical society — "You're not the only one
                // researching Smiths in Sample County."
                //
                // The count uses the Surname Research page's own matching and
                // status rules, because the count links to that page. If the two
                // disagreed, "5 other members" would open a page showing 3.
                $surname_similar_counts = [];
                $surname_registry_url   = function_exists( 'sp_get_template_page_url' )
                    ? sp_get_template_page_url( 'sp-surnames' )
                    : '';
                $surname_can_match      = function_exists( 'sp_surname_match_clause' )
                    && function_exists( 'sp_surname_status_clause' );
                foreach ( $surnames as $sn ) {
                    $count = 0;
                    if ( $surname_can_match ) {
                        list( $match_sql, $match_params ) = sp_surname_match_clause( $sn->surname, 's', true );
                        $status_sql = sp_surname_status_clause( 'm' );
                        $count = (int) $wpdb->get_var( $wpdb->prepare(
                            "SELECT COUNT(DISTINCT s.user_id)
                             FROM {$wpdb->prefix}sp_member_surnames s
                             INNER JOIN {$wpdb->prefix}sp_members m ON s.user_id = m.user_id
                             WHERE {$match_sql} AND {$status_sql}
                               AND s.user_id != %d",
                            ...array_merge( $match_params, [ $user->ID ] )
                        ) );
                    }
                    $surname_similar_counts[ $sn->id ] = $count;
                }
                ?>

                <!-- Existing surnames -->
                <div class="sp-surname-list">
                    <?php if ( ! empty( $surnames ) ) : ?>
                        <?php foreach ( $surnames as $sn ) : ?>
                            <div class="sp-surname-row">
                                <strong><?php echo esc_html( $sn->surname ); ?></strong>
                                <?php
                                // Build a location + year string from the individual columns,
                                // matching the format used in the directory detail view:
                                // "Sample County, US (1830–1890)"
                                $parts = [];
                                if ( $sn->county )  $parts[] = esc_html( $sn->county );
                                if ( $sn->state )   $parts[] = esc_html( $sn->state );
                                if ( $sn->country && $sn->country !== 'US' ) $parts[] = esc_html( $sn->country );
                                $location_str = implode( ', ', $parts );

                                $year_str = '';
                                if ( $sn->year_from && $sn->year_to ) {
                                    $year_str = '(' . esc_html( $sn->year_from ) . '–' . esc_html( $sn->year_to ) . ')';
                                } elseif ( $sn->year_from ) {
                                    $year_str = '(' . esc_html( $sn->year_from ) . '–)';
                                } elseif ( $sn->year_to ) {
                                    $year_str = '(–' . esc_html( $sn->year_to ) . ')';
                                }

                                $detail = trim( $location_str . ( $year_str ? ' ' . $year_str : '' ) );
                                ?>
                                <?php if ( $detail ) : ?>
                                    <span class="sp-surname-detail"><?php echo $detail; ?></span>
                                <?php endif; ?>
                                <?php if ( ! empty( $sn->note ) ) : ?>
                                    <span class="sp-surname-note"><?php echo esc_html( $sn->note ); ?></span>
                                <?php endif; ?>
                                <?php
                                $sim_count = $surname_similar_counts[ $sn->id ] ?? 0;
                                if ( $sim_count > 0 ) : ?>
                                    <span class="sp-surname-similar">
                                        <?php
                                        $sim_text = sprintf(
                                            /* translators: %d: number of other members researching similar surnames */
                                            _n(
                                                '%d other member is researching a similar surname',
                                                '%d other members are researching similar surnames',
                                                $sim_count,
                                                'societypress'
                                            ),
                                            $sim_count
                                        );
                                        // WHY a link: a number alone is a dead end. The
                                        // Surname Research page lists who they are, with a
                                        // Contact button that never reveals an address.
                                        // No page published, no link to nowhere.
                                        if ( $surname_registry_url ) :
                                            $sim_url = add_query_arg(
                                                [
                                                    'sp_surname' => rawurlencode( $sn->surname ),
                                                    'sp_fuzzy'   => '1',
                                                ],
                                                $surname_registry_url
                                            ) . '#sp-surnames';
                                            ?>
                                            <a href="<?php echo esc_url( $sim_url ); ?>"><?php echo esc_html( $sim_text ); ?></a>
                                        <?php else : ?>
                                            <?php echo esc_html( $sim_text ); ?>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( ! $sp_section_locked( 'surnames' ) ) : ?>
                                <form method="post" data-sp-confirm="<?php echo esc_attr__( 'Remove this surname?', 'societypress' ); ?>">
                                    <?php wp_nonce_field( 'sp_remove_surname', 'sp_surname_nonce' ); ?>
                                    <input type="hidden" name="sp_action" value="remove_surname">
                                    <input type="hidden" name="surname_id" value="<?php echo esc_attr( $sn->id ); ?>">
                                    <button type="submit" class="sp-surname-remove" aria-label="<?php esc_attr_e( 'Remove surname', 'societypress' ); ?>">&times;</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="sp-surname-empty"><?php esc_html_e( 'No research surnames added yet.', 'societypress' ); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Add new surname form -->
                <?php if ( $sp_section_locked( 'surnames' ) ) : ?>
                    <p class="sp-notice sp-notice--info"><?php esc_html_e( 'Your research surnames are managed by your society. Please contact an administrator to add or change them.', 'societypress' ); ?></p>
                <?php else : ?>
                <form method="post" class="sp-surname-add-form">
                    <?php wp_nonce_field( 'sp_add_surname', 'sp_surname_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="add_surname">

                    <div class="sp-form-field sp-form-field--surname">
                        <label for="sp-new-surname"><?php esc_html_e( 'Surname', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-surname" name="new_surname" required
                               placeholder="<?php esc_attr_e( 'e.g., STRICKLIN', 'societypress' ); ?>"
                               class="sp-input--uppercase" />
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-new-county"><?php esc_html_e( 'County', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-county" name="new_county"
                               placeholder="<?php esc_attr_e( 'e.g., Sample', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-new-state"><?php esc_html_e( 'State', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-state" name="new_state"
                               placeholder="<?php esc_attr_e( 'e.g., TX', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-new-country"><?php esc_html_e( 'Country', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-country" name="new_country"
                               placeholder="<?php esc_attr_e( 'e.g., US', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-field sp-form-field--year">
                        <label for="sp-new-year-from"><?php esc_html_e( 'From', 'societypress' ); ?></label>
                        <input type="number" id="sp-new-year-from" name="new_year_from"
                               placeholder="<?php esc_attr_e( '1830', 'societypress' ); ?>"
                               min="1000" max="2100" />
                    </div>

                    <div class="sp-form-field sp-form-field--year">
                        <label for="sp-new-year-to"><?php esc_html_e( 'To', 'societypress' ); ?></label>
                        <input type="number" id="sp-new-year-to" name="new_year_to"
                               placeholder="<?php esc_attr_e( '1890', 'societypress' ); ?>"
                               min="1000" max="2100" />
                    </div>

                    <div class="sp-form-field sp-form-field--full">
                        <label for="sp-new-surname-alternates"><?php esc_html_e( 'Alternate Spellings', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-surname-alternates" name="new_surname_alternates"
                               placeholder="<?php esc_attr_e( 'Comma-separated, e.g., Strickland, Stricklen', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-field sp-form-field--full">
                        <label for="sp-new-surname-note"><?php esc_html_e( 'Research Notes', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-surname-note" name="new_surname_note"
                               placeholder="<?php esc_attr_e( 'e.g., German immigrants, arrived 1850s via Galveston', 'societypress' ); ?>" />
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Add Surname', 'societypress' ); ?></button>
                </form>
                <?php endif; ?>
            </section>

            <?php
            // ================================================================
            // SECTION 8b: RESEARCH AREAS
            // WHY: The geographic complement to research surnames. Members
            // register the counties, states, or regions they're researching
            // so others working in the same area can find them. A member
            // might research a dozen surnames all in one county — this
            // surfaces the geographic overlap.
            // ================================================================
            ?>

            <section class="sp-account-section" id="research-areas">
                <h2><?php esc_html_e( 'Research Areas', 'societypress' ); ?></h2>
                <p class="sp-section-hint">
                    <?php esc_html_e( 'Add the geographic areas you\'re researching — counties, states, regions, or countries.', 'societypress' ); ?>
                </p>

                <?php
                $research_areas = $wpdb->get_results( $wpdb->prepare(
                    "SELECT id, area, area_type, year_from, year_to, note
                     FROM {$wpdb->prefix}sp_member_research_areas
                     WHERE user_id = %d
                     ORDER BY area ASC",
                    $user->ID
                ) );
                ?>

                <!-- Existing research areas -->
                <div class="sp-surname-list">
                    <?php if ( ! empty( $research_areas ) ) : ?>
                        <?php foreach ( $research_areas as $ra ) : ?>
                            <div class="sp-surname-row">
                                <strong><?php echo esc_html( $ra->area ); ?></strong>
                                <?php if ( $ra->area_type ) : ?>
                                    <span class="sp-surname-detail"><?php echo esc_html( ucfirst( $ra->area_type ) ); ?></span>
                                <?php endif; ?>
                                <?php
                                $year_str = '';
                                if ( $ra->year_from && $ra->year_to ) {
                                    $year_str = '(' . esc_html( $ra->year_from ) . '–' . esc_html( $ra->year_to ) . ')';
                                } elseif ( $ra->year_from ) {
                                    $year_str = '(' . esc_html( $ra->year_from ) . '–)';
                                } elseif ( $ra->year_to ) {
                                    $year_str = '(–' . esc_html( $ra->year_to ) . ')';
                                }
                                if ( $year_str ) :
                                ?>
                                    <span class="sp-surname-detail"><?php echo $year_str; ?></span>
                                <?php endif; ?>
                                <?php if ( ! empty( $ra->note ) ) : ?>
                                    <span class="sp-surname-note"><?php echo esc_html( $ra->note ); ?></span>
                                <?php endif; ?>
                                <form method="post" data-sp-confirm="<?php echo esc_attr__( 'Remove this research area?', 'societypress' ); ?>">
                                    <?php wp_nonce_field( 'sp_remove_research_area', 'sp_research_area_nonce' ); ?>
                                    <input type="hidden" name="sp_action" value="remove_research_area">
                                    <input type="hidden" name="area_id" value="<?php echo esc_attr( $ra->id ); ?>">
                                    <button type="submit" class="sp-surname-remove" aria-label="<?php esc_attr_e( 'Remove research area', 'societypress' ); ?>">&times;</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="sp-surname-empty"><?php esc_html_e( 'No research areas added yet.', 'societypress' ); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Add new research area form -->
                <form method="post" class="sp-surname-add-form">
                    <?php wp_nonce_field( 'sp_add_research_area', 'sp_research_area_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="add_research_area">

                    <div class="sp-form-field sp-form-field--surname">
                        <label for="sp-new-area"><?php esc_html_e( 'Area', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-area" name="new_area" required
                               placeholder="<?php esc_attr_e( 'e.g., Sample County', 'societypress' ); ?>" />
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-new-area-type"><?php esc_html_e( 'Type', 'societypress' ); ?></label>
                        <select id="sp-new-area-type" name="new_area_type">
                            <option value=""><?php esc_html_e( '(optional)', 'societypress' ); ?></option>
                            <option value="county"><?php esc_html_e( 'County', 'societypress' ); ?></option>
                            <option value="state"><?php esc_html_e( 'State/Province', 'societypress' ); ?></option>
                            <option value="country"><?php esc_html_e( 'Country', 'societypress' ); ?></option>
                            <option value="region"><?php esc_html_e( 'Region', 'societypress' ); ?></option>
                            <option value="city"><?php esc_html_e( 'City/Town', 'societypress' ); ?></option>
                        </select>
                    </div>

                    <div class="sp-form-field sp-form-field--year">
                        <label for="sp-new-area-year-from"><?php esc_html_e( 'From', 'societypress' ); ?></label>
                        <input type="number" id="sp-new-area-year-from" name="new_area_year_from"
                               placeholder="<?php esc_attr_e( '1830', 'societypress' ); ?>"
                               min="1000" max="2100" />
                    </div>

                    <div class="sp-form-field sp-form-field--year">
                        <label for="sp-new-area-year-to"><?php esc_html_e( 'To', 'societypress' ); ?></label>
                        <input type="number" id="sp-new-area-year-to" name="new_area_year_to"
                               placeholder="<?php esc_attr_e( '1890', 'societypress' ); ?>"
                               min="1000" max="2100" />
                    </div>

                    <div class="sp-form-field sp-form-field--full">
                        <label for="sp-new-area-note"><?php esc_html_e( 'Notes', 'societypress' ); ?></label>
                        <input type="text" id="sp-new-area-note" name="new_area_note"
                               placeholder="<?php esc_attr_e( 'e.g., German settlements along the Guadalupe River', 'societypress' ); ?>" />
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Add Research Area', 'societypress' ); ?></button>
                </form>
            </section>

            <?php
            // ================================================================
            // SECTION 8c: RELATIONSHIPS
            // WHY: Shows the member's family connections — spouse, parent,
            // sibling, etc. Read-only display; the admin manages these
            // from the member edit page. Members can see who they're linked
            // to, which matters for household memberships and billing.
            // ================================================================
            $relationships = sp_get_member_relationships( $user->ID );
            if ( ! empty( $relationships ) ) :
            ?>
            <section class="sp-account-section" id="relationships">
                <h2><?php esc_html_e( 'Family Connections', 'societypress' ); ?></h2>
                <p class="sp-section-hint">
                    <?php esc_html_e( 'Family relationships linked to your account. Contact your society administrator to update these.', 'societypress' ); ?>
                </p>

                <div class="sp-surname-list">
                    <?php foreach ( $relationships as $rel ) : ?>
                        <div class="sp-surname-row">
                            <strong><?php echo esc_html( $rel->related_name ); ?></strong>
                            <span class="sp-surname-detail"><?php echo esc_html( ucfirst( $rel->relationship ) ); ?></span>
                            <?php if ( ! empty( $rel->note ) ) : ?>
                                <span class="sp-surname-note"><?php echo esc_html( $rel->note ); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <?php
            // ================================================================
            // SECTION 9: MY EVENTS
            // WHY: Members need to see what events they're registered for
            // and be able to cancel if their plans change. Reduces admin
            // workload — members handle their own registrations.
            // ================================================================
            ?>

            <section class="sp-account-section" id="events">
                <h2><?php esc_html_e( 'My Events', 'societypress' ); ?></h2>

                <?php
                // Get upcoming event registrations for this member
                $upcoming_regs = $wpdb->get_results( $wpdb->prepare(
                    "SELECT r.id AS reg_id, r.status AS reg_status, r.party_size, r.fee_amount,
                            r.payment_status, r.registered_at,
                            e.id AS event_id, e.title, e.event_date, e.start_time, e.end_time,
                            e.location_name, e.is_virtual, e.virtual_url
                     FROM {$wpdb->prefix}sp_event_registrations r
                     INNER JOIN {$wpdb->prefix}sp_events e ON r.event_id = e.id
                     WHERE r.user_id = %d
                       AND r.status IN ('confirmed', 'waitlisted')
                       AND e.event_date >= CURDATE()
                     ORDER BY e.event_date ASC, e.start_time ASC",
                    $user->ID
                ) );

                // Get past events (last 6 months)
                $past_regs = $wpdb->get_results( $wpdb->prepare(
                    "SELECT r.id AS reg_id, r.status AS reg_status, r.attended,
                            e.id AS event_id, e.title, e.event_date, e.start_time,
                            e.location_name
                     FROM {$wpdb->prefix}sp_event_registrations r
                     INNER JOIN {$wpdb->prefix}sp_events e ON r.event_id = e.id
                     WHERE r.user_id = %d
                       AND r.status IN ('confirmed', 'cancelled')
                       AND e.event_date < CURDATE()
                       AND e.event_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                     ORDER BY e.event_date DESC",
                    $user->ID
                ) );
                ?>

                <?php if ( ! empty( $upcoming_regs ) ) : ?>
                    <h3 class="sp-events-subheading"><?php esc_html_e( 'Upcoming', 'societypress' ); ?></h3>
                    <?php foreach ( $upcoming_regs as $reg ) : ?>
                        <div class="sp-event-card">
                            <div>
                                <strong><?php echo esc_html( $reg->title ); ?></strong><br>
                                <span class="sp-event-card__details">
                                    <?php echo esc_html( date_i18n( 'l, F j, Y', strtotime( $reg->event_date ) ) ); ?>
                                    <?php if ( $reg->start_time ) : ?>
                                        <?php
                                        /* translators: precedes a time, e.g. "at 2:00 PM" */
                                        echo esc_html( sprintf( __( 'at %s', 'societypress' ), date_i18n( 'g:i A', strtotime( $reg->start_time ) ) ) );
                                        ?>
                                    <?php endif; ?>
                                    <?php if ( $reg->location_name ) : ?>
                                        &mdash; <?php echo esc_html( $reg->location_name ); ?>
                                    <?php endif; ?>
                                </span>
                                <?php if ( $reg->reg_status === 'waitlisted' ) : ?>
                                    <span class="sp-event-badge--waitlisted"><?php esc_html_e( 'Waitlisted', 'societypress' ); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="sp-event-card__actions">
                                <a href="<?php echo esc_url( add_query_arg( 'sp_ics', $reg->event_id, home_url( '/' ) ) ); ?>"
                                   class="sp-button sp-event-ics-btn"
                                   title="<?php esc_attr_e( 'Download .ics file', 'societypress' ); ?>">
                                    <?php esc_html_e( 'Add to Calendar', 'societypress' ); ?>
                                </a>
                                <form method="post" data-sp-confirm="<?php echo esc_attr__( 'Cancel your registration for this event?', 'societypress' ); ?>">
                                    <?php wp_nonce_field( 'sp_cancel_event_reg', 'sp_event_nonce' ); ?>
                                    <input type="hidden" name="sp_action" value="cancel_event_registration">
                                    <input type="hidden" name="registration_id" value="<?php echo esc_attr( $reg->reg_id ); ?>">
                                    <button type="submit" class="sp-button sp-event-cancel-btn"><?php esc_html_e( 'Cancel', 'societypress' ); ?></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="sp-events-empty"><?php esc_html_e( 'You\'re not registered for any upcoming events.', 'societypress' ); ?></p>
                <?php endif; ?>

                <?php if ( ! empty( $past_regs ) ) : ?>
                    <h3 class="sp-events-subheading sp-events-subheading--past"><?php esc_html_e( 'Past Events (6 months)', 'societypress' ); ?></h3>
                    <table class="sp-events-table">
                        <thead>
                            <tr>
                                <th scope="col"><?php esc_html_e( 'Event', 'societypress' ); ?></th>
                                <th scope="col"><?php esc_html_e( 'Date', 'societypress' ); ?></th>
                                <th scope="col"><?php esc_html_e( 'Status', 'societypress' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $past_regs as $past ) : ?>
                                <tr>
                                    <td><?php echo esc_html( $past->title ); ?></td>
                                    <td><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $past->event_date ) ) ); ?></td>
                                    <td>
                                        <?php
                                        if ( $past->reg_status === 'cancelled' ) {
                                            echo '<span class="sp-status--cancelled">' . esc_html__( 'Cancelled', 'societypress' ) . '</span>';
                                        } elseif ( $past->attended === '1' ) {
                                            echo '<span class="sp-status--attended">' . esc_html__( 'Attended', 'societypress' ) . '</span>';
                                        } elseif ( $past->attended === '0' ) {
                                            echo '<span class="sp-status--noshow">' . esc_html__( 'No-show', 'societypress' ) . '</span>';
                                        } else {
                                            echo '<span class="sp-status--registered">' . esc_html__( 'Registered', 'societypress' ) . '</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>


            <?php
            // ================================================================
            // SECTION 10: CHANGE PASSWORD
            // WHY: Separated from other forms so members can update their
            // info without thinking about passwords, and vice versa.
            // Requires current password as a security measure.
            // ================================================================
            ?>

            <section class="sp-account-section" id="password">
                <h2><?php esc_html_e( 'Change Password', 'societypress' ); ?></h2>

                <?php if ( $sp_section_locked( 'password' ) ) : ?>
                    <p class="sp-notice sp-notice--info"><?php esc_html_e( 'Passwords are managed by your society. Please contact an administrator to reset yours.', 'societypress' ); ?></p>
                <?php else : ?>
                <form method="post" class="sp-account-form">
                    <?php wp_nonce_field( 'sp_update_password', 'sp_password_nonce' ); ?>
                    <input type="hidden" name="sp_action" value="update_password" />

                    <div class="sp-form-field">
                        <label for="sp-current-password"><?php esc_html_e( 'Current Password', 'societypress' ); ?></label>
                        <span class="sp-password-wrap">
                        <input type="password"
                               id="sp-current-password"
                               name="current_password"
                               required
                               autocomplete="current-password" />
                        <button type="button" class="sp-password-toggle" aria-controls="sp-current-password" aria-pressed="false"><?php esc_html_e( 'Show', 'societypress' ); ?></button>
                        </span>
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-new-password"><?php esc_html_e( 'New Password', 'societypress' ); ?></label>
                        <span class="sp-password-wrap">
                        <input type="password"
                               id="sp-new-password"
                               name="new_password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               aria-describedby="sp-new-password-hint" />
                        <button type="button" class="sp-password-toggle" aria-controls="sp-new-password" aria-pressed="false"><?php esc_html_e( 'Show', 'societypress' ); ?></button>
                        </span>
                        <p class="sp-field-hint" id="sp-new-password-hint"><?php esc_html_e( 'At least 8 characters.', 'societypress' ); ?></p>
                    </div>

                    <div class="sp-form-field">
                        <label for="sp-confirm-password"><?php esc_html_e( 'Confirm New Password', 'societypress' ); ?></label>
                        <span class="sp-password-wrap">
                        <input type="password"
                               id="sp-confirm-password"
                               name="confirm_password"
                               required
                               minlength="8"
                               autocomplete="new-password" />
                        <button type="button" class="sp-password-toggle" aria-controls="sp-confirm-password" aria-pressed="false"><?php esc_html_e( 'Show', 'societypress' ); ?></button>
                        </span>
                    </div>

                    <button type="submit" class="sp-button"><?php esc_html_e( 'Change Password', 'societypress' ); ?></button>
                </form>
                <?php endif; ?>
            </section>

            <?php
            // ================================================================
            // SECTION 11: TWO-STEP LOGIN
            // WHY: Any member can protect their own account with a code from
            // their phone. The setup itself happens on the sign-in screens so
            // there is one set of steps to maintain, not two.
            // ================================================================
            if ( function_exists( 'sp_twofa_method' ) ) :
                $sp_twofa_method   = sp_twofa_method( (int) $user->ID );
                $sp_twofa_required = sp_twofa_required_for( (int) $user->ID );
            ?>
            <section class="sp-account-section" id="two-step">
                <h2><?php esc_html_e( 'Two-Step Login', 'societypress' ); ?></h2>
                <p><?php echo esc_html( sp_twofa_text( 'text_setup_intro' ) ); ?></p>
                <p class="sp-two-step-status">
                    <?php
                    if ( 'app' === $sp_twofa_method ) {
                        esc_html_e( 'On — your codes come from an authenticator app.', 'societypress' );
                    } elseif ( 'sms' === $sp_twofa_method ) {
                        esc_html_e( 'On — your codes come by text message.', 'societypress' );
                    } elseif ( $sp_twofa_required ) {
                        esc_html_e( 'Required for your account, but not set up yet.', 'societypress' );
                    } else {
                        esc_html_e( 'Off.', 'societypress' );
                    }
                    ?>
                </p>
                <a class="sp-button<?php echo '' !== $sp_twofa_method ? ' sp-button--secondary' : ''; ?>" href="<?php echo esc_url( sp_twofa_manage_url( get_permalink() . '#two-step' ) ); ?>">
                    <?php echo '' !== $sp_twofa_method ? esc_html__( 'Manage Two-Step Login', 'societypress' ) : esc_html__( 'Turn On Two-Step Login', 'societypress' ); ?>
                </a>
            </section>
            <?php endif; ?>

        </article>

    </div>
</main>

<?php
// =========================================================================
// INLINE JAVASCRIPT
// WHY: Just two small interactions — toggling the seasonal address fields
// and auto-formatting phone numbers. Not worth loading a separate JS file
// for this little code. Placed at the bottom so the DOM is ready.
// =========================================================================
?>
<script>
(function() {
    // Toggle seasonal address fields visibility
    var toggle = document.getElementById('sp-seasonal');
    var fields = document.getElementById('sp-seasonal-fields');
    if (toggle && fields) {
        toggle.addEventListener('change', function() {
            fields.style.display = this.checked ? '' : 'none';
        });
    }

    // Auto-format phone numbers as user types: (210) 555-1234
    // WHY: Our users are octogenarians — they'll type digits and expect
    // the phone number to look right. This does it for them.
    function formatPhone(input) {
        input.addEventListener('input', function() {
            var digits = this.value.replace(/\D/g, '');
            if (digits.length === 0) {
                this.value = '';
            } else if (digits.length <= 3) {
                this.value = '(' + digits;
            } else if (digits.length <= 6) {
                this.value = '(' + digits.substring(0,3) + ') ' + digits.substring(3);
            } else {
                this.value = '(' + digits.substring(0,3) + ') ' + digits.substring(3,6) + '-' + digits.substring(6,10);
            }
        });
    }

    var phoneFields = document.querySelectorAll('input[type="tel"]');
    phoneFields.forEach(formatPhone);

    // Show / hide a password while typing.
    // WHY: Passwords with capitals and symbols are easy to mistype unseen,
    // and members who can't see a typo just get "incorrect" with no clue why.
    var showLabel = <?php echo wp_json_encode( __( 'Show', 'societypress' ) ); ?>;
    var hideLabel = <?php echo wp_json_encode( __( 'Hide', 'societypress' ) ); ?>;
    document.querySelectorAll('.sp-password-toggle').forEach(function(btn) {
        var input = document.getElementById(btn.getAttribute('aria-controls'));
        if (!input) return;
        btn.addEventListener('click', function() {
            var showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            btn.textContent = showing ? showLabel : hideLabel;
            btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
            input.focus();
        });
    });
    // Never submit with a password left visible: some browsers would then
    // offer to remember it as ordinary form text.
    document.querySelectorAll('.sp-password-wrap').forEach(function(wrap) {
        var form = wrap.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                form.querySelectorAll('.sp-password-wrap input').forEach(function(i) { i.type = 'password'; });
            });
        }
    });

    // "Do not send me any email" switches off the four category checkboxes.
    // WHY: They'd have no effect while it's ticked, and a live control that
    // does nothing is worse than one that's visibly unavailable. Their ticks
    // are left as they are — the save handler skips those columns while the
    // switch is on, so un-ticking it restores what the member had before.
    var emailMute = document.getElementById('sp-email-mute');
    var emailCategories = document.getElementById('sp-email-categories');
    if (emailMute && emailCategories) {
        var categoryBoxes = emailCategories.querySelectorAll('input[type="checkbox"]');
        emailMute.addEventListener('change', function() {
            var muted = this.checked;
            emailCategories.classList.toggle('is-disabled', muted);
            categoryBoxes.forEach(function(box) {
                box.disabled = muted;
            });
        });
    }

    // =========================================================================
    // AJAX SAVE — Intercept form submissions for text-based sections
    // =========================================================================
    // WHY: Full-page POST/redirect for saving a phone number or checking a
    //      preference box is a poor experience. AJAX saves are instant, keep
    //      the member's scroll position, and show inline feedback. The old
    //      POST handlers remain as a no-JS fallback.
    //
    // WHICH forms: Only the 6 text/checkbox sections — not photo (file upload),
    //      password (re-auth sensitive), surnames, research areas, or event
    //      cancellation (those use add/remove patterns with redirects).
    // =========================================================================
    var ajaxUrl   = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
    var ajaxNonce = <?php echo wp_json_encode( wp_create_nonce( 'sp_save_account' ) ); ?>;
    var ajaxActions = [
        'update_profile', 'update_contact', 'update_address',
        'update_preferences', 'update_privacy', 'update_interests',
        'update_genealogy_services'
    ];

    // Find all forms with a matching sp_action and intercept them
    document.querySelectorAll('form').forEach(function(form) {
        var actionInput = form.querySelector('input[name="sp_action"]');
        if (!actionInput || ajaxActions.indexOf(actionInput.value) === -1) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var btn = form.querySelector('button[type="submit"]');
            var origText = btn ? btn.textContent : '';
            if (btn) {
                btn.disabled = true;
                btn.textContent = <?php echo wp_json_encode( __( 'Saving…', 'societypress' ) ); ?>;
            }

            // Remove any existing feedback message in this form
            var oldMsg = form.querySelector('.sp-ajax-msg');
            if (oldMsg) oldMsg.remove();

            var formData = new FormData(form);
            formData.append('action', 'sp_save_account');
            formData.append('nonce', ajaxNonce);

            fetch(ajaxUrl, { method: 'POST', body: formData, credentials: 'same-origin' })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    var msg = document.createElement('div');
                    msg.className = 'sp-ajax-msg';
                    // WHY role branches on outcome: success is polite ("status",
                    // doesn't interrupt), but a save failure needs to interrupt
                    // the screen reader ("alert" = implicit aria-live="assertive")
                    // because the user may already be moving on.
                    msg.setAttribute('role', data.success ? 'status' : 'alert');

                    if (data.success) {
                        msg.className += ' sp-ajax-msg--success';
                        msg.textContent = data.data.message;
                    } else {
                        msg.className += ' sp-ajax-msg--error';
                        msg.textContent = (data.data && data.data.message)
                            ? data.data.message
                            : <?php echo wp_json_encode( __( 'Something went wrong. Please try again.', 'societypress' ) ); ?>;
                    }

                    // Insert message right before the submit button
                    if (btn) {
                        btn.parentNode.insertBefore(msg, btn);
                    } else {
                        form.appendChild(msg);
                    }

                    // Auto-dismiss after 5 seconds
                    setTimeout(function() { msg.remove(); }, 5000);
                })
                .catch(function() {
                    // Network error — let the form fall through to normal POST
                    form.submit();
                })
                .finally(function() {
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = origText;
                    }
                });
        });
    });
    // =========================================================================
    // PHONE AUTO-FORMATTING
    // =========================================================================
    // WHY: Genealogy society members are often older and type phone numbers in
    //      all sorts of formats — "2105551234", "210.555.1234", "210-555-1234".
    //      Auto-formatting to (210) 555-1234 on blur keeps the data clean and
    //      consistent without requiring any specific input format. We only
    //      format 10-digit US numbers — international numbers pass through as-is.
    // =========================================================================
    document.querySelectorAll('.sp-phone-input').forEach(function(input) {
        input.addEventListener('blur', function() {
            var digits = this.value.replace(/\D/g, '');
            // Strip leading 1 for US numbers (11 digits starting with 1)
            if (digits.length === 11 && digits[0] === '1') {
                digits = digits.substring(1);
            }
            if (digits.length === 10) {
                this.value = '(' + digits.substring(0, 3) + ') ' + digits.substring(3, 6) + '-' + digits.substring(6);
            }
            // If not 10 digits, leave the value as-is (international, partial, etc.)
        });
    });

    // =========================================================================
    // EMAIL VALIDATION — Real-time feedback on email fields
    // =========================================================================
    // WHY: Members type their email wrong more often than you'd think — missing
    //      the @ sign, adding spaces, typing .con instead of .com. Catching
    //      these before submit saves Harold from bounced renewal reminders.
    // =========================================================================
    var emailInput = document.getElementById('sp-email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            var val = this.value.trim();
            // Simple but effective: must have @ with chars on both sides, and a dot after @
            var valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
            if (val && !valid) {
                this.style.borderColor = '#d63638';
                // Add hint if not already present
                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('sp-email-hint')) {
                    var hint = document.createElement('p');
                    hint.className = 'sp-field-hint sp-email-hint';
                    hint.style.color = '#d63638';
                    hint.textContent = <?php echo wp_json_encode( __( 'This doesn\'t look like a valid email address.', 'societypress' ) ); ?>;
                    this.parentNode.insertBefore(hint, this.nextSibling);
                }
            } else {
                this.style.borderColor = '';
                var hint = this.parentNode.querySelector('.sp-email-hint');
                if (hint) hint.remove();
            }
        });
    }

})();
</script>

<?php get_footer(); ?>
