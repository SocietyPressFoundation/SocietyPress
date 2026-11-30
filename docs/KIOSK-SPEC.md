# SocietyPress iPad Kiosk — Design Specification

**Status:** Approved — being built. Pairing, the Kiosks screen and the kiosk API foundation shipped in 1.5.187; the app pairs and shows its start screen.
**Drafted:** 2026-09-15 · **Decisions:** 2026-11-25, 2026-11-29 (see Decisions; where they differ from the body, the Decisions win)

---

## What this is

A native iPadOS app, distributed on the App Store, that a society sets up as a walk-up kiosk — at the door of an event, on the front table of the library, or at a membership booth — and pairs to their own SocietyPress site. One app, any society, self-paired. It talks to a new kiosk-scoped REST API on the SocietyPress plugin; it does not reuse the existing admin AJAX endpoints, which assume a logged-in admin at a desk, not an unattended or volunteer-staffed public device.

It covers three workflows:

1. Event/class registration and check-in — pre-registered check-in, walk-in registration, ticket purchase, meal/dietary choice, seat limits, 1-on-1 hourly sessions within a workshop.
2. Library visitor sign-in/out — a guest register, not a circulation system.
3. Membership join and dues renewal, including in-person card payment.

## What this is not

- Not a library circulation system. SocietyPress's library module is deliberately reference-only, no checkouts (`docs/modules/library.md`). Sign-in/out here tracks *who is in the building and why*, not what they borrowed.
- Not a replacement for the existing admin-side event/member tools. The kiosk is a public-facing front door onto the same data; `SocietyPress → Events`, `→ Members`, `→ Orders` remain the back office.
- Not (in this design) a cash register. A kiosk can't make change. Cash/check payment is logged as a pending reconciliation item for the treasurer, not collected by the device.

---

## Design principles

- **A member of the public may be standing alone in front of this thing.** Every flow has to survive someone walking away mid-form, tapping the wrong thing, or a volunteer needing to step in and take over. No flow should be able to double-charge a card or double-register a person because of a tap that happened twice.
- **The screen must never carry the previous visitor's information.** Idle timeout returns to an attract screen and clears all in-progress form state.
- **Everything a volunteer would otherwise configure in the admin stays configurable in the admin.** Meal choices, visit-purpose lists, ticket types — none of it is hardcoded in the app. The kiosk reads its configuration from the site, same as the rest of SocietyPress.
- **Payment requires a live connection; the rest of the kiosk doesn't have to.** A card transaction needs to reach Stripe to authorize — it cannot be queued and replayed later. Registration, check-in, and library sign-in/out can queue offline and sync. The design has to treat those as two different reliability guarantees, not one blanket "offline mode."

---

## Architecture

### Native app, not a web wrapper

Native iPadOS app (Swift/SwiftUI). This is required, not just preferred, because:

- Card-present payment via a Bluetooth/Lightning reader needs the Stripe Terminal SDK, which is native-only.
- Offline queuing and sync need real local storage (Core Data / SQLite) and background sync logic that a sandboxed web view can't provide reliably.
- Single App Mode / Guided Access lockdown (keeping the public from backing out to the home screen) is an OS-level, native-app feature.

Where a full native UI isn't worth building — e.g., embedding Stripe's own hosted card-entry element for the manual-entry fallback — the app can host a scoped web view for that one screen, same pattern the existing Store/Donations checkout already uses server-side.

### Pairing and auth

No per-user login on a shared device. Instead:

1. Admin goes to a new **SocietyPress → Kiosks** page, clicks "Add Kiosk," names it (e.g. "Front Desk iPad"), and picks which modules it may use (Events / Library / Members — any combination).
2. Admin gets a 6-digit pairing code, valid 10 minutes, shown once.
3. On first launch, the app asks for the society's site URL and that code. It exchanges the code for a long-lived device token over HTTPS and stores it in the iPad's Keychain.
4. Every kiosk API call sends the token as a bearer credential. The server checks it against `sp_kiosk_devices` and rejects any call outside that device's module scope — enforced server-side, not just hidden in the UI, since a jailbroken or misconfigured device shouldn't be able to reach a module it wasn't granted.
5. Admin can revoke a device from the same page (lost iPad, decommissioned kiosk) — the token stops working immediately.

