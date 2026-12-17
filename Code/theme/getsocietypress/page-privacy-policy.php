<?php
/**
 * Privacy Policy Page Template (page-privacy-policy.php)
 *
 * WHY this file name: the page's address is /privacy-policy/, the one the
 * footer and Google's sign-in screen link to. Named page-privacy.php it
 * never matched, and the policy page showed up empty.
 *
 * Marketing site's own privacy policy — what societypress.net itself
 * collects from visitors. Distinct from the privacy policy that
 * SocietyPress generates for actual society installations (that lives
 * inside the plugin).
 *
 * @package getsocietypress
 * @version 0.04d
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero__content">
            <h1 class="page-hero__title">Privacy Policy</h1>
            <p class="page-hero__subtitle">What societypress.net collects, and what we do with it.</p>
        </div>
    </div>
</section>

<section class="legal-page section">
    <div class="container container--narrow">

        <p class="legal-page__updated">
            <strong>Last updated:</strong> December 16, 2026
        </p>

        <p class="legal-page__lede">
            This page covers what <strong>societypress.net</strong> (this
            marketing website) collects from its visitors. If you're looking
            for the privacy policy on a society's SocietyPress installation,
            that policy is generated and maintained by the society running
            the site &mdash; not by us. Each install is an independent deployment
            of free software; the project maintainers have no access to it.
        </p>

        <h2>What we collect on this site</h2>

        <h3>Automatic server logs</h3>
        <p>
            Like every website, our web server records standard request
            information: your IP address, the page you requested, your browser's
            user-agent string, and the time of the request. These logs are
            rotated regularly and used only to diagnose errors, block abuse,
            and produce anonymous aggregate traffic counts.
        </p>

        <h3>Analytics</h3>
        <p>
            We may use privacy-respecting analytics (such as Plausible or a
            self-hosted equivalent) to understand which pages get read. If
            analytics are active, they collect only aggregate page views,
            referrer URLs, and coarse country-level geography &mdash; never
            individual visitor profiles, never cross-site tracking, and never
            behavioral advertising signals. No cookies are set for tracking.
        </p>

        <h3>Cookies</h3>
        <p>
            This site itself does not set tracking cookies. <a href="https://wordpress.org" target="_blank" rel="noopener">WordPress</a> may set
            a session cookie if you log into the site (administrator only);
            that cookie expires when the session ends. The announcement bar
            dismissal state is remembered in your browser's sessionStorage
            &mdash; it clears when you close the tab.
        </p>

        <h3>Fonts and embeds</h3>
        <p>
            We load the Inter font family from Google Fonts, which means
            Google may log a request from your browser for the font file. If
            you prefer not to contact Google at all, an ad blocker or
            privacy-focused browser extension will typically block this
            request and fall back to system fonts.
        </p>

        <h3>Downloads</h3>
        <p>
            When you download the SocietyPress bundle, your request is logged
            the same way any other page request is.
        </p>

        <h2>What SocietyPress sends us</h2>
        <p>
            Once a day, every site running SocietyPress tells us: the
            society's name and website address; its city and state, but never
            its street address; the SocietyPress, WordPress and PHP versions it runs; its theme; which features are switched
            on; how many active members it has (a number only); and its web
            server's name, so we can tell which hosting company it uses.
        </p>
        <p>
            It's for diagnostics and to understand who uses SocietyPress. It
            never includes anything about a person &mdash; no names, no email
            addresses, no member records, no donations or payments. There is
            no setting to turn it off. The setup wizard mentions it, and each
            site's Settings &rarr; Privacy screen shows exactly what it sends.
        </p>

        <h2>Google Drive backups</h2>
        <p>
            A society can choose to copy its backups to its own Google Drive.
            When a volunteer connects Google Drive, they sign in to Google
            through this site, because Google requires the SocietyPress app's
            secret key and that key cannot be shipped inside the plugin.
        </p>
        <p>
            This site passes the sign-in along and keeps nothing: no Google
            account details, no passes, no files. The backup files go straight
            from the society's website to its Google Drive and never pass
            through us. SocietyPress asks Google only for access to the files
            it creates itself, so it cannot see anything else in that Drive.
            The society can disconnect at any time from its Export &amp;
            Backup page, or from its Google account.
        </p>
        <p>
            SocietyPress's use of information received from Google APIs
            follows the
            <a href="https://developers.google.com/terms/api-services-user-data-policy" target="_blank" rel="noopener">Google API Services User Data Policy</a>,
            including the Limited Use requirements.
        </p>

        <h2>What we never do</h2>

        <ul>
            <li>We do not sell any visitor data.</li>
            <li>We do not share visitor data with advertising networks.</li>
            <li>We do not use cross-site tracking or fingerprinting.</li>
            <li>We do not set cookies for marketing purposes.</li>
            <li>We do not build profiles of individual visitors.</li>
            <li>We do not run retargeting pixels or tracking scripts.</li>
        </ul>

        <h2>Forms and email</h2>

        <p>
            Contact forms and feedback submissions send the information you
            enter to the project maintainer's email. Form submissions are
            kept only as long as needed to respond, and then discarded. We
            will never add your address to a mailing list without your
            explicit opt-in.
        </p>

        <h2>Your rights</h2>

        <p>
            If you have submitted information through a form and would like
            it deleted, or if you want to know what records we hold for you,
            email <a href="mailto:hello@societypress.net">hello@societypress.net</a>
            and we'll sort it out. GDPR and CCPA rights are honored
            regardless of where you live.
        </p>

        <h2>Changes to this policy</h2>

        <p>
            We'll update this page if our practices change. Material changes
            will be dated at the top. This is a living document, not a
            contract &mdash; but we'll treat it like one.
        </p>

        <h2>Questions</h2>

        <p>
            <a href="mailto:hello@societypress.net">hello@societypress.net</a>
        </p>

    </div>
</section>

<?php get_footer(); ?>