New capability: kiosk management sits under the existing `sp_manage_settings` capability, alongside Modules and User Access.

New tables:

```
sp_kiosk_devices
  id, site_label, name, modules_enabled (csv: events,library,members),
  token_hash, paired_at, last_seen_at, status (active|revoked)

sp_kiosk_pairing_codes
  id, code, kiosk_device_id, expires_at, used_at, created_by
```

### New REST namespace: `societypress/v1/kiosk/*`

Everything the app talks to is new — the existing `wp_ajax_sp_*` endpoints stay admin-only and untouched.

| Endpoint | Method | Purpose |
|---|---|---|
| `/kiosk/pair` | POST | Exchange a pairing code for a device token |
| `/kiosk/config` | GET | Module scope, society name/logo, active ticket types, visit-purpose list, registration custom fields |
| `/kiosk/members/search` | GET | Look up a member by name/email/phone (for check-in, renewal, library sign-in) |
| `/kiosk/events/{id}/slots` | GET | Available time slots + remaining capacity (reuses `sp_event_slots`) |
| `/kiosk/events/{id}/register` | POST | Walk-in or pre-registered-with-changes registration, member or guest |
| `/kiosk/events/{id}/checkin` | POST | Mark an existing registration as checked in |
| `/kiosk/library/visits` | POST | Open a visitor sign-in |
| `/kiosk/library/visits/{id}/signout` | PATCH | Close it |
| `/kiosk/members/join` | POST | Create a new member record + WP account |
| `/kiosk/members/{id}/renew` | POST | Renew dues on an existing member |
| `/kiosk/payments/card-present/intent` | POST | Create a Stripe Terminal connection token / payment intent for the reader |
| `/kiosk/sync/batch` | POST | Replay a batch of queued offline actions |

Every write endpoint accepts a client-generated `action_id` (UUID). The server treats a repeated `action_id` as a no-op replay, not a duplicate — this is what makes offline retry and sync safe without double-registering or double-signing-in someone.

### Offline behavior

- **Queues and syncs:** walk-in registration, check-in, library sign-in/out, membership join/renew *record-keeping* (the non-payment part).
- **Cannot queue — requires a live connection at the moment of use:** the card transaction itself. If the reader can't reach Stripe, the app says so plainly and offers "try again" or "collect payment info now, charge when back online is not an option — here's what to tell them" rather than pretending it queued a charge.
- Local storage on-device (Core Data) holds the queue; a background sync task drains it when connectivity returns, using the `action_id` idempotency above. Conflicts that matter (e.g., two kiosks both fill the last seat on a capacity-limited slot while offline) resolve first-synced-wins; the loser's registration flips to waitlisted, same status the online flow already uses, and the app surfaces that to whoever's running the queue reconciliation.

### Payment

- Primary: a Bluetooth/Lightning **Stripe reader**, driven by the Stripe Terminal SDK. Card-present rates, no manual key-in.
- Fallback: manual card entry via a Stripe-hosted element (same PCI-scope pattern the Store/Donations checkout already uses), for when a kiosk has no reader attached or the reader's unavailable.
- Cash/check: logged as a pending line item against the registration or membership record for the treasurer to reconcile at the desk — the kiosk doesn't try to collect or make change.
- New `payment_method` value: `card_present`, alongside the existing `stripe`/`paypal`/etc. on `sp_member_payments` and `sp_event_registrations`.

---

## Feature 1: Event/class registration & check-in

### Reused as-is
- `sp_event_registrations` guest fields (`guest_name`, `guest_email`, `guest_phone`, nullable `user_id`) — a walk-in *is* a guest registration.
- `sp_event_slots` for the 1-on-1 hourly-session case: a slot with `capacity = 1` per hour is exactly a 1-on-1 booking. No new schema needed for this; the kiosk just needs a slot picker against the existing table.
- `status` enum (confirmed/waitlisted/cancelled) for capacity enforcement.

### New schema

```
sp_event_ticket_types
  id, event_id, name, price_member, price_nonmember,
  capacity (nullable), sort_order, is_active

sp_event_registration_fields        -- admin-defined per event, e.g. "Meal choice"
  id, event_id, label, field_type (select|text|checkbox),
  options (json, for select), is_required, sort_order

sp_event_registration_field_values
  id, registration_id, field_id, value
```

`sp_event_registration_fields` is generic on purpose — it covers meal choice, dietary restrictions, t-shirt size, "bringing a guest," anything a specific society's event needs, all admin-editable per event rather than a fixed column list. This is the same instinct as everything else in the plugin: no hardcoded user-facing content.

### Modified schema

Add to `sp_event_registrations`: `ticket_type_id` (nullable FK), `walk_in` (tinyint, default 0), `checked_in_at` (datetime, nullable), `checked_in_via` (varchar — `kiosk` / `admin` / `qr`).

Check-in itself is still "set `attended = 1`" (reusing the existing column the treasurer's report already relies on) — the new columns just capture *when* and *how* it happened, for the kiosk's own audit trail.

### Flows

- **Pre-registered check-in:** the person types their phone number — nothing else (decision 9). No name search and no QR code on the public screen.
- **Walk-in registration:** search finds no member → capture guest name, optional email/phone, pick ticket type, answer any per-event custom fields, pick a slot if the event has 1-on-1/multi-session slots, pay if there's a fee. Respects the event's `registration_limit` and any per-slot `capacity` — full means waitlisted, same as online registration today.
- **Ticket purchase at the door:** same as walk-in registration with a fee attached, charged via the reader or manual-entry fallback.

---

## Feature 2: Library sign-in/out

This has no existing analog in the plugin — it's a visitor log, deliberately separate from any notion of circulation.

### New schema

```
sp_library_visit_purposes           -- admin-editable, not hardcoded
  id, label, sort_order, is_active, logs_volunteer_hours (tinyint)

sp_library_visits
  id, member_id (nullable), visitor_name, visitor_email (nullable),
  visitor_phone (nullable), is_member (tinyint), purpose_id,
  signed_in_at, signed_out_at (nullable), kiosk_device_id, notes
```

Purpose list ships with sensible defaults (Research / Volunteering / Meeting / Other) but is admin-editable, same as event/library categories elsewhere.

### Flows

- Name capture is always required; member/non-member is a toggle (member → optional lookup to attach `member_id`); email/phone is explicitly optional for non-members, matching the ask.
- If purpose is "Volunteering" and that purpose has `logs_volunteer_hours` set, the sign-out writes a row to the existing `sp_volunteer_hours` table with `source_type = 'library_duty'` — that source type already exists in the plugin's volunteer-hours attribution enum, it's just never been written to by anything except manual admin entry. This closes a loop that already half-exists.
- **Sign-out is the weak point of every kiosk like this — people just leave.** Design for it rather than assuming it works: an end-of-day cron auto-closes any visit still open past closing time (using the event/store settings' existing timezone handling), and the admin gets a simple "still open" list to close stragglers by hand. Don't advertise accurate visit-duration reporting without this fallback built in from the start.

---

## Feature 3: Membership join & dues renewal

### Reused as-is
- `sp_membership_tiers`, `sp_member_payments`.
- The Stripe Payment Element / PayPal pattern already used by Store and Donations, for the manual-entry payment fallback.

### Flows

- **Join:** a constrained version of the existing admin "Add Member" form — name, email, phone, address, tier pick — filled in by the walk-up visitor themselves. Creates the WP user + `sp_members` row and, if there's a fee, takes payment right there.
- **Renew:** search by name/email, confirm identity (last name + something else, not just a name match, given this is an unattended public device), show current tier and amount due, pay.
- **Cash/check:** neither is collectible by the device. The kiosk logs the intended tier/amount as a pending item the treasurer reconciles at the desk against the physical payment — same pattern as the cash/check-elsewhere handling that already exists conceptually in the Orders/Donations flow, just without an "unpaid pending order" the kiosk itself can settle.

---

## Security & privacy

- **Idle timeout** returns to an attract screen and discards any in-progress form after a short window (needs a number — see open questions). This matters more here than on a typical POS kiosk because non-member phone/email is being captured in a public lobby.
- **Device lockdown:** recommend Single App Mode via a configuration profile (Apple Business Manager / Apple Configurator) as the primary lockdown, with Guided Access as the fallback for societies without MDM. Either way, a volunteer needs a way *inside the app* to back out to settings without knowing the OS-level passcode — an admin PIN screen reachable from a low-key gesture (e.g. a long-press on the logo), not a big visible "exit kiosk" button.
- **Non-member data capture** (name/optional email/phone at both the event walk-in flow and the library sign-in flow) needs to go through the same encryption-at-rest and export/erasure machinery `docs/modules/privacy-gdpr.md` already describes for members — a non-member's optional contact info is still personal data subject to the same rules, it shouldn't get a separate, weaker path just because it came from a kiosk.
- **Device revocation** must take effect immediately (token check on every request, not a cached grant) since a lost or stolen iPad is the realistic threat model for hardware that lives on an unattended table.

---

## Decisions

The open questions in the first draft, settled with Charles on 2026-11-25:

1. **Attended or unattended is set per iPad.** Each paired kiosk has an
   *attended* or *unattended* setting. Unattended adds the guardrails, such
   as "are you sure" screens. Attended can skip them, because a volunteer is
   standing there.
2. **The idle timeout is set per iPad,** defaulting to 2 minutes. When it runs
   out, the kiosk goes back to its start screen and clears the last person's
   details.
3. **A kiosk does one job or several, set per iPad.** With one job (event
   check-in, library sign-in, or join/renew) it goes straight into it with no
   menu. With more than one, it opens on a menu of those jobs. This uses the
   per-device module scope described above.
4. **Receipts appear on screen, by email, and optionally by text message.**
   The email goes out when the person gave an address. Texts are optional for
   each society: a society that wants them creates its own texting account
   (e.g. Twilio, about a cent per message) and enters its key in Settings.
   Without one, receipts go by screen and email only. No receipt printer.
5. **The app goes on the public App Store,** free to download. A society pairs
   it with its own site. App Review needs a demo pairing (for example against
   demo.societypress.net) so the reviewer can use the app.
6. **Renewal identity uses a one-time code.** The member enters their email,
   gets a 6-digit code by email, and types it in before the kiosk shows their
   dues or takes a payment against their account. Renewal needs a connection
   for the payment anyway, so the code adds no new offline problem. Codes
   expire after 10 minutes and allow only a few tries.

Settled with Charles on 2026-11-29. Decision 3 is replaced by 7 and 8.

7. **Two modes: library and check-in.**
   - *Library mode* offers whichever of these the iPad is allowed: sign up
     for a class, visitor sign-in, join or renew.
   - *Check-in mode* shows one event and checks people in to it, taking
     walk-ins at the door.
   Any iPad can run either mode; the same iPad may move from the library to a
   class, or a second iPad may sit at the door.
8. **Switching modes.** An admin can assign an iPad to an event on the Kiosks
   screen. The iPad switches itself to check-in mode 30 minutes before the
   event starts and back to library mode when it ends (for an event with
   several time slots, from 30 minutes before the first until the last one
   ends). A volunteer can switch at any time — earlier, later, or back — from
   a volunteer screen reached by a hidden gesture and their own PIN. Visitors
   can never switch.
9. **Check-in is by phone number.** The person types their phone number.
   - If several people registered for the event share that number (joint
     members, couples), the iPad shows each as first name + last initial with
     a checkbox, so one or all can check in at once.
   - Only first name + last initial is ever shown, so typing a stranger's
     number reveals little.
   - No match: "We don't have that number for today's event," with *Try
     again* and *Sign up now* (walk-in).
   - "I don't have a phone number" switches to typing an email instead.
   - Neither phone nor email: the screen says to see the volunteer, who
     checks them in by name from the volunteer screen.
10. **Signing up needs a phone number** — on the website and the kiosk —
    unless the person ticks "I don't have a phone number," in which case email
    is required.
11. **Which events the library iPad lists:** every event with registration
    open, filtered by the event's existing Visibility setting. *Public* events
    show. *Members only* events show with a "Members only" label, and only a
    member who confirms with the emailed one-time code can sign up. *Committee
    only* events never show.
12. **Member vs. non-member at signup.** A member confirms with the emailed
    one-time code (as in decision 6) and gets the member price. A non-member
    gives name and phone (or email) and pays the non-member price.
13. **One time slot per person per day** is a checkbox on the event. When it is
    on and someone already holds a slot that day, the other slots show "You
    already have a time this day." It applies on the website as well as the
    kiosk. (Built for workshops run as back-to-back one-hour slots, where one
    person would otherwise book every hour.)
14. **Walk-ins** may sign up at the door if there is room, at the same price
    as signing up ahead.
15. **A full event offers the waitlist,** using the existing event waitlist,
    and captures name and phone (or email) so the society can contact them.
16. **Non-members who sign up are kept on the event's signup list** (name,
    phone, email). The signup screen has an unticked "Send me news about
    future classes" box; ticking it adds them to the public mailing list,
    which still asks them to confirm by email. No separate Contacts screen
    for now: kiosk signups move into the single people list when that list
    goes live in the admin.
17. **Payment: QR code and card reader, both.** The iPad can show a QR code
    the person scans to pay on their own phone (card or Apple Pay), or take a
    card on a Stripe reader. Cash and check are recorded as "owes $X" for the
    treasurer, as above. The reader is built and tested against Stripe's
    simulated reader until real hardware is in hand.
18. **Each volunteer has their own PIN.** An admin chooses on the Kiosks
    screen which volunteers get one, and can turn a single PIN off when a
    volunteer leaves. The iPad records which volunteer switched modes or
    checked someone in by hand.
19. **Join or renew shows the website's own join form** inside the app, with
    a QR code to do it on your own phone instead. The membership rules
    (returning-member matching, duplicate flags, renewal links) stay in one
    place. The web view keeps no cookies between visitors and won't leave
    the society's site or Stripe's payment pages. Accepted trade-off: someone
    paying dues by card types the number on the iPad unless they use the QR
    code or pay at the desk.
20. **Library sign-in** follows Feature 2, with members recognised by phone
    number as at event check-in; guests give a name.

---

## Suggested build order

Not phased releases — everything here ships together — but this is the order that avoids building on top of something not yet proven:

**Foundational (build first, everything else depends on it):**
- Kiosk pairing, device tokens, module scoping, the new REST namespace.
- Offline queue + sync with `action_id` idempotency.

**Core workflows (parallelizable once the above exists):**
- Event check-in + walk-in registration + ticket types/custom fields.
- Library sign-in/out.
- Membership join/renew.

**Payment (needs the reader hardware in hand to build against):**
- Stripe Terminal integration, manual-entry fallback, `card_present` payment method plumbing.

**Hardening:**
- Idle timeout / screen-clear, admin PIN exit, device lockdown guidance, privacy/erasure integration for non-member data.
