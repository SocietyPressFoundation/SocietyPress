# Changelog

All notable changes to SocietyPress are recorded here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

SocietyPress uses a single running version shared by the plugin, the parent theme
and every child theme — they are built, released and installed together, so they
carry one number rather than drifting apart. The patch digit increments each
release, without rolling over: 1.1.9, 1.1.10, 1.1.11, and so on. A change in the
first or second digit marks a milestone release, not a technical distinction about
the kind of change involved.

Entries describe user-visible changes only. For the underlying commits, see
[the Git log](https://github.com/SocietyPressFoundation/SocietyPress/commits/main).

The 1.0 and 1.1 development line is archived in
[CHANGELOG-1.x.md](CHANGELOG-1.x.md); the pre-1.0 work in
[CHANGELOG-pre1.md](CHANGELOG-pre1.md).

---

## [1.5.289] — 2027-01-01

### Fixed
- **Couples no longer look like duplicates in the directory.** Two linked joint members used to get a line each, with both names on both lines. Each person now has one line under their own name.

## [1.5.288] — 2026-12-31

### Added
- **See who joined since a date.** The Members screen has a Joined Since box and a Joined column you can sort. Newest members come first.

## [1.5.287] — 2026-12-31

### Added
- **Record Cash or Check.** One form in the Money menu for money that arrives by hand or in the mail, from members and non-members. It can renew a membership as it saves a dues payment, showing the new date first. If the person already promised that check on the website, the form points it out so it isn't counted twice. The day's entries and totals are listed underneath. Every entry gets a reference number, with room for one of your own, and Payment History can be searched by either.
- **Bank Deposits.** Group cash and checks into a deposit and print a slip to take to the bank.

### Fixed
- Searching for a member by first and last name now finds people whose display name is something else, and people who go by a preferred name.
- Volunteers with access to Finances can now open Checks in the Mail. Only site administrators could before.

## [1.5.286] — 2026-12-30

### Added
- **Dates of birth are now encrypted in the database.** Existing dates are converted for you when you update. Birthday lists and birthday emails work as before, because the month and day are kept readable and the year isn't. Going back to an older version means restoring a backup from before the update.
- Profile changes waiting for approval are encrypted too.

### Fixed
- **Member import now accepts small spreadsheets.** A file with fewer than 10 columns used to import nobody and give no reason. If a row in a larger file is cut short, the import now tells you which row it skipped.

## [1.5.285] — 2026-12-30

### Fixed
- The counts beside subjects in the library catalog are darker, so they are easier to read. They also stay readable when you point at a subject.

## [1.5.284] — 2026-12-30

### Added
- **Income categories.** Payments can now be filed under Store Products, Seminar and Classes as well as Dues, Donations, Event Fees and Other. Rename them or add your own under Money → Payment History → Income Categories.
- **Event fees sort themselves.** Choose which category each kind of event counts toward, and its registration fees are filed there, past ones included. Seminars and classes are matched for you to start with.

### Changed
- **Payment History now lists everything you've received in one place:** dues, donations, store orders, event fees and lineage application fees. Each category has its own total, and choosing one shows only its payments. The CSV export matches what's on screen.
- Total Income now includes payments recorded by hand as an event fee or as Other. They were left out before.

### Fixed
- An in-person event payment now keeps the date you marked it paid, so it shows up in the right month.
- The Total Income box on Payment History is readable again: white on navy instead of green on navy.

## [1.5.283] — 2026-12-29

### Fixed
- **Event category labels are readable in any color.** If you pick a pale category color, its label now uses black text instead of white. Your colors stay as you set them.
- Linked pictures on news items now have a name for screen readers. The item's title is used when the picture has no description.

## [1.5.282] — 2026-12-29

### Fixed
- A long society name no longer runs into the menu button on a phone. It wraps onto a second line instead.

## [1.5.281] — 2026-12-29

### Fixed
- **The phone-size calendar now works from a keyboard.** Tab to a day with events, press Enter to see them, and press Escape to go back to the calendar.
- Notice-only events on the calendar are no longer faded, so they are easier to read. They now appear in italics. Tapping one on a phone no longer offers a link that goes nowhere.
- Event names on the calendar stay white when you point at them, and days on the phone calendar no longer overlap.

## [1.5.280] — 2026-12-28

### Fixed
- **Easier to use with a screen reader.** The event filters now say what they are, the calendar reads out as weeks and days, and each row in a records search reads every column, not only the surname. The Events, Directory and News pages now have a main heading.
- **Easier to read.** Small gray, red and green text on the Events page, the times on the calendar, the Postponed and Members badges, and the footer links in the Heritage theme are now darker or lighter as needed to stand out from their background.
- The Privacy Policy page no longer runs off the side of a phone screen.

## [1.5.279] — 2026-12-28

### Fixed
- Opening a Custom HTML box on the Footer & Sidebar screen now shows its contents right away, with the line numbers beside the text. The box used to open blank until you clicked in it, and the text then covered the line numbers.

## [1.5.278] — 2026-12-28

### Fixed
- The title of the Footer & Sidebar screen is no longer hidden behind the admin menu, and it now says Footer & Sidebar.
- Boxes on that screen now say "Click to edit" in the corner. They used to show the public site's "Report a problem" button, which did nothing there.

## [1.5.277] — 2026-12-28

### Changed
- **"Widgets" no longer means two things.** The menu item for the footer and sidebar is now called Footer & Sidebar, and the pieces you add to a page in the page builder are called sections. Only the names changed. Your pages, footer and sidebar stay as they were.
- **Admin Sidebar is now called Backend Admin Sidebar**, so it isn't mistaken for the sidebar visitors see.
- **Footer boxes your theme doesn't use are no longer listed.** The Footer & Sidebar screen used to show Footer Column 1, 2 and 3 on themes that never display them. Anything already in one moves to Inactive Widgets, so nothing is lost.

## [1.5.276] — 2026-12-28

### Added
- **Reply to a form or survey from its Results.** Under "One at a time", press Reply beside someone's answers, type your message and send it. Their answers then show who replied, when and what was said. Anonymous surveys never offer a reply.

### Changed
- **Forms & Surveys starts with one button, Start now.** The next page lets you write questions one at a time or paste in a list, with full instructions on how to lay the list out. The same instructions open in the paste window.
- **Every form and survey has a Move to folder button** once you've made a folder, and shows which folder it's in. An empty folder now tells you how to fill it.

### Fixed
- Pressing Reply in a "someone answered" email now reaches a visitor who typed their email address into the form. Before, it went to the website's own address.

## [1.5.275] — 2026-12-28

### Added
- **You can delete a lineage application.** Use the Delete button on the Lineage Applications list or on the review page. The answers and scans go with it. Approved applications can't be deleted until you change their status.

## [1.5.274] — 2026-12-28

### Added
- **Google Tag Manager.** If your society uses Tag Manager, paste its ID under Settings, Website, in the Google Analytics section. It works alongside Google Analytics, and the privacy policy page mentions it when it's on.

### Fixed
- Pasting a Tag Manager ID into the Google Analytics box no longer stops your visitor counts. Your Analytics ID stays, and a message points you to the right box.

## [1.5.273] — 2026-12-28

### Added
- **You can edit the questions on a lineage application.** Reword a question, make it required or optional, hide it, or add your own. Answers people already gave are kept, even if you hide or remove the question later.
- **Lineage applications are listed in Forms & Surveys**, next to your other forms, with an Edit button and a link to the applications received.

### Changed
- Lineage applications now mark which questions are required, and the last step names each one still missing.

## [1.5.272] — 2026-12-27

### Changed
- **The email about a new lineage application now holds the whole application.** It shows every answer and the payment status, with a private link to each scan. The person who gets it no longer needs a staff login to read it.

## [1.5.271] — 2026-12-25

### Added
- **The member directory can show street addresses.** Turn on "Street address" under Settings → Directory. It is off until you choose it, and members who turned off "Show address" stay hidden.

### Fixed
- **Print Directory now respects "Show address".** It used to print the address of members who had asked to keep it private.

## [1.5.270] — 2026-12-24

### Added
- **Lineage Programs can take a full application online.** On a program, choose "Full application" and anyone can apply, with no account needed. It has a page for each generation back to the ancestor, plus the ancestor's children, an essay and a typed signature.
- People can stop and come back. We email them a private link, and every Save keeps their answers.
- Scans can be added to each generation. Only the applicant and your reviewers can open them.
- The fee can be paid by card, or the applicant can send the application now and mail a check.
- The review screen shows the whole application, with sign-offs for the Registrar, President and Treasurer, a box for the check number, and a copy to print.
- The short form for signed-in members is still there and is still the one a new program starts with.

### Fixed
- A privacy erasure now also covers people who applied to a lineage program without an account, and deletes their scans.

## [1.5.269] — 2026-12-23

### Removed
- **Messages is gone.** Contact forms email the addresses under "Email me when someone answers" again, and nothing sorts or forwards what people write. Any conversations already saved stay in your database, but there is no longer a screen for them.

## [1.5.268] — 2026-12-22

### Changed
- **Newsletters and Email are now two sections in the admin sidebar.** Newsletters holds the newsletter archive and Import Newsletters. Email holds Messages, Send Email, Sent Email, Email Templates and Subscribers. If you arranged the sidebar yourself, your arrangement stays and only this section splits in two. You can still move anything under Settings, Admin Sidebar.

## [1.5.267] — 2026-12-22

### Added
- Reports has a new screen, "Website Visitors". It shows how many people come to your website, a chart by day, your most-viewed pages, where people came from, and whether they used a phone, tablet or computer. Look at the last 7, 30 or 90 days, or 12 months.
- It needs no Google account and no setup, and it works alongside Google Analytics. Counting starts when you update.
- Only totals are kept, never who visited. Administrators and known robots are left out. To stop counting, untick "Count visits to this website" on Site Basics.

## [1.5.266] — 2026-12-22

### Fixed
- The Location tab on the public Library Catalog now searches counties, states and shelf locations as well as the main place name. "Bexar", "Bexar County" and "Bexar, Texas" all find the books filed under that county.
- The Call Number tab now searches shelf locations too, as its hint always said.
- The Keyword tab, the site search and the catalog search in the back end now look through place, publisher, ISBN and LCCN as well. The back-end search also covers media type, how an item was acquired, donor and librarian notes. The public search never looks in donor or librarian notes.
- A comma between search words no longer stops a search from finding anything.

## [1.5.265] — 2026-12-22

### Changed
- The summary boxes above the Library Catalog (Total Items, Collection Value, Media Types, By Media Type, By Acquisition, Recently Added) can now be hidden, moved and closed up. Untick a box under Screen Options to hide it, drag its title bar to move it, or click its title bar to close it up. Each person's choices are their own.
- The boxes step aside while you search or filter the catalog, so your results sit at the top of the page.

## [1.5.264] — 2026-12-22

### Changed
- When you check in an issue of a periodical, the periodical's title now appears above the form and in the "Issue checked in" message.

### Fixed
- The check-in form now suggests the right next issue far more often. It used to stop at an old issue when some were logged by year only, and it repeated the last entry when a whole volume was logged at once, such as "1-4".
- Periodicals tracked by Issue or Edition now show those boxes on the check-in form without any setup.

## [1.5.263] — 2026-12-21

### Changed
- The Property ID box on Site Basics now accepts the whole address of your Google Analytics reports, copied from your browser. Pasting the address is easier than finding the number, and the Settings menu's "Google Analytics" choice then opens exactly the same page.

## [1.5.262] — 2026-12-21

### Changed
- Each day of a multi-day event can now have its own hours. Once you fill in Last Day, the event form lists every day of the event. Each day starts with the event's Start Time and End Time, so you only change the days that are different. A day with both times blank runs all day. This replaces the "The Times Mean" choice from 1.5.260.
- The event page lists each day's hours when they differ. Lists, widgets and emails say "Hours vary by day", and the monthly calendar shows each day's own start time.

## [1.5.261] — 2026-12-21

### Added
- Settings now has a "Google Analytics" menu choice. It opens your society's Google Analytics reports in a new tab, and it appears once a Measurement ID is saved on Site Basics.
- Site Basics has a new optional "Property ID" box under the Measurement ID. With it filled in, the menu choice opens your property's reports directly. Without it, the menu choice opens the Google Analytics home page. The hint under the box says where Google shows the number.

## [1.5.260] — 2026-12-20

### Added
- Events can now run more than one day. Fill in the new "Last Day" box on the event form for a two-day seminar, or for the library closed during renovations. Leave it blank for an ordinary one-day event.
- Once a Last Day is set, you choose what the times mean: "starts on the first day, ends on the last day" (closed from Friday at 5 PM until Monday at 9 AM), or "the same hours every day" (9 AM to 4 PM each day).
- A multi-day event shows on every day it covers in the monthly calendar, and stays in upcoming-event lists and widgets until its last day has passed.
- The event page, events list, admin list, registration emails and calendar subscriptions all show the full run of days. Events imported from another calendar keep their multi-day span, and repeating multi-day events repeat with the same length.

## [1.5.259] — 2026-12-20

### Fixed
- On My Account, "5 other members are researching similar surnames" is now a link. It opens the Surname Research page already searched for that surname, so you see who those members are and can message them with the Contact button. If your site has no Surname Research page, the line stays plain text.
- That count now follows the same rules as the Surname Research page (alternate spellings, sound-alike matches, and the setting for lapsed members), so the number matches what the page shows.

## [1.5.258] — 2026-12-20

### Fixed
- Messages now finds the sender's name and email on contact forms that ask for them in plain text boxes ("Your Name", "Your Email Address") instead of a contact question. Before this, those senders got no "we received your message" email and replies had no address to go to.

## [1.5.257] — 2026-12-20

**Messages: your contact form becomes an inbox the whole team can see.** Until now, a contact form emailed one volunteer, and nobody else could tell whether a message was answered, by whom, or what was said.

- Tick **Send to Messages** on your contact form. Each message becomes a conversation under **Newsletters & Email → Messages**.
- The person who wrote in gets an email right away saying their message arrived.
- Messages go to the right volunteer by topic, and can be handed to someone else.
- Replies are written on the website, sent from the society's address, and kept. When the person writes back, their answer is filed under the same conversation.
- Research questions are spotted by words like "research" and "need help" and sent to your research volunteers, who can mark them answered without an account.
- Anything left unanswered gets a reminder, then goes to the person you choose.
- Contact form notices no longer say "Someone has answered", which read as though somebody had replied. They now say who sent the form and that nobody has replied yet.

## [1.5.256] — 2026-12-20

**Every PDF gets a preview picture, on any web host.** WordPress shows a picture of a PDF's first page only when the web server has an add-on called Imagick, and many hosts don't. Without it, every PDF in the Media Library was a plain document icon and newsletter covers had to be made by hand.

- Where the server can't make the picture, your own web browser now draws the first page and saves it to the site. You don't have to do anything.
- New uploads get their picture as soon as the upload finishes. PDFs uploaded earlier fill in a few at a time as people use the admin screens.
- Newsletter covers now work without Imagick too.
- This uses PDF.js, Mozilla's free PDF reader (Apache License 2.0). It's the one outside library SocietyPress includes, and it loads only when there's a PDF to draw.

## [1.5.255] — 2026-12-20

**Bounced email is noticed.** When an address stops working, the "delivery failed" notice used to land in a mailbox where nobody could tell whose record it was. SocietyPress can now read those notices once an hour.

- Set it up under **Send Email → Bounced email**: the mailbox your email comes from, its password and the mail server. **Save and check now** tests it straight away.
- A member whose address bounced appears under **Needs Attention → Email bounced**, and their record shows the date and the mail server's reason.
- The flag clears by itself when the address is corrected.
- Temporary problems, such as a full mailbox, are ignored. Nothing in the mailbox is deleted, moved or marked as read.

## [1.5.254] — 2026-12-20

**An incomplete email address gets a clear message.** Saving a member with an address like name@gmail, missing its .com, used to say "First name, last name, and email are required." It now names the address and says what to check, and the browser points it out before the form is sent.

## [1.5.253] — 2026-12-20

**Shared email addresses are handled for you.** When two members share an address, the second account is stored with a hidden tag. Volunteers no longer see it, and nobody has to work around it.

- Screens, lists, exports and all outgoing mail show the normal address.
- Entering an address another member uses asks whether they share it. Tick the box and save.
- The import summary lists everyone who shares an address.
- The first person signs in with the address. The others sign in with a username made from their name. Password reset emails say whose account they are for and list the other usernames.
- When the first person changes address or leaves, the next person gets the plain address.
- Two new Needs Attention checks: **Possible duplicate (preferred name)** and **Email almost matches a relative's**. A new list, **Shares an email address**, shows everyone at a shared inbox.
- A re-import no longer adds the second person at a shared address all over again.
- Saving a member with an address WordPress refuses now says so, instead of quietly keeping the old one.
- Updates run once and no longer rebuild every table, so the site stays fast while a new version installs.

## [1.5.252] — 2026-12-20

**Shared inboxes get one copy.** When two members share an email address, Send Email now sends one copy that greets them both: "Dear Jo and John".

- The recipient count shows the number of emails that will go out.
- If one of them has opted out, the other still gets the email.
- A message with personal details, such as an expiration date, still goes to each person separately.
- Both member records stay as they are.

## [1.5.251] — 2026-12-19

**Adding a booking by hand does more.** "Add Walk-in" on an event is now "Add a Booking", for people who phone, write or turn up at the door.

- Events with time slots require a time, so the website stops offering that place.
- You get a warning when a time or the event is full, and can add the person anyway.
- The booking records the price, and whether they have paid, will pay at the event, or owe nothing.

**Mark in-person payments as paid.** The sign-up list has a "Mark paid" button next to anyone who still owes at the door.

## [1.5.250] — 2026-12-19

**Log every attempt to reach a member.** Each member record has a Contact Log: how you contacted them, the date, the result and who did it. The Members list shows how many times someone has been contacted and when you last tried.

**Log a whole mailing at once.** Check the members you wrote to, choose "Log a contact" under Bulk actions, and every one of them gets the entry.

**List non-active members by how often you have tried.** The Members list's first menu can show those not contacted since they expired, contacted once or twice, or contacted three or more times.

## [1.5.249] — 2026-12-19

**A Needs Attention list for member records.** The Members list's first menu can now show records with something missing or wrong: no expiration date, not active but not yet expired, deceased but still active, a malformed email address, no email address or phone number, or the same name as another member. "Needs Attention (any reason)" lists them all and says what is wrong with each. The dashboard tells you when there are any.

**List non-active members by how long ago they expired.** The same menu has choices from under 3 months to 36 or more. Deceased members are left out, so the list is ready for contacting people.

## [1.5.248] — 2026-12-19

**Malformed email addresses are skipped.** Blast emails and renewal notices already left out members with no address. They now leave out addresses that can't work, such as "name@gmail" or "name@@example.org", and the recipient count matches.

**Every other email gets the same check.** If one of several addresses is bad, the rest still get the email. If none is usable, the email isn't sent, and the email log says why. The address stays on the member's record so you can correct it.

## [1.5.247] — 2026-12-19

**List non-active members who have no email address.** The Members list's first menu now has "No Email (non-active members)", next to the choices for active members and all records. It covers everyone who isn't active or in the grace period: expired, lapsed, pending, inactive and deceased.

## [1.5.246] — 2026-12-19

**The no-email filter moved into the Members list's first menu.** Pick "No Email (active members)" or "No Email (all records)" and click Filter. It replaces the checkbox added in 1.5.244.

**Page numbers stay above the list.** On a narrower window, the page numbers slid down beside the Members list and squeezed it. The list now keeps its full width. Other lists with filters get the same fix.

## [1.5.245] — 2026-12-19

**Choose how people pay for each event.** Every event now has three checkboxes: by card online, in person when the event begins, and by mailed check. Check only the card box to require payment in advance. New events start with card and in person checked.

**Mailed checks are off unless you turn them on.** Until now, every paid event offered a mailed check. After you update, no event does until you check the box on it, and that includes events you have already posted. To keep taking mailed checks for an event, open it and check "By mailed check".

**The choices are enforced.** A sign-up that uses a way of paying you didn't check is turned away, even if the person had an old copy of the page open.

Event imports have a matching "Accept Mailed Checks" column.

**Event exports include capacity and prices again.** Those columns came out blank. The export now has the capacity, both prices and the payment choices.

## [1.5.244] — 2026-12-19

**Find members who have no email address.** The Members list has a new checkbox, "Only members without an email address". It works together with the other filters, so you can list active members with no email and print them for a mailing or a phone call.

## [1.5.243] — 2026-12-19

**Instructors get their class list automatically.** Before a class that takes online registration, the instructor is emailed everyone signed up, with phone numbers, email addresses, party members, time slots and anything still owed. The waitlist is at the bottom. If nobody signed up, the email says so.

**Each instructor chooses how and when.** The morning of the class at 7, the evening before at 6, or both. A link in every email opens their own settings page, with no login needed. You can change the same choices on the instructor's profile under Events → Speakers.

**Lists by text message, if your site sends texts.** Once Twilio is set up on the Security screen, instructors can also ask for a text with the names. Phone numbers and email addresses are left out of texts.

Lists go to anyone assigned as Instructor, and to Speakers at the kinds of events you've marked as needing an instructor under Events → Categories. Email is on to start with for every instructor who has an address on file. Change the wording under Email Templates → Class List for Instructors.

## [1.5.242] — 2026-12-19

**Card sign-ups are confirmed only when the payment goes through.** Before, someone who opened the card page for a paid event and left without paying still showed as confirmed, kept the seat, and couldn't sign up again. Now the seat is held for about 30 minutes while they pay. If they back out or run out of time, the seat is released, the waitlist moves up, and they can try again.

**Payments count even if the person never returns to your site.** If they close the browser after paying, the sign-up is still confirmed and their confirmation email still goes out.

**Cancelling a sign-up closes its card page.** If staff cancel someone who is still on the payment page, that person can no longer pay for the cancelled seat.

## [1.5.241] — 2026-12-19

**Know who everyone in a party is.** When someone signs up more than one person for an event, the form now asks for each person's name and a phone number or email. They can tick "Reach them through me" instead. Names and contact details show on the event's registration list and in the CSV export, and privacy requests cover them.

**Adding someone by hand keeps a proper record.** Add Walk-in now lets you pick a member from a list, so the sign-up is tied to their membership record. A guest needs a phone number or an email address, and a party needs everyone's name.

**A reminder when a class has no instructor.** Save a class, workshop or seminar without one and you'll see a reminder with a link to add them. The event still saves. Choose which kinds of events need an instructor under Events → Categories.

**The registration list shows phone numbers.** It only showed email addresses before, and the CSV export left out members' phone numbers.

## [1.5.240] — 2026-12-19

**Mark a class or workshop "Preregistration required".** When online registration is on for an event, there's now a Preregistration required box beneath it. Tick it and the events list and the event's own page show a Preregistration required label, so people know to sign up before they come. You can still add walk-ins yourself. Existing events don't change, copies and repeating events keep the setting, and the events import accepts it as a column.

## [1.5.239] — 2026-12-17

**Members are made inactive instead of deleted.** Each member in the Members list now has a Make inactive link, and it's also in the bulk actions. An inactive member keeps their payments, donations and history, and you can make them active again at any time by changing their status.

**Only administrators can delete a member, one at a time.** Deleting is for someone who was added by mistake or removed from the society. It erases their record, payments, donations and store orders. The bulk Delete action and the Delete All Others button are gone, and a member's login can no longer be deleted from the WordPress Users screen, which used to leave their records behind.

## [1.5.238] — 2026-12-17

**Site search shows resource links again.** Searching the website found matching resource links and said how many there were, but listed none of them. They're listed now.

## [1.5.237] — 2026-12-17

**Email a newsletter issue in one click.** Each issue on the Newsletter Archive screen, and its edit screen, now has an Email this issue link. It starts an email with a short hello and the issue's cover, contents and a Read this issue link, ready to change and send.

## [1.5.236] — 2026-12-17

**Put events, newsletters, new books and new members into an email with a few clicks.** Write an Email has a new Add from your site button. Tick what you want and each item drops in finished, with its picture or date, a short description and a link. Click on a section in the email to move it up or down, or take it out, and change any of the wording you like. Committee-only events are never offered, and neither is anyone who keeps their name out of the directory.

**Copying an old email now brings its files along.** A copied email used to lose the files attached to the original without saying so.

## [1.5.235] — 2026-12-16

**The daily check-in now includes your city and state.** SocietyPress already tells its makers which societies use it. It now adds the city and state from your organization's address, so we can see where they are. The street address is never sent, and if the city can't be read clearly, nothing is. Settings → Privacy shows exactly what your site sends.

## [1.5.234] — 2026-12-16

**Printed library lists show one date instead of two.** Printing from the Library Catalog screen listed both Date Acquired and Date Added, which were usually the same day. The printout now has Date Added only. Date Acquired is still on the catalog screen and in the CSV export.

## [1.5.233] — 2026-12-16

**A list of records that might have a mistake in them.** Reports → Records to Check shows things like a $2,003.00 book that was published in 2003, a payment dated 1970, a member marked lapsed who is paid up, a crowd of members who all joined on the same day, or someone filed under a committee that doesn't exist. Each one says why it's there. Open it to correct it, or choose It's fine to take it off the list. If that record changes and looks wrong again, it comes back. SocietyPress never changes a record on its own.

People see only the records they can already edit, so a treasurer sees payments and a librarian sees books. The Dashboard tells you when there's something to check, and you can set how large a payment or book value has to be before it's listed.

## [1.5.232] — 2026-12-16

**The dates on How We're Doing were a day early.** The date range at the top of the screen could start and end one day before the days it was actually counting. It now shows the right dates.

## [1.5.231] — 2026-12-16

**Dashboard and report numbers corrected.**

- **New members.** Importing someone with no join date used to fill in the day of the import, so longtime members counted as new. The join date now stays blank until you enter one, and importing again never erases a date you typed in.
- **Retention rate.** Membership Reports always showed 0% because members who had renewed were never counted. It now looks at everyone whose membership came due in the period and how many of them renewed.
- **Donations this year.** The Dashboard, Overview, Donations and How We're Doing screens now include gifts recorded with a member's payments, as Payment History already did. The donor count leaves out pledges that haven't been paid.
- **Events this year.** Overview no longer counts next year's events.
- **Lapsed.** The Dashboard now counts everyone who has lapsed, the same people you see when you click the number.
- **Committee members.** Renaming a committee now keeps its members. Before, they stayed under the old name and the committee looked empty. Someone with two roles on a committee is counted once.

## [1.5.230] — 2026-12-16

**List library items by the day they were added.** The Library Catalog screen has a Date Added column you can sort by, and Added from and to boxes that narrow the list to certain days. That makes a ready list of new books for making labels. Printing and exporting use the same dates. Items brought in by an import carry the date of the import.

## [1.5.229] — 2026-12-15

**A stray Firefox error after leaving the Store.** Clicking away before the Store had finished checking the cart left an error in Firefox's developer console. Visitors saw nothing wrong, and the cart itself was not affected.

## [1.5.228] — 2026-12-15

**Members with no email address now say so.** When an import brings in someone without an email, SocietyPress has to give their account a stand-in address. That made-up address used to show on staff screens as if it were real. Now the members list and other staff screens say "No email" or leave it blank, and exports leave it blank. You can also save the rest of their record without typing an address. Email blasts, renewal reminders, newsletters and event emails skip them, so recipient counts only include people who can be reached.

## [1.5.227] — 2026-12-15

**Choose which columns go in your library exports.** Library → Catalog Options has a new section, What goes in your exports. Untick any column you don't want in the CSV and Excel files. Every column is still included until you change it, and nothing is removed from the catalog itself.

## [1.5.226] — 2026-12-15

**Print library search results, or save them as a PDF.** After a search, the public catalog has a Print results link, and the Library Catalog screen has a Print / PDF button. Each opens a plain page with just the list, what was searched for and the date, with no menus, banners or shading to waste ink. It prints every match, not only the page on screen, up to 1,000 items for visitors and 5,000 for staff.

## [1.5.225] — 2026-12-15

**Just the publication year for library items.** Adding a book now asks for its Publication Year and no longer shows month and day boxes, which tempted catalogers to make up a date. An item that already has a month or day still shows all three so it can be corrected. Issues of a periodical still take a full date.

## [1.5.224] — 2026-12-15

**No more System ID in the public catalog.** When a visitor opened a book's details, the last line showed a "System ID". That is the record number from a society's previous catalog software and means nothing to a reader, so it is gone from the public page. The numbers are still stored, still in Export CSV, and still used to avoid duplicates when you import from the old catalog again.

**Guides for the Help Desk and the AI Assistant.** Both features now have a plain-English guide in the documentation, from setting them up to what to check when something looks wrong.

## [1.5.223] — 2026-12-15

**Answer help desk tickets from the command line.** Whoever looks after a society's site over SSH could list tickets there but had to open the website to read or answer one. `wp sp-tickets show`, `reply` and `status` now do that. They follow the same rules as the ticket screen, and the person who filed the ticket gets the same email.

## [1.5.222] — 2026-12-14

**Email people, organizations, or both.** On the Send Email screen you can now choose who an email goes to: "People and organizations" (the default, which works as before), "People only" or "Organizations only". Libraries and other societies that hold memberships can be left off a picnic invitation, or sent a dues notice on their own. The choice works with All members, Renewal due, Recently joined and Birthday month, and you can combine it with the tier limit.

## [1.5.221] — 2026-12-14

**No more stray comments beside the news.** Every WordPress site starts with five widgets in its sidebar: Search, Recent Posts, Recent Comments, Archives and Categories. On a society site they showed up next to every news item, and Recent Comments listed comments from unrelated posts. SocietyPress now removes those five starter widgets once, on new and existing sites. It only removes widgets nobody has changed, so anything a society added or edited stays.

## [1.5.220] — 2026-12-14

**Find and sort books by accession number.** The library's volunteer book list now has an Accession # column. Click its heading to sort by it, or type an accession number in the search box to find the book. Plain numbers sort in number order (9 before 10), and prefixed ones like EB9 and EB12 come after them in the same order. Export CSV follows the same search, so a run of new accession numbers can go straight out for book labels.

## [1.5.219] — 2026-12-14

**Search the library by place.** The public catalog has a new Location tab after Subject, and a Location dropdown takes the place of the Sources dropdown. Most people never cared whether a book was a gift or a purchase, but they do want to know whether it covers Texas or Germany. Keyword searches now look at a book's location too. Popular Subjects are listed in ABC order, and "Clear all" is bigger and bold so nobody leaves an old search running by mistake.

**eBook numbers like "EB1234" now save.** The Accession Number box on a book's edit screen took digits only, so letter prefixes were lost. It now takes any mix of letters and numbers, and so does the catalog import.

**Saving a book takes you back to your list.** After you save a book, you land on the list you came from, with your search still in place. You no longer have to click the browser's back button several times or search again. Deleting a book also keeps your search, and the volunteer list's "Filter" button now reads "Search".

## [1.5.218] — 2026-12-11

**"Powered by SocietyPress" in every footer, with an off switch.** All six themes now show the same small credit line beside the copyright notice, the same size as that notice, with SocietyPress in bold and linking to societypress.net. Before, three themes showed it with no way to turn it off and three didn't show it at all. A society can now untick it under Settings → Website → Footer Credit. Sites set up before this change show it until someone unticks it.

## [1.5.217] — 2026-12-08

**No more look-alike library locations.** A double space inside a Physical Location in an import file (say "NORTH  CAROLINA") no longer creates a second entry that looks just like "NORTH CAROLINA" in the location list.

## [1.5.216] — 2026-12-07

**Form emails name the person who wrote in.** When someone who isn't signed in fills out a form with a Contact details box, the "New answer" email now opens with the name they typed ("Jane Smith has answered.") instead of "Someone has answered." Anonymous surveys still never name anyone.

## [1.5.215] — 2026-12-07

**Phone menu puts the account links first.** My Account, Admin and Log Out now sit at the top of the opened phone menu instead of below a long list of pages.

**Edit Committee lists who is on the committee.** A new Current Members table shows everyone on it, lets you type each person's position (Editor, Proofreader…), and has a Remove box.

**Committees can show their whole team publicly.** Tick "List every member and their position on the public roster" on a committee, and the committees list shows each member and position under it, not just the chair.

**Joint members are picked by name.** The bare Household ID box on a member's record is now a Joint Member picker: choose the person they share a membership with, and both records are linked, with a link to open the other one. The directory lists a linked pair together ("Smith, Jane & John").

## [1.5.214] — 2026-12-07

**Fixed:** switching "What kind of thing is this?" on the Ask for Help form no longer wipes what you had already typed — answers carry over to the new set of questions.

**Fixed:** on a phone, the "Report a problem" button no longer covers the bottom of the open menu, where My Account and Log Out sit. It hides while the menu is open.

## [1.5.213] — 2026-12-05

**Join page hides "Already a member? Renew here" outside renewal season.** With an annual membership year, the box now shows only from the day renewal opens (Settings → Membership → Renewal Opens) until the grace period after the year ends. Rolling and lifetime memberships still always show it.

## [1.5.212] — 2026-12-05

**Fixed:** the login screen's "contact the Membership Chair" line pointed at the general Contact Email. It now uses the Membership Contact Email (Settings → Membership), falling back to the Contact Email when that's blank.

## [1.5.211] — 2026-12-05

**Email templates show where replies go.** The merge tag list on the email templates screen now shows the actual address each email tag becomes. `{{admin_email}}` is labeled "Contact Email" with the address from Settings → Organization.

**New `{{membership_email}}` tag.** Puts the Membership Contact Email (Settings → Membership) into member emails, falling back to the Contact Email when it's blank.

**Fixed:** a blank Contact Email made `{{admin_email}}` print nothing. It now falls back to the WordPress admin address.

## [1.5.210] — 2026-12-04

**Vacant positions.** When an officer resigns, pick **— Vacant —** in the Member list on Leadership instead of deleting the seat. The position stays on the public Leadership page with "Vacant" where the name goes, until someone is appointed. Committee chairs on Governance → Committees have the same choice; "— None —" still means the committee has no chair position at all.

## [1.5.209] — 2026-12-01

**Two-step login.** Under Settings → Security a society can require it for everyone who can open the SocietyPress admin, and any member can turn it on for themselves from My Account. After the password, a person types a 6-digit code from an authenticator app (the QR code is drawn on the society's own server) or, once the society connects a Twilio account, from a text message. Everyone gets ten single-use backup codes, can trust a computer for 30 days, and can be reset by an administrator from the member's edit screen. Accounts that use it can't sign in through XML-RPC or application passwords, which would skip the second step.

**Breached-password check.** New passwords that appear in known data breaches are refused on My Account, password resets, first-time setup for imported members, the admin's user screens, and the installer's first administrator. Only the first five characters of a scrambled fingerprint leave the site.

**Show and Hide buttons** on My Account's password fields.

Every sentence members read on the two-step screens, the sign-in text message, and the breached-password message can be reworded under Settings → Security.

---

## [1.5.208] — 2026-12-01

**Send Acknowledgment Email no longer deletes a donation.** On the Donations list, clicking Send Acknowledgment Email deleted the donation at the top of the list instead of sending anything. The top row's Delete button also skipped its "are you sure?" question. Both buttons now do what they say.

**Payment History counts donations.** The Donations box and Total Income on Payment History left out every gift given through the donate form or recorded under Money → Donations, so the Donations box could read $0 while the Donations list showed thousands. Both now include them. In-kind gifts stay out, since they aren't money in the bank.

## [1.5.207] — 2026-12-01

**Refunds and card disputes now reach your books.** Money that goes back to a card holder used to stay in SocietyPress's totals unless someone noticed and fixed it by hand. Now:

- **Refunds made on the Stripe website** show up in Payment History or Donations as a minus line against the original payment, so the totals come out right. Partial refunds are handled too. Store orders and event registrations that are refunded in full are marked refunded. The treasurer gets an email each time. If the refund was for dues, the member's membership is left alone, and a note on their record asks whether it should change.
- **You can refund from SocietyPress.** Payment History has a Refund button on online card payments, and each online donation has a "Refund this donation" section on its Edit screen. Both refund the full amount unless you change it.
- **Card disputes** (when a card holder tells their bank they don't recognize a charge) mark the payment "Disputed". The treasurer gets an email with the deadline to respond and a link to the dispute in Stripe. If the bank sides with the card holder, the money is recorded as refunded. If it sides with you, the flag clears.

To turn this on, add three events to your Stripe webhook: charge.refunded, charge.dispute.created and charge.dispute.closed. Settings → Payments lists every event the webhook needs.

## [1.5.206] — 2026-11-30

**Member photos that match no one go into an album.** In Move from EasyNetSites, pictures in the photo zip that no member record names, such as former members or misspelled file names, used to sit unseen in a folder. They now go into a members-only album, "Photos from EasyNetSites that matched no member", captioned with their file name. A volunteer can look through them there, put a name to a face, or delete them. Uploading the same zip again doesn't add them twice.

---

## [1.5.205] — 2026-11-30

**Move from EasyNetSites: clearer messages.**
- When the member file names photos that haven't been uploaded yet, the message now links to the Member photos step. It used to name a folder on the web server.
- Uploading the same photo zip twice now says those members already had their photo, instead of announcing them again.
- Each step now shows what's already on the site, such as "So far: 22 members brought over from EasyNetSites", so a step you've already done no longer looks untouched when you come back to it.

---

## [1.5.204] — 2026-11-30

### Added
- **Move from EasyNetSites** — one screen that walks a society through
  bringing everything across: members, member photos, pages and menu, events,
  library, links, newsletters, photo galleries, records, committees,
  volunteers and openings. Each step can be done, skipped or revisited, and
  the screen remembers where you stopped.
- Member photos can now be uploaded as a single zip file, with no FTP needed.
  Each photo is matched to its member by the file name in the member export.

### Changed
- An import no longer replaces a photo a member already has here.

## [1.5.203] — 2026-11-30

### Changed
- Every import can now be run again safely. Events already on the calendar
  (same title and date) are skipped. Library items without a catalog number
  are matched on title and author. Gallery photos fetched before aren't
  downloaded again or added to an album twice. Volunteer roles, committees
  and openings that already exist only have their empty fields filled in;
  nothing already on the site is overwritten.

## [1.5.202] — 2026-11-30

### Changed
- Importing members again now checks each field on its own. Anything changed
  in SocietyPress after your export is kept; every other field updates from
  the file. An export older than the one already imported changes nothing.
  The results list each member whose fields were kept.
- The "complete export" option on the member import now only decides whether
  blank cells clear a field. It no longer replaces whole records.

## [1.5.201] — 2026-11-29

### Added
- Kiosks: "Join or renew" on the iPad shows your website's own join form,
  with a QR code to do it on your phone instead.

## [1.5.200] — 2026-11-29

### Added
- Library → **Visitor Log**. People sign in and out at the library iPad:
  members by typing their phone number, guests by name. Each visit records
  why they came (the reasons are yours to edit). A member who signs in to
  volunteer gets their hours logged automatically when they sign out.
  Visits left open overnight are closed for you, with no length of stay
  made up.

### Fixed
- Event signup: a member's phone number given at signup is now saved to
  their membership record. Since 1.5.194 it was silently dropped.

## [1.5.199] — 2026-11-29

### Added
- Kiosks: take cards on a Stripe card reader next to the iPad. A volunteer
  connects the reader from the volunteer screen; people tap, insert or
  swipe, and the site checks with Stripe before marking them paid. The
  reader's Stripe "location" is made from the address under Settings →
  Organization, so nobody has to visit Stripe to set it up.

## [1.5.198] — 2026-11-29

### Changed
- Stripe's payment pages (events, kiosk QR code, donations, dues and the
  rest) no longer offer Link or the Klarna and bank offers that come with
  it. People pay by card, Apple Pay or Google Pay.

## [1.5.197] — 2026-11-29

### Added
- Kiosks: pay by card with your own phone. When a class has a fee, the
  iPad can show a QR code; the person scans it, pays on their phone (card,
  Apple Pay or Google Pay), and the iPad sees the payment go through on
  its own. "Pay another way" switches to cash or check at the desk.

### Changed
- Event payments by card are confirmed by asking Stripe directly, so a
  payment counts even if the payer's phone never returns to the website.

## [1.5.196] — 2026-11-29

### Added
- Kiosks: a "Change jobs" button on each iPad, so you can give an iPad a
  new job, or change its screen-clearing time, without pairing it again.

## [1.5.195] — 2026-11-29

### Added
- Kiosks: a **Check-in schedule**. Pick an iPad and an event, or every
  repeat of an event, and on the day the iPad switches itself to check-in
  30 minutes before the start and back when it ends.
- Kiosks: **Volunteer PINs**. Give a person their own 4-digit PIN. It opens
  the volunteer screen on any iPad, where they can switch modes or check
  someone in by name. Give a new PIN or turn one off at any time, and the
  site records who did what.
- Kiosks: a new job, "Sign up for classes and events."
- Behind the scenes, the connections the iPad app uses: the list of events
  open for sign-up (Committee only events never appear; Members only events
  need the emailed code), sign-up with the waitlist when full, check-in by
  phone number or email, and the volunteer screen. Five wrong PINs lock an
  iPad's volunteer screen for 15 minutes.
- Ticking "Send me news" on the iPad adds the person to the public mailing
  list, which still asks them to confirm by email first.

## [1.5.194] — 2026-11-29

### Changed
- Event signup now asks for a phone number, because check-in at the door
  will be by phone number. Anyone without one ticks "I don't have a phone
  number." Guests still give an email for their confirmation. A member with
  no phone on file is asked once at signup, and the number is saved to their
  membership record.

## [1.5.193] — 2026-11-29

### Added
- Events → Time Slots: a new "One per person" checkbox. When it's on, each
  person may sign up for only one time slot at that event, so one person
  can't book every hour of a run of one-on-one sessions. Someone who already
  has a time sees it listed with a note instead of the slot picker, and the
  site refuses a second slot even if they try another way. Guests are matched
  by email or phone number. The setting copies to repeating events and can
  be set on import.

## [1.5.192] — 2026-11-28

### Fixed
- Settings → Site Basics: saving no longer blanks the time format on a new
  site. WordPress's own default time format wasn't one of the choices, so
  nothing was selected and the first save erased it, and times disappeared
  across the site. Whatever date and time format is set now always shows
  as a choice, already selected.
- Settings → Site Basics: a timezone not on the list is kept on save instead
  of silently changing to the first one on the list.
- Settings → Organization: pressing Enter in a box now saves. It used to send
  a test email and discard what you had typed.

## [1.5.191] — 2026-11-28

### Fixed
- Opening Settings → Features without pressing Save no longer switches off
  features added in an update. Help Desk, the AI Assistant and News could
  disappear from a site just because someone looked at that screen.
- Dashboard: the Dues This Year figure now opens Payment History showing
  this year's dues. It used to open a page that doesn't exist.
- The admin search box now takes Organization settings (name, address,
  phone, email) to the Organization screen instead of a "not allowed"
  page.

## [1.5.190] — 2026-11-28

### Changed
- Admin screens no longer hold the whole page in memory before sending it.
  That was a stopgap for screens that saved while they were being drawn;
  every screen now saves first, so the stopgap is gone. The old Settings
  address (`page=sp-settings`) still takes you to Settings → Website.

## [1.5.189] — 2026-11-27

### Fixed
- Help Desk: an attachment that couldn't be added (too large, the wrong kind
  of file, or one too many) used to vanish without a word while the ticket
  said "Sent." The ticket now lists each file that wasn't attached and why.
- Help Desk: a reply whose only attachment was refused no longer posts an
  empty message or emails anyone about it.

### Changed
- Help Desk: attachments can now be up to 20 MB each (was 5 MB), so an
  original photo straight from a phone fits.

## [1.5.188] — 2026-11-27

### Fixed
- Settings → Payments: the Show button beside the Webhook Signing Secret now
  reveals the secret.
- Deleting a meeting record, a committee or a store product now asks
  "Are you sure?" first. Before, the confirmation was skipped and the item was
  deleted on the first click.

## [1.5.187] — 2026-11-26

### Added
- Kiosks (Settings → Kiosks): the first part of the iPad kiosk. An
  administrator adds an iPad, picks its jobs (event check-in, library sign-in,
  join or renew), says whether a volunteer stands with it and how soon it
  clears the screen, and gets a 6-digit pairing code that works once and lasts
  10 minutes. The iPad app trades the code for its own pass. Removing an iPad,
  or giving it a new code, stops the old pass at once. What each iPad may do is
  checked on the website, not just in the app.

## [1.5.186] — 2026-11-26

### Fixed
- Copying the same backup to Google Drive twice now replaces the earlier copy
  instead of keeping both, so a repeat never uses up one of the kept slots.

## [1.5.185] — 2026-11-26

### Added
- Copy backups to Google Drive. On the Export & Backup page, a volunteer
  connects the society's Google account once; after that every backup is also
  copied into a "SocietyPress backups" folder in that Drive, keeping as many
  copies as "Keep this many". SocietyPress can only see the files it puts
  there. If a copy fails, the backup on the server is untouched and an email
  says why. Sign-in goes through a small helper on societypress.net that holds
  Google's app secret; backup files go straight from the site to Google.

## [1.5.184] — 2026-11-26

### Fixed
- Changes to colors, fonts, menu size and other SocietyPress settings now show
  on the site right away. Saving a setting, or switching themes, clears the page
  cache (LiteSpeed, WP Rocket, W3 Total Cache, WP Super Cache), which kept
  serving the old look before.

## [1.5.183] — 2026-11-25

### Fixed
- Saving a committee now takes you to that committee's own page, so
  reloading the page no longer saves it a second time or creates a copy.

## [1.5.182] — 2026-11-25

### Fixed
- When the society's name has never been filled in under Settings, the site
  now uses the site title instead of leaving a blank. This covers the login
  page, the home page headline, emails and their `{{organization_name}}` tag,
  and printed pages that show the society's name.

## [1.5.181] — 2026-11-25

### Fixed
- Hourly limits (AI Assistant questions, the join, renewal and contact forms)
  now reset an hour after they start on ordinary web hosting. Before, steady
  use kept pushing the reset back, so people could be locked out long after
  the hour was up.
- **Tools → Export Personal Data** now includes the Help Desk tickets a person
  filed and the replies they wrote. **Erase Personal Data** now removes the
  person from those tickets and keeps the tickets as a record of the fault.

## [1.5.180] — 2026-11-25

### Changed
- **Send to SocietyPress** now proves a report really comes from your site.
  Each site keeps its own private key, and societypress.net checks it with
  your site before accepting a report, so nobody else can send reports in
  your society's name. Your site must be reachable from the internet for the
  button to work.

## [1.5.179] — 2026-11-25

### Fixed
- The AI Assistant now names the right page and links to it when the answer is
  on one of the site's regular pages. Before, it gave a blank name and the home
  page link.
- Links in AI Assistant answers now show as clickable words instead of raw
  `[text](link)` code.
- The AI Assistant uses the site name when the society's name was never filled
  in, and no longer says it is switched off on sites that saved Features before
  it arrived.
- Pasting a list of names into a committee you just created no longer loses
  the list, and saving that new committee a second time no longer makes a
  duplicate.
- A problem report filed from a page with a very long address is no longer
  thrown away.

## [1.5.178] — 2026-11-25

### Fixed
- The AI Assistant no longer offers a meeting that has already happened, or a
  postponed one, as the next meeting. Events found by its site search are now
  marked as past or postponed.

## [1.5.177] — 2026-11-25

### Fixed
- The AI Assistant no longer announces a postponed meeting as if it were still
  on. Only scheduled events are given to it.
- Questions about short surnames such as Lee, Cox or Poe now search the
  catalog. Names in a question are searched first.
- When more records match than the assistant is shown, it is now told so, and
  no longer says that the few it saw are all the society has.
- Setting "Show the assistant to" to nobody hides the bubble but keeps the
  `[societypress_ai_assistant]` shortcode working, as the settings screen says.
- The assistant on an "Ask us" page now always has its styling and buttons,
  even when another plugin reads the page content first.
- Old conversations are cleared on the right day for the society's time zone.
- The usage summary says "questions asked", since it counts failures too.
- Admin pages no longer write to the database on every click to remember the
  assistant's list of screens.
- Corrected the "How hard it thinks" help text.

## [1.5.176] — 2026-11-24

- **AI Assistant** (new module). Two helpers, both answering only from what is
  on your own site:
  - **Ask the Society**, a chat button on the public site. It answers the
    questions people email officers about (the next meeting, what membership
    costs, whether the library has a book) from your calendar, membership
    levels, library catalog, newsletters and pages. When it does not know, it
    says so and gives your contact details instead of guessing. It never sees
    the member directory or anything members-only that the visitor could not
    see themselves.
  - **Ask SocietyPress**, for volunteers: step-by-step answers to "how do I…"
    questions, based on which features are switched on and which screens that
    person can open.
- Your society supplies its own Anthropic API key under Settings → AI
  Assistant, or puts it in `wp-config.php`. Nothing appears until a key is
  added. Claude Haiku 5.5 is the default model, at roughly a fiftieth of a cent
  per question. Each visitor has an hourly limit and the whole site a daily one, and the
  settings screen shows the last month's cost and the questions people asked.
  Questions are covered by the privacy export and erase tools.

## [1.5.175] — 2026-11-24

- **Report a Problem** is now always within reach for the people who look
  after the site. It sits in the admin sidebar beside View Site and Log Out,
  and as a small button in the bottom-left corner of the public site (seen
  only by them, and only when the toolbar is hidden). It opens Ask for Help
  with the page you were on already filled in. The ticket also records the
  page address, the browser window and screen size, and which modules are
  switched on, so nobody has to describe them.
- **Send to SocietyPress**: on a Help Desk ticket, whoever looks after the
  site can send a fault to the SocietyPress team in one click. It sends the
  title, the description, the page address and the technical details, never
  the name or email of the person who reported it, and no attachments.

## [1.5.174] — 2026-11-24

- Groups and committees can take a whole list of names at once. On a group's
  or committee's screen, **Add a List of Names** takes names typed or pasted
  one per line — "Mary Smith", "Smith, Mary", or an email address. A check
  screen then shows who was found, any name shared by more than one member
  (pick the right one, or skip it), and any name that matched nobody, before
  anyone is added. Only active members are matched. On a committee, everyone
  on the list gets the same role, "Member" unless you change it.

## [1.5.173] — 2026-11-23

- At checkout the card form is three labeled boxes (card number, expiration
  date, security code), and the badge for the card being typed (Visa,
  Mastercard, AMEX or Discover) lights up as the number is entered. The ZIP
  code is taken from the address above rather than asked for twice.
  Stripe's "Link" button no longer appears inside the card number box.

## [1.5.172] — 2026-11-23

- Google Pay is offered at checkout only in a browser that can use it.
  Apple Pay is still always listed, with a note where it can't be used.

## [1.5.171] — 2026-11-23

- The checkout step is redesigned: a "Contact & Mailing Details" card and a
  "Payment method" card with tabs (Credit Card, Apple Pay, Google Pay,
  Mailed Check), beside an Order Summary listing each item, shipping, tax and
  the total. On a phone the summary sits on top and folds open with a tap.
  The Pay button shows the amount, the card tab shows the cards accepted, and
  the check tab shows who to make the check payable to and where to mail it.
  Colors and fonts come from the site's theme.
- Each way to pay at checkout has an icon above its name.
- The card form no longer shows a second row of choices (Stripe's Link,
  with its own Bank and Klarna tabs) under the payment buttons.
- The cart step reads "Your Cart"; the page's own title ("Check Out")
  shows once the buyer moves on to pay.
- Apple Pay and Google Pay are always listed. Where the device or browser
  can't use one, choosing it says so in plain words and suggests another way
  to pay, instead of the button being missing.

## [1.5.170] — 2026-11-23

- Fixed: email from the site could arrive marked "via" the web host's server
  name (such as dal205.arandomserver.com), or in spam. Its hidden sender was
  the hosting account's own server address, and when no "from" address was
  set it claimed to be from the WordPress admin's (often a personal Gmail).
  The hidden sender now matches the From address, and email always goes out
  from an address at the website's own domain:
  the one in Settings → Email if it is at that domain, otherwise
  noreply@ the domain. Replies go to the reply-to address in Settings, so
  they still reach a person. Blast Email's own sender works the same way.

## [1.5.169] — 2026-11-23

- Checkout shows every way to pay side by side in one row: Amex / Mastercard /
  Visa, Apple Pay, Google Pay, PayPal and By Mailed Check. Apple Pay and Google
  Pay appear only on a device that can use them. Picking one shows just that
  way's form.
- The website registers itself with the society's Stripe account the first
  time checkout is shown, so Apple Pay and Google Pay work without a trip to
  the Stripe dashboard. This also happens after switching to new Stripe keys.
- Fixed: card checkout by a visitor who wasn't logged in was refused by
  Stripe ("Invalid email address"). The receipt now goes to the email typed
  at checkout.

## [1.5.168] — 2026-11-23

- The store's checkout now asks "Choose your payment method", with each way
  to pay (card, PayPal or Venmo, mailed check) under a bold title instead of
  small grey capitals that were easy to read past.
- New sites name the cart page "Check Out". Its address stays /cart/.
- The cart icon no longer appears in the footer's Quick Links when the footer
  repeats the main menu.

## [1.5.167] — 2026-11-23

- Blast Email's last check before sending is now a plain question naming who
  gets it: "Send this email now to Board of Directors (9), Committee Chairs
  (6)? Once it is sent, it cannot be called back."

## [1.5.166] — 2026-11-23

- **Ask a question only after a certain answer.** In Forms & Surveys, a
  question's box now has "Ask this question": always, or only when someone
  gives one of the answers you tick to an earlier multiple-choice, checkbox,
  drop down menu or picture question. The question appears on the page the
  moment that answer is given. Until then it is skipped, never required, and
  left out of that person's answers. A section whose questions are all
  skipped is passed over.
- Results count each question against the people who were asked it, and a
  person's answers no longer list questions they were never asked.
- Deleting a question, a section or an answer choice that other questions
  depend on now says which ones, and those questions go back to being asked
  of everyone. Rewording an answer keeps the questions that depend on it.
- Fixed: an answer choice containing an apostrophe, such as "Don't know",
  was dropped when someone picked it.

## [1.5.165] — 2026-11-23

- **The new Forms & Surveys replaces the old Forms and Surveys tools.** One
  menu item, Forms & Surveys, now builds both, puts them on your website,
  emails them to members and adds up the answers. The old Forms and Surveys
  screens are gone. Their saved forms and answers are left in your database,
  untouched, but no longer shown. A page that still points at an old form
  shows nothing to visitors and tells your volunteers to make it again in
  Forms & Surveys.
- The page builder's **Form** box is now **Form or survey** and offers
  everything made in Forms & Surveys.
- A form placed on another page (such as Contact Us) returns people to that
  page after they send it. Deleting a form never deletes a page you built
  yourself.
- The dashboard's "new form messages" count now covers Forms & Surveys.
  Opening a form's Results marks its messages as read.
- Privacy export and erase now cover answers given in Forms & Surveys.
  Anonymous answers can't be traced to anyone, so they aren't included.
- Known gap: the old Surveys tool could show a question only when an earlier
  answer matched. The new builder doesn't do that yet.

## [1.5.164] — 2026-11-23

- **Forms & Surveys builder (still hidden while in progress): Results.** A
  Results step shows how many have answered ("48 of 212 members, 23%") and:
  - **Summary:** a bar and percentage for every choice, averages and a
    breakdown for star ratings and number scales, grids as a table, rankings
    in average order, and written answers listed (first ten, then "Show more").
  - **Compare groups:** split everyone by their answer to one question, such as
    age group, and see how each group answered the rest.
  - **One at a time:** each set of answers in full, with a Delete button for
    spam or a test entry.
  - **Printable version** for board meetings, and **Download as a
    spreadsheet** with one row per person.
  - **Who has answered:** listed by name. On an anonymous survey, names are
    shown in alphabetical order with no dates, so they can't be matched to
    answers.
  The list's main button now leads to Results once answers arrive, and to
  Open & Send while something is still a draft.

## [1.5.163] — 2026-11-23

- **The daily check-in now tells us more, and says so plainly.** Each
  SocietyPress site now checks in once a day instead of once a week. Along with
  the society's name, website and SocietyPress version, it sends the WordPress
  and PHP versions, the theme, which features are switched on, the number of
  active members (a number only), and the web server's name so the hosting
  company can be worked out. It's for diagnostics and to understand who uses
  SocietyPress. Nothing about any person is ever sent. The setup wizard now
  mentions it, Settings → Privacy lists every item and its current value, and
  it still can't be switched off.

## [1.5.162] — 2026-11-23

- **Forms & Surveys builder (still hidden while in progress): answering and
  sending.**
  - Each form or survey's page now takes answers, one section at a time with
    Next and Back and a progress bar. Required questions are checked before
    moving on, and the page shows a thank-you message the society writes.
  - It checks who may answer: members are asked to log in, and people outside
    the chosen groups are told so. A second answer is turned away, and the
    page says when something has closed.
  - Anonymous surveys keep who took part apart from what they said.
  - A new **Open & Send** step opens or closes it and gives the web address to
    copy. It can email members a personal link that needs no password, send
    reminders only to people who haven't answered, and show how many have.
    Emails go out in small batches.
  - Deadlines close a survey on time by themselves, and "Email me when someone
    answers" sends each new answer to the people listed.
  - The settings screen gains the wording for the send button and the
    thank-you message.

## [1.5.161] — 2026-11-23

- **Forms & Surveys builder (still hidden while in progress):** "Paste in
  questions" now opens as a pop-up over the page, and the kind-of-answer menu
  shows the eight most-used kinds first, with "View more kinds" for the rest.

## [1.5.160] — 2026-11-23

- **The new Forms & Surveys builder is hidden until it's finished.** It can
  design forms and surveys but can't yet collect answers, so it no longer
  appears in the menu. The existing Forms and Surveys screens are unchanged.

## [1.5.159] — 2026-11-23

- **New Forms & Surveys builder (first part).** A rebuilt tool for making forms
  and surveys, under Surveys → Forms & Surveys. This release covers building:
  - One list of everything you've made, with search, filters, optional folders,
    a ⋯ menu on each item (Edit, Preview, Who can answer, Notifications, Move to
    folder, Make a copy, Delete), and tick boxes to move or delete several at once.
  - Starting something new: choose a form or a survey, give it a title,
    description and web address, set a deadline or leave it open, choose
    anonymous or named answers, and choose who can answer (anyone, members, or
    chosen groups and committees).
  - A design screen that looks like the finished page: sections, and questions
    you click to change. There are 15 kinds of question, including multiple
    choice, comment box, star rating, grid, ranking, number scale, picture
    choice and contact details. You can also paste in a list of questions as
    plain text, and preview the page at computer, tablet and phone size.
  Sending, answering and results come in the next releases. The older Surveys
  and Forms screens keep working until then.

## [1.5.158] — 2026-11-23

- **Preview changes to a live page before visitors see them.** When editing a
  page that is already live, you can now choose "Not yet — keep my changes
  unpublished." Visitors keep seeing the page as it was, while your changes get
  their own private review link. Publish them when they're right, or throw them
  away. The pages list marks any page that has unpublished changes.
- **Page approval (optional).** A new switch under Settings → Website makes page
  changes and new pages wait for approval before they go live. Approvers are
  administrators plus anyone given the new **Approve Pages** access, so a
  webmaster or committee chair can approve without being a full administrator.
  Editors tick "send it to an approver," approvers get an email with a preview
  link, and they can approve and publish or send it back with a note. Either
  way, the editor is emailed. The switch is off by default.

## [1.5.157] — 2026-11-23

- **Choose what the footer offers for contact.** Settings → Organization has a
  new "In the Footer" choice: show the contact email address, show a link to a
  page instead (such as your Contact Us page, with wording you set), or show
  neither. Linking to a contact form keeps the address away from spam robots
  that collect addresses from websites. Existing sites keep showing the email
  until someone changes it. When several contact addresses are entered, the
  footer now shows only the first.

## [1.5.156] — 2026-11-21

- **Meetings and minutes on the public site.** A new Meetings & Minutes page
  lists past meetings by year, with agenda and minutes links and the notes,
  and lets visitors filter by meeting type and year. Each meeting shows only
  to the people its Visibility setting allows; signed-out visitors are told
  members can log in to see more. The Meetings screen offers to make the page,
  and a Meetings & Minutes page-builder widget shows the most recent few.

## [1.5.155] — 2026-11-21

- **More join form questions**, each switched on or off under Settings →
  Membership → Join Form Questions:
  - "I'm willing to volunteer", which opens a box for skills they could offer.
  - "I'd like the printed journal by mail" — off until the society says it
    mails a printed journal.
  - "How did you hear about us?" — a drop down menu the society edits, plus
    Other with a box to type in.
  - "I agree to the privacy policy", linked to the Privacy Policy page. Off
    by default; when on, it must be ticked to join.
- The answers show on the member record under From the Join Form, and in
  member exports.

## [1.5.154] — 2026-11-21

- **Notepad on the dashboard.** The dashboard opens with a Notepad card
  listing the five newest open notes — the opening words, who left each one
  and when — with a link to the full notepad. The notes panel was lost when
  the dashboard moved to cards.

## [1.5.153] — 2026-11-21

- **Picture Wall albums can take member photos.** The album edit screen has a
  "Let members send in photos for this album" checkbox and an instructions
  box. Until now no screen could switch an album on, so the Picture Wall
  form never had anywhere to send a photo.

## [1.5.152] — 2026-11-21

- **Send a test email.** Settings → Organization has a Sending Email section
  with a Send a Test Email button. It mails the person clicking and says
  plainly whether the site handed the message to its mail server, or shows
  the error if it could not.
- The sender name and address on every email can now be changed there. Until
  now they could only be set once, in the setup wizard.

## [1.5.151] — 2026-11-21

- **Research Requests settings.** Settings → Organization has a new Research
  Requests section: hold new Research Help questions for approval, set how
  many questions one email address can post a day, and set the hourly rate,
  hours paid up front and days to respond that every new paid research
  request starts with.

## [1.5.150] — 2026-11-21

- New installs start with a general-purpose library vocabulary. Subjects and
  places that only one region needs are gone from the starter lists; a
  society adds its own under Catalog Options.
- "Atlas & Gazetteer" is spelled correctly in the starter subject list.

## [1.5.149] — 2026-11-21

- **A photo has one caption.** The caption in the Media Library is the caption everywhere: in every album, the photo viewer, and member submissions. Typing a caption on the album screen changes that same caption, and changing it in the Media Library updates every gallery that shows the photo. Adding a photo with no caption no longer fills the box with the file name. On update, captions that were only a file name are cleared (or replaced by the Media Library caption), and any other album caption is copied into the Media Library so nothing written is lost.
- **Galleries show every photo by default.** A gallery showing one album now shows all its photos unless a smaller number is chosen, and existing single-album galleries are switched to all photos. "All" on an albums grid also works now; it used to show no albums at all.
- Deleting a photo from the Media Library now takes it out of its albums too. Albums that still held deleted photos are cleaned up on update.
- **An empty page section no longer shows a lone heading.** When a page-builder section has nothing to show, it is left out, heading and all. On an empty Latest News section, people who can write news see a "Write a news item" link instead.
- The page builder's "Save & Preview" button is now "Save & View": it has always saved the page to the live site before opening it.

## [1.5.148] — 2026-11-21

- Fixed: volunteer opportunity cards on the public Volunteer page now show which committee each opportunity belongs to. The committee was never loaded for that page, so the line was always missing.

## [1.5.147] — 2026-11-20

- No change to the product. The project's ENS-comparison demo moved to a new server, and the deploy script now sends updates there.

## [1.5.146] — 2026-11-18

- **Restore a backup.** Settings → Export & Backup now has a Restore button on each backup, and a way to upload a backup file from your computer (sent in small pieces, so a large file is fine on any host). A restore replaces the whole site with the backup — members, pages, settings, sign-in accounts, plugins and themes — after first making a backup of the site as it is, so it can be undone. It works on a different host too: the site keeps its own address and links are updated, a different table prefix is handled, members' phone numbers and addresses are locked again with the new server's key, and the person running the restore stays signed in. SocietyPress itself stays at the installed version. Only full administrators can restore.
- Fixed: backups and the Site Export turned every percent sign in the data into a long code (so "20% off" came out garbled). New backups are correct, and restoring an older backup repairs them.
- Backup pruning no longer deletes an uploaded backup file, or the backup a restore is loading.

## [1.5.145] — 2026-11-18

- Scheduled backups now hold the whole site: every database table (pages, news posts, menus, the media library's records, settings, and other plugins' data, not just SocietyPress's own), plus installed plugins and themes, including a custom child theme. Uploaded files stay optional because they're large.
- A backup now carries the key that unlocks members' phone numbers and addresses, so it can be restored on a different host. The backup screen now says to guard backup files like a printed membership roster.
- First step toward Restore from a backup.

## [1.5.144] — 2026-11-18

- The last admin screens that saved or redirected while being drawn now do it first: the Email list (delete, sending speed, copy a past email), Compose email, Order detail, Lineage application, Lineage program and Research case. Every SocietyPress admin screen now saves before it draws.

## [1.5.143] — 2026-11-18

- Finances, Record Payment, Pages, the form editor and form submissions now do their saving and deleting before the screen is drawn. Second group of the admin-screen cleanup; nothing looks different.

## [1.5.142] — 2026-11-18

- Donations, recording or editing a donation, Campaigns, editing a campaign, and Checks in the Mail now save before the screen is drawn, the standard WordPress way. Nothing looks different; it removes the reliance on holding the page open so the screen can move on after a save. First group of the admin-screen cleanup in docs/KNOWN-ISSUES.md.

## [1.5.141] — 2026-11-18

- WordPress's Export Personal Data and Erase Personal Data tools now cover research requests, store orders and voting. Erasing keeps what the books and election results need (amounts paid, order totals, vote counts) and removes the name, contact details, address, research question and messages. Votes on open ballots lose the voter's name, just like a secret ballot; the record that the person voted is kept so turnout stays right. Orders not yet shipped and research still being worked are left alone, with a note saying so.

## [1.5.140] — 2026-11-18

**Secret ballots.** A ballot can now be set to "Secret Ballot." SocietyPress still records that each member voted, so nobody can vote twice and turnout still counts, but it doesn't record how anyone voted. Not even an administrator looking at the database can find out. The choice is on the ballot's Options. It's locked once voting starts, so the rules can't change partway through an election.

## [1.5.139] — 2026-11-18

**Bring periodical issue lists over from EasyNetSites.** The EasyNetSites catalog export includes each periodical but not its list of issues on hand. Library Import now has a "Bring Over Periodical Issues" step: paste the old website's address and SocietyPress copies each periodical's issue list from it. Periodicals that already have issues are left alone, so the step is safe to run again. If the old site can't be reached, it says so and suggests trying again later.

## [1.5.138] — 2026-11-18

**Preview and Send Test Email work for everyone allowed to send email.** Before, both buttons on Send Email worked only for site administrators. Anyone else got "You do not have permission" from Send Test Email, and Preview did nothing at all.

**The Library Catalog list shows which titles take issue check-ins.** A title with Use Serials set to Yes has a "Serials: check in issues" tag under its name in the catalog list. The tag goes straight to that title's Issues tab.

## [1.5.137] — 2026-11-17

**Whoever sends email can now make and change Groups.** Before, only people with access to Members could create a group, rename it, delete it, or choose who is in it. So the person sending email could pick an existing group but couldn't set up a new one for a mailing. Anyone allowed to send email can now open the Groups screen. They still can't open member records. Send Email has a "Make or change groups" link under the group list.

## [1.5.136] — 2026-11-17

**Name more than one person wherever SocietyPress asks for an email address to send to.** Every box where a society says who gets something, or who to contact, now takes several addresses separated by commas. Before, anything after the first address was thrown away on save. That covers:

- the organization's Contact Email and the Membership Contact Email
- Volunteer Offers Go To and Lineage Interest Goes To
- backup notices
- an event's contact email
- a form's Reply-To
- the Send Email screen's "send a test to" box

Notices go to everyone listed. Wherever an address is shown, such as the Contact page, an event's details, or "questions? write to us at…" in emails, each one appears as its own link. Replies to a form notification can go to several people too. The From address stays single, because an email can only have one sender.

**No more blank Reply-To on outgoing email.** With no Reply-To set, emails went out with an empty Reply-To line. They now fall back to the From address.

---

## [1.5.135] — 2026-11-17

**Order receipts show every charge.** The order confirmation email listed the items and then a total that didn't add up to them, with nothing to explain the difference. It now shows the subtotal, shipping and tax on their own lines above the total, each only when it was charged. The total also lines up under the Total column; before, it sat under Qty.

**The shopping cart fits a phone.** On a phone, each item in the cart becomes a card, but its title, quantity and prices were pushed off the right edge of the screen. They now fit, and the Proceed to Checkout button spans the screen instead of running off the edge. The page box behind every SocietyPress page type was also allowed to grow wider than the screen. It now stays at screen width, so no page type scrolls sideways.

**Phone header: the cart and menu button sit at the right edge.** On phones, the menu button sat right after the logo, mid-row, and the cart icon beside it. Both now sit at the right edge, with Log In after them.

---

## [1.5.134] — 2026-11-17

**A form that asks for money points to the real Donate page.** A form that asks for a donation amount shows a warning that forms can't take payments. Its "Set up a Donate page instead" link went to the Donations screen. That screen only offers to make a Donate page when none exists, so a society that already had one hit a dead end. When a Donate page exists, the warning now names it and links straight to it, with a link to edit it.

**Donate pages built from the Donate page type are recognized everywhere.** These pages draw the donation form themselves rather than through a shortcode, and SocietyPress didn't count them as the Donate page. As a result, mistyped addresses like /give/ or /donation/ found nothing, and the editor's link picker didn't list the page.

---

## [1.5.133] — 2026-11-17

**Email a few hand-picked members.** Send Email has a new audience, Specific members, for a one-time message to people who aren't in any group. An example is the volunteers who haven't used a voucher yet. Type a name to add each person, and remove anyone with a click. People who opted out of bulk email are marked in the list. The Members list also has a new bulk action, Email selected. Tick people there and Send Email opens with them already listed. A hand-picked person gets the email even if their membership has lapsed, because they were chosen by name.

---

## [1.5.132] — 2026-11-17

**Check in periodical issues.** Setting a catalog item's Use Serials to Yes now adds an Issues tab to its edit screen. Before, the setting did nothing. The tab holds everything in one place. You choose which fields the title goes by (publication date, edition, volume, number, issue) and how to sort them. You see every issue on hand, with Edit and Delete. You check in each new issue as it arrives. The check-in form fills in a guess at the next issue: after Vol. 27 No. 2 comes No. 3, a full volume rolls over to the next one, and the date moves by the same gap as the last two issues. Members see the list of issues on hand in the public catalog's item details.

**Library page no longer scrolls sideways on iPhones.** The row of search tabs (Keyword, Title, Author, Subject, Call Number) is wider than a phone screen. On iPhone Safari it was stretching the whole page, not just scrolling within its own strip.

---

## [1.5.131] — 2026-11-16

**Files in bulk email go out as download links.** Files added to a Send Email message used to be attached to every copy, which pushed the email into some members' junk folders. Junk folders also hide images, so the logo vanished too. Each copy also carried the whole file, so one large newsletter could mean gigabytes through the host's mail. The files now appear as a "Files" box of download links at the bottom of the email. The preview and the test email show them the same way.

---

## [1.5.130] — 2026-11-16

**Forms can notify more than one person.** The "Send notifications to" box on a form took only one email address; anything more was dropped when the form was saved. It now takes several, separated by commas, and every submission goes to all of them.

---

## [1.5.129] — 2026-11-16

**"Restrict to Members Only" now works on every page.** On pages built from a SocietyPress page type, such as Library Catalog, Resource Links, Store or News, the checkbox in the page editor was ignored. The Library Catalog and Resource Links pages sent every visitor to the login screen whatever it said. Those pages now follow the checkbox: public when it's unticked, members-only when it's ticked. Research Help Requests still always requires a login, because it lists members' own requests. **Note for existing sites:** a Library Catalog or Resource Links page with the box unticked becomes public with this update. Tick the box to keep it private.

**The cart stays in sight on phones and tablets.** When the menu folds into a menu button, the cart icon now moves to the header bar beside search instead of being tucked inside the dropdown. This works in all six themes, whatever width each one folds its menu at.

**Payment forms say when they're in test mode.** With Stripe in test mode, the store checkout and donation form now say that no real money is charged and give the test card number. They also explain that only "Test Institution" appears when paying by bank, because real banks are never listed in test mode.

---

## [1.5.128] — 2026-11-16

**Pay for events and store orders by mailed check.** Paid events now offer "Prefer to mail a check?" beside the card and pay-at-the-door buttons. The registration is held without taking a seat. When the check is marked received, the seat is confirmed if there's still room and the usual confirmation email goes out. If the event filled up meanwhile, the person goes on the waitlist and the society is told it's holding their payment. The store checkout has a "Pay by mailed check" option: the order is placed and its stock held, and marking the check received marks the order paid and sends the receipt and any download links. "Never came" cancels the registration, or cancels the order and puts its stock back. Both appear on Checks in the Mail and get the same reminders. The store also accepts orders by check on sites with no card payment set up.

**The card form at checkout no longer gets stuck on "Please enter your name."** Opening checkout checked the buyer's name before they could type it, showed that error, and never loaded the card form, so Pay did nothing however the form was then filled in. The card form now loads as soon as a name and email are entered, and the error only appears if Pay is pressed without them.

---

## [1.5.127] — 2026-11-16

**Pay membership dues by mailed check.** The join and renew forms now offer "Prefer to mail a check?" next to card payment, as long as the society has entered its mailing address. A new member stays Pending until the check arrives. A renewing member keeps their current expiration date until then, with the grace period covering a slow check. The payer sees a slip with the address and a memo code. When the treasurer marks the check received, the member is activated or extended and gets the welcome email, the same as paying online. Renewal is now possible by check even on sites with no card payment set up.

**Checks in the Mail.** A new screen under Money lists every payment promised by mailed check, dues and donations alike, with its memo code. Mark received or Never came from there. Reminders for checks that haven't arrived now cover dues too.

---

## [1.5.126] — 2026-11-16

**Mailed checks can be marked received.** A donor who chose to mail a check left a pending pledge that nothing in the admin could close, so it never counted toward any total, even after the check was banked. Pending checks now show "Mark received" and "Never came" in the Donations list, and the donation edit screen has a Status field. Marking a check received dates the gift to that day and sends the donor the same receipt card donors get.

**Reminders for checks that haven't arrived.** Two weeks after a check is pledged, and every two weeks after that, the society gets a reminder until the check is marked received or never came. The donor gets a friendly note with the mailing details and memo code again, at most three times, and can reply to say they've changed their mind.

**Renewal Opens applies to rolling memberships.** The setting that controls how early members can renew (Settings → Membership → Renewal Opens) only worked for annual memberships, so rolling members could renew years ahead. It now applies to both, counted back from each member's own expiration date.

---

## [1.5.125] — 2026-11-16

**Forms bring you back to the page you were on.** Choosing "Prefer to mail a check?" on the donation form sent donors to the home page, so they never saw where to send the check or the code to write on it. The same thing happened on other forms that send people back to their own page — lineage applications, photo submissions, newsletter sign-up and others — whenever they finished or hit a problem. All of them now return to the page with their message showing.

**A clearer message for mailed-check donations missing a name or email.** Leaving either one out used to show "Please enter a donation amount." It now asks for the name and email.

---

## [1.5.124] — 2026-11-15

**The admin menu stays put on edit screens.** On screens like Write an Email, Edit Event and Edit Member, the left-hand menu went blank apart from View Site and Log Out. It now stays in place, with the screen's list highlighted.

**The login notice shows the Membership Chair's address.** The notice above the login form said "contact the Membership Chair at ." with the address missing. The address now appears as a link.

---

## [1.5.123] — 2026-11-15

**A reply to "Waiting on you" moves the ticket along.** When the person who filed a help ticket answers a ticket marked Waiting on you, it changes to Being looked at, so their answer doesn't sit under a label saying it's still waiting on them.

**The demo shows its login.** The public demo's login screen now gives the demo username and password. Real society sites never show this.

---

## [1.5.122] — 2026-11-15

**Emails use your society's name.** The name in the coloured bar and footer of every email now comes from Settings → Organization, not the site title. A site title written as a greeting ("Welcome to the … Society") no longer shows up as the sender's name.

**Bulk emails invite replies.** Emails sent from Send Email no longer end with "This is an automated message. Please do not reply". A person wrote them, and when you fill in a From address, replies go straight to it.

**Test emails show the real sender.** A test now comes from the From name and address filled in on the compose screen, the same as the real send.

**Replying to a closed ticket reopens it, for admins too.** The person who filed a ticket reopens it by replying, even when they are a site administrator and the reply form shows them the status menu. Choosing a different status still sets that status.

---

## [1.5.121] — 2026-11-15

**Send a test email to any address.** On Send Email, the test button now has an address box beside it, filled in with your own email. Change it to send the test somewhere else — a personal inbox, or a board member who should look it over first. On the public demo the box is left out and tests go only to the demo account.

---

## [1.5.120] — 2026-11-15

**Filter links sit above their lists again.** On Send Email and other screens with All / Drafts / Sent style filters, the links had slipped to the left of the list instead of sitting above it. The empty Send Email list now shows Arthur too.

---

## [1.5.119] — 2026-11-15

**A shorter menu bar on new sites.** The menu a new site starts with now groups Library, Records and Newsletters under one **Research** item, and leaves out My Account, which is already in the name-and-photo menu at the top right. New sites start with seven top-level items instead of eleven.

On the phone menu, My Account no longer appears twice on sites whose menu already has it.

---

## [1.5.118] — 2026-11-14

**Replying to a closed help ticket reopens it.** If the person who filed a ticket writes back after it was marked Done or Not doing, the ticket goes back to New so the reply is seen, rather than sitting in a closed ticket nobody is looking at.

---

## [1.5.117] — 2026-11-14

**Check a bulk email before it goes out.** Send Email has two new buttons next to Send Now.

- **Preview** shows the finished email right on the page, filled in with your own name.
- **Send me a test** emails a copy, attachments included, to your own address, marked [Test], so you can see it in a real inbox.

**Choose the words in the banner.** A new Banner text box sets what the coloured bar across the top of the email says. Leave it empty and it shows your society's name, as before.

---

## [1.5.116] — 2026-11-14

**Emails now look the way you wrote them.** Bulk emails, and the welcome, renewal reminder, expired and donation thank-you emails, were arriving with every paragraph run together into one block, and a centered image showed up on the left. Paragraphs and image alignment now come through as they appear in the editor.

---

## [1.5.115] — 2026-11-14

**The owl has a name: Arthur the Archivist.** Same owl, same places; only the name has changed.

---

## [1.5.114] — 2026-11-14

**Meet Archie the Archivist.** SocietyPress has a mascot: a friendly owl in a flat cap who turns up wherever a screen would otherwise feel bare.

- The setup wizard opens with Archie holding a "Start Here" sign and finishes with him celebrating.
- The Dashboard greets you by name, with Archie waving hello.
- An empty list (no members, events, books, donations, meetings, newsletters and so on) shows the Archie who does that job, next to the prompt to add the first one. When a search finds nothing, Archie is out with his binoculars instead.
- Archie is decorative only, so screen readers skip him; the words beside him say what the screen means.

---

## [1.5.113] — 2026-11-13

**The join form asks about volunteering, lineage groups, interests and genealogy skills.** Each is a checklist with a box underneath for anything the list misses. Skills also asks how experienced the person is, and Lineage Groups asks both which lineage societies they already belong to and which of the society's own lineage programs they might apply to.

- Every list is the society's to edit, and each section can be switched off, under Settings → Membership → Join Form Questions. New sites start with a sensible list for each.
- Members can change their answers in My Account, and the office can see and change them on the member's record.
- When someone offers to volunteer, the volunteer coordinator is emailed; when someone shows interest in a lineage program, the lineage chair is. Either address can be set in Settings; otherwise the society's main email is used.
- The Volunteer Roster page now lists the members who offered to help, grouped by area.
- Skills and interests already written on member records are kept as they are, in the text boxes under each list.

**Name Prefix and Suffix lists now save.** Editing them in Settings → Membership said "saved" but kept nothing.

## [1.5.112] — 2026-11-13

**Renew links follow the join form.** The "renew now" notice on My Account sent members to /join/ even when the society had moved its join form to a page of its own. It now goes to whichever page holds the form.

## [1.5.111] — 2026-11-13

**View Site in the admin sidebar.** A View Site item now sits just above Log Out, so getting from the dashboard back to the public website is one click.

## [1.5.110] — 2026-11-13

**Guessed links to Join and Donate now land on the right page.** Addresses people commonly type from memory — /join-online/, /become-a-member/, /membership/, /donation/ and the like — now forward to the society's actual Join or Donate page instead of showing "page not found". A real page at any of those addresses still takes priority.

**The link picker in the editor shows the society's own pages first.** Join, Donate, Events, Calendar, Newsletters, Library, Records, Store, Directory and My Account now appear at the top of the list before anything is typed, so linking to them is a matter of picking rather than guessing the address.

## [1.5.109] — 2026-11-13

**Attach Files works on blast emails.** The Attach Files button on the email editor did nothing when clicked. It now opens the media library so files can be picked and attached.

## [1.5.108] — 2026-11-12

**Log Out is back in the admin sidebar.** With the toolbar switched off, which is the default, there was no way to sign out from the dashboard. A Log Out item now sits at the bottom of the sidebar.

## [1.5.107] — 2026-11-12

**No more doubled headings.** Now that template pages show their own title, the Library Catalog, Cart and Resources pages no longer print a second fixed heading ("Library Catalog", "Shopping Cart", "Resource Links") beneath it. A Library Catalog widget placed on a Page Builder page keeps its heading.

## [1.5.106] — 2026-11-12

**Meeting minutes start newest first.** On a new site, the Meeting Minutes folder is set up to list documents by date, newest first, instead of in manual order. Any folder can still be changed under Folders, then Edit, then "List By".

## [1.5.105] — 2026-11-12

**Delete a document from inside its folder.** On the public Documents page, people who manage content now see a Delete button beside each document. It asks for confirmation, then returns them to the same folder. Visitors and members don't see it.

**Folder names open their documents.** In the dashboard's Folders list, clicking a folder's name opens the Documents list filtered to that folder, where each document can be edited or deleted.

## [1.5.104] — 2026-11-12

**Choose which documents a page shows.** A Documents page now has a "Folders to show" list on its edit screen. Tick the folders that page should show, for example one page for policies and another for minutes. Leave them all unticked and the page shows every folder, as before.

**Show or hide documents from the list.** The Documents and Folders lists each have a "Show on site" checkbox that saves as soon as it's clicked. There's no need to open a document and set it to Draft, or open a folder's settings, just to hide it.

## [1.5.103] — 2026-11-12

**Module pages show their title.** Pages set to a SocietyPress template — Documents, Records, News, Library Catalog, Surnames, Cart and the rest — now open with the page's name as a heading, the same as every other page. A page named "Society Documents" says so at the top. The Store keeps its own heading, and a page whose text already starts with a heading isn't given a second one.

## [1.5.102] — 2026-11-11

**Payments have their own settings page.** Stripe and PayPal moved from
Settings → Events to a new Settings → Payments page. One connection serves
dues, donations, the store and event registrations, and nobody setting up
dues thought to look under Events. Keys already entered carry over.

---

## [1.5.101] — 2026-11-11

**The Stripe webhook signing secret now saves.** The box for it on the Events
settings tab was thrown away on every save, so Stripe's payment notifications
were always rejected and payments relied on the visitor returning to the site
after checkout.

---

## [1.5.100] — 2026-11-11

**Renewal opens a set time before the year ends.** With an annual membership
year, members could renew at any point, even months before the new year
started. A new setting under Settings → Membership, *Renewal Opens*, sets how
many months before the year ends renewal becomes available. It defaults to
3, so a year ending June 30 opens for renewal on April 1. Before then, a
signed-in member sees when their membership runs through and when renewal
opens, and no payment form. Set it to 0 to allow renewal at any time.

**Member filters grouped by where people are in the year.** The status filter
on the Members list now offers Current, Renewal Due, Past Due (in the grace
period), Expired for less or more than a year, Inactive and Deceased, plus
who joined or renewed last month or in the last 30 days, lifetime members, and
this month's birthdays.

**Deceased members show under Deceased.** Members imported as deceased were
missing from the Deceased status filter, because the import records a death
with the Deceased flag and the filter only looked at the status.

**Migration guide: export every member.** The ENS migration guide now says to
include inactive, lapsed and deceased members in the export, so their history
comes across.

---

## [1.5.99] — 2026-11-10

**Clearer label for retired plans.** On a member's screen, a plan that has been
switched off now reads "(no longer offered)" instead of "(Inactive)", so it no
longer looks like the member is inactive.

## [1.5.98] — 2026-11-09

**Join and Renew side by side.** The join page now offers "Already a member? Renew"
next to the join form. A member types their email address and gets a renewal link
by email: no password needed, good for seven days. The link opens a page showing
their membership and when it runs out, where they pick a level and pay online. A
member who is already signed in sees that renewal page instead of the join form.

**Catches members who join when they meant to renew.** Using an existing member's
email address now offers a renewal link instead of a dead end. If the name, phone
number or street address matches someone already on file, including lapsed members,
the page asks "It looks like you may already be a member. Are you trying to renew?"
before anything is charged. Anyone who answers "No, I'm new" can still join, but
the new record gets a note naming the likely match and the membership contact gets
an email, so a duplicate is caught before dues are counted twice.

**A real address instead of "contact us."** A new Membership Contact Email setting
(Settings → Membership) appears as a clickable email link on join and renewal
messages. If it's left blank, the organization's Contact Email is used.

## [1.5.97] — 2026-11-08

**Pick a library item's Physical Location from a list.** On the item form, Physical
Location is now a dropdown of every location already used in the catalog, so the
same shelf isn't typed two different ways. To add a shelf that isn't listed yet,
choose "Add a new location…" and type it in.

## [1.5.96] — 2026-11-08

**Styled tables show up on Page Builder pages.** A table styled in a Rich Text
widget looked right in the editor but appeared on the live page with no borders or
shading. The same applied to highlighted text and font choices. They now look the
same on the page as in the editor.

**The cart only offers member pricing when there is some.** Visitors who aren't
logged in were told to log in for member pricing even when nothing in their cart had
a member price. The note now appears only when logging in would lower the total.

**The cart's quantity buttons are visible again.** The − and + buttons beside each
item's quantity had white text on a white background and showed as empty boxes.

## [1.5.95] — 2026-11-08

**People can join even if their sign-in changed mid-form.** A visitor who wasn't
logged in could fill out the whole Join form and be turned away with "Security check
failed" — for instance after logging out in another tab, or coming back to a tab left
open. Visitors who aren't logged in are no longer stopped by that check; the spam trap
and per-visitor attempt limit still apply. Logged-in visitors still get the check,
with a plain explanation and their answers kept on the form.

## [1.5.94] — 2026-11-06

**Delete library items in bulk.** The Library Catalog now has a checkbox on every row
and a Delete Selected button. Tick "Select all", then "Select all N items, not just
this page" to delete every item that matches the current search and filters — or,
with no filters, empty the catalog completely before a fresh import. A confirmation
says exactly how many items will go.

## [1.5.93] — 2026-11-05

**Donors are never charged for a gift that wasn't recorded.** If a donation can't be
saved, the Donate form now stops with an error instead of going on to payment. A save
can fail between a plugin update and the first admin visit, because database upgrades
run on that visit.

**Privacy exports include donations again.** The donation exporter looked for a table
that doesn't exist, so every export came back with no donation history.

## [1.5.92] — 2026-11-05

**Donors can give a mailing address.** The Donate form now has optional address fields,
filled in automatically for signed-in members. The address appears on the donation
screen, in the notice to the society and in the donations export, and is available to
acknowledgment templates as `{{donor_address}}`. Street lines are encrypted, and
privacy exports and erasures include the address.

**New sites get one Events page.** A new install was creating a second page at
`/events-2/`.

## [1.5.91] — 2026-11-05

**Enter your Tax ID.** Organization settings now has a Tax ID (EIN) field. Donation
receipts have always included the 501(c)(3) statement when a Tax ID was set, but until
now no screen let anyone enter one.

## [1.5.90] — 2026-11-05

**No more blank screen after deleting a form submission.** Deleting a submission now
returns to the submissions list with the menu in place. The same fix covers every
SocietyPress admin screen that moves on after a link is clicked.

**A page's address follows its title.** Renaming a published page now changes its
address to match, and the old address keeps redirecting to it. Addresses set by hand
are left alone, as are the home page, pages with sub-pages, and the few pages
SocietyPress finds by address.

**A Donate page type.** Donate is now in the page type list, and the Donations screen
offers to create the page if the site has none. It takes payment by card and sends the
donor a thank-you email with the amount. Signed-in members get their name and email
filled in.

**A warning on forms that ask for money.** A form with a donation, payment or amount
field now says that forms cannot take payment, and points to the Donate page.

## [1.5.89] — 2026-11-03

**Export the library catalog to Excel.** The catalog now has an Export .xlsx button
beside Export CSV. It exports the same filtered list and the same columns.

**Physical Location.** The Cataloging tab's Location field is now called Physical
Location, and whatever is typed there is saved in capitals.

## [1.5.88] — 2026-11-03

**Cancel & Close and Save stay at the top right of the item screen.** A notice at the
top of the page could push them to the left.

## [1.5.87] — 2026-11-03

**The catalog's item screen is now six tabs.** Adding or editing a library item
now uses Resource Info, Cataloging, Acquisition, Media Type, Subject and Location
tabs, with Cancel & Close and Save at the top. Media types, subjects and locations
are shown in full as tick boxes. New terms are added at Library → Catalog Options.

**Fields removed from the item screen.** ISBN, cover image, condition, lending,
legacy system ID and the store listing are gone from this screen. Values already
saved on an item are kept. To sell something new, add it under Store Products.

**Pressing Save twice no longer adds a book twice.** After adding an item, a second
Save or a browser refresh could create a duplicate. Both now stay on the same item.

**Imported acquisition codes survive a save.** A code outside the standard list used
to be blanked when the item was saved.

## [1.5.86] — 2026-11-01

**Parlor's menu button looks like a menu button.** On phones its three bars drew
side by side as one flat line. They now stack.

**Ledger's header stays on the screen.** Between tablet and desktop widths, a long
menu ran off the right edge and took Log In with it. The menu now wraps onto a
second row when it doesn't fit.

## [1.5.85] — 2026-11-01

**"Log In" is back in view on phones.** Anyone signed out now sees "Log In" in the
header without opening the menu, on the far side of the menu button rather than
between it and the logo. It stays in the menu too. Signed in, nothing changes: My
Account, Admin and Log Out are in the menu.

## [1.5.84] — 2026-10-31

**No "Not Available" count for reference libraries.** A library that doesn't lend
(Library settings, lending unticked — the default) no longer shows a red "Not
Available" figure on the dashboard. Nothing in a reference collection is ever out,
so the figure was the whole catalog.

## [1.5.83] — 2026-10-31

**Account links in the phone menu.** On a phone, Log In — or My Account, Admin
and Log Out once signed in — now sit at the bottom of the menu panel as plain
words. The header no longer squeezes "Log In" between the logo and the menu
button, and a member without a profile photo can find Log Out.

## [1.5.82] — 2026-10-31

**Access areas open their screens.** A volunteer given an access area — Library,
Reports, Leadership & Volunteers and the rest — now sees those screens in the
sidebar and can open them. Before, every screen was refused to anyone who was
not a full administrator, so access areas granted nothing. A committee chair who
also holds access areas keeps them, along with the Help Desk, instead of being
narrowed to the chair screens, and sees every event, meeting and volunteer opening
those areas cover rather than only their own committee's.

## [1.5.81] — 2026-10-29

**Donation totals count only money received.** A Stripe donation that someone
started and never finished is marked expired, and the dashboard, reports and
campaign totals were counting those as gifts. They now leave out expired,
cancelled and refunded donations along with failed and pending ones.

## [1.5.80] — 2026-10-29

**Join form asks for the plan first.** The join form now opens with just the
list of plans. Once a plan is picked, the name, contact and payment fields
appear below it. A link that already names a plan (`?plan=single`) opens with
the fields showing.

## [1.5.79] — 2026-10-29

**Online join reaches payment.** Choosing a paid plan on the join form now takes
the applicant to the card payment page. Before, they were sent to the site's
admin login instead, and no dues were collected. After paying they now return to
the join page with a thank-you message (before, they landed on the home page with
no word that it worked), a cancelled payment says so, and a new member gets the
welcome email when their payment goes through, if welcome emails are turned on.

**New members no longer get a free extra year.** Paying online counted the
expiration date set at sign-up as time already owed, and added a full year on
top. A new member now expires at the end of the membership year they joined in,
as intended. Renewals still add a year to the time left.

## [1.5.78] — 2026-10-29

**A Join Form block for the page builder.** Pages built with the page builder
can now hold the online membership application — plan choice, contact details
and payment — so a Join page can let people sign up instead of only describing
the plans. Plans and prices come from Membership Tiers. Point any button at
`#join` to jump to the form, or at `?plan=single#join` (any plan's name) to jump
there with that plan already picked.

## [1.5.77] — 2026-10-29

**Each email appears once in Sent Email.** Emails from Send Email and donation
acknowledgments were listed twice — once plain and once labelled. Now there is
one entry per email, still labelled with its type and the member it went to.

## [1.5.76] — 2026-10-29

**Wider email editor.** On Send Email the form, and the email body with it, can
now stretch to 1200 pixels instead of stopping at 800, so long emails need far
less scrolling on a normal screen.

## [1.5.75] — 2026-10-29

**New built-in emails join the template menu on their own.** Email Templates
and Send Email's **Start from a template** now read from one shared list, so
any built-in email added in a future release appears in both automatically.
Templates you add yourself already appear the moment you save them.

## [1.5.74] — 2026-10-29

**Every built-in email in the template menu.** Start from a template on Send
Email now lists all nine built-in emails, including the donation, subscription
and volunteer ones. Those three kinds mention a donation or a volunteer
opportunity, which a group email doesn't have, so fill those parts in by hand
before sending.

## [1.5.73] — 2026-10-29

**Built-in emails in the template menu.** On Send Email, **Start from a
template** now always offers the Welcome Email, Renewal Reminder and Expiration
Notice, as you've worded them under Email Templates, alongside any templates of
your own. Send Email also fills in every member merge tag now — expiration
date, membership tier, preferred name and the rest — in the subject line as
well as the body.

## [1.5.72] — 2026-10-29

**Merge tags in one click.** Above the body on Send Email are buttons in plain
words — First name, Last name, Full name, Society name. Click one and it goes
into the email where your cursor is; no typing curly braces. On Email
Templates, clicking a tag in the sidebar now puts it straight into the body
too, instead of copying it for you to paste.

## [1.5.71] — 2026-10-29

**Tidier Send Email body.** The merge tags above the email body no longer crowd
the Add Media button, and when they wrap onto a second line the two rows no
longer touch.

## [1.5.70] — 2026-10-29

**Sent Email sits right under Send Email.** In the Newsletters & Email menu the
two now appear together, so the screen for writing an email and the record of
what went out are side by side.

## [1.5.69] — 2026-10-29

**Save your own email templates.** Email Templates has a new **+ Add Template**
tab. Give a template a name, a subject and a body — a monthly meeting notice,
a dues reminder, a newsletter announcement — and it gets its own tab, where you
can edit it later or delete it. On **Send Email**, a new **Start from a
template** menu fills in the subject and body from any saved template; you can
still change anything before sending. Anyone who can send email can use them.
## [1.5.68] — 2026-10-27

**Email template changes now save.** Editing a subject or message under
**Email Templates** and pressing Save showed "Email templates saved." but kept
the old text. The same problem could lose the "From" name and address entered
on the last step of the setup wizard, and some other settings saved from
screens outside Settings. All of them now save as you'd expect. If you edited
an email template recently and it didn't take, please make the change again.

## [1.5.67] — 2026-10-27

**Large mailings no longer lose members to your web host's hourly limit.**
Most web hosts only allow a certain number of emails per hour — often 500 —
and quietly throw away anything over it. Until now a newsletter to a big
membership went out in quick batches, so a 750-member society could lose the
last few hundred messages without anyone knowing.

SocietyPress now counts every email the site sends and spaces large mailings
out to stay under the limit. When it's reached, the mailing pauses and picks
up again on its own; the email's page says when ("paused for your hourly
email limit, resumes about 3:40 pm"). Renewal reminders, expired-membership
notices and event reminders wait their turn the same way and finish later
the same day. Password resets, receipts and other one-off emails are never
held back.

The limit is set under **Send Email → Sending speed**. The default, 400 an
hour, suits most web hosts. Societies that send through an email service
such as Brevo can choose **No limit**.

## [1.5.66] — 2026-10-26

**Records can have photos.** A collection field can now be a **Photos** field —
headstones, plots, a scanned page — with as many photos per record as you like.
Visitors see them when they open a record; the search table stays text.

Photos coming from an ENS cemetery or area-deaths export arrive the way member
photos do: map the spreadsheet's image column to the Photos field, and copy the
photo files into `wp-content/uploads/sp-record-images/` with your host's File
Manager, before or after the import. Every photo comes across, including names
with commas, apostrophes or parentheses in them — the ones ENS's own import
leaves behind. On a record's edit screen you can add photos from your computer,
remove one by deleting its line, and see at a glance any name whose file isn't
there yet.

## [1.5.65] — 2026-10-26

**Payment history can be exported.** Payment History has a new **Export CSV**
button. It downloads exactly the payments on screen — so filter to dues paid
this year, or to one member, and that is what the spreadsheet holds — with each
member's name and email, the amount, type, method, note, and who recorded it.

**The member export can include each member's last dues payment.** Two new
columns, Last Dues Payment Date and Last Dues Payment Amount, sit in the
Membership group on Export Members, so one spreadsheet answers "who has paid
this year" without opening every member.

## [1.5.64] — 2026-10-25

**SocietyPress has a new home: societypress.net.** The project website,
documentation, forums, Theme Exchange and downloads now live at
societypress.net. Every link SocietyPress shows you points there — the
Theme Exchange and review-policy buttons in the admin, the "Powered by
SocietyPress" credit in the child-theme footers, and the theme and plugin
details pages. The one-click installer now downloads SocietyPress from
societypress.net. The demo site stays at demo.getsocietypress.org for now,
and the project's email addresses are unchanged.

## [1.5.63] — 2026-10-25

**Only researchers can claim paid research cases.** Until now anyone signed in
who found the My Research Assignments page could see every open paid case,
including the requester's name and question, and claim it. Who Can Do What has
a new **Paid Research** area: tick it for each researcher. Only they see open
cases and the claim button; anyone else who finds the page is told it's for the
society's researchers. The tick doesn't open the admin side of the site, so a
researcher signs in like any other member. Someone who already had cases in
progress keeps seeing those, tick or not, so no work is stranded.

---

## [1.5.62] — 2026-10-25

**Parlor shows its Garamond.** Activating Parlor saved a font setting the
plugin didn't recognise, so Parlor sites displayed the system sans-serif
instead of EB Garamond, and the Design page showed no font chosen. New
activations save the right setting, and sites that already use Parlor are
corrected automatically on their next page load.

**Preset downloads match the child themes.** The five looks offered in the
website's theme gallery now use the same colors and fonts as the child themes
they're named after. Heritage, for example, had been navy and gold; it's now
the theme's browns and antique gold.

---

## [1.5.61] — 2026-10-25

**Feature widgets reach the page builder.** Seventeen widgets that come with
features — Donation Form, Genealogical Records Search, Research Guide, the
Lineage and Research Help widgets, Picture Wall, My Volunteer Hours, Latest
News, Society Sidebar and others — were never offered in the builder's picker,
so none of them could be put on a page. They're now on a **From your features**
shelf, appear only while their feature is on, and keep their settings when
saved. The Genealogical Records Search widget also gained the display it was
missing.

**Guides match the sidebar.** Every module guide now gives menu paths by the
sidebar's real groups — Members, Money, Events, Meetings & Board, Research and
so on — instead of a "SocietyPress" menu that doesn't exist.

---

## [1.5.60] — 2026-10-25

**The Renewal Grace Period works.** The setting under Settings → Membership was
saved but never used, so on an annual membership year every unpaid member
became Expired — and lost members-only access — the day after the year turned.
Members now stay Active for the grace period you set (two months unless you
changed it). Rolling memberships are unchanged.

**"Active members" on How We're Doing counts sign-ins.** It only counted logged
page views, which are off unless you turn them on, so on most sites it showed
zero. Members who signed in during the window now count. The Log Page Views box
under Settings → Privacy also now shows its real state on a new site; it showed
ticked while page views weren't being logged.

**Restored member data is encrypted again.** Phone numbers and addresses loaded
from a Site Export (which stores them readable) stayed unencrypted, because the
encryption pass only ever ran once. SocietyPress now notices them and encrypts
them. Values encrypted by another site's key are left untouched, so copying
that site's keys across still recovers them.

**The Site Export says what it leaves out.** The Export & Backup screen and the
README in the ZIP claimed settings were included, and didn't mention that
members' sign-in accounts aren't. Both now say so, and point to Scheduled
Backups, which include them.

---

## [1.5.59] — 2026-10-25

**Applicants see what a lineage program asks for.** Each program's description
and requirements were saved but shown nowhere. The application form now has an
"About" section for each program with its description, requirements, cutoff
year and area.

**Staff can change a lineage roster listing.** Whether an approved ancestor
appears on the public roster was the applicant's choice and couldn't be changed
after approval. The review screen now has the same checkbox, so you can honor
a member who later asks to be added or removed.

**Deletion requests reach visitors' Research Help questions.** Someone who
asked a question without an account couldn't be found by Export or Erase
Personal Data. Both now find questions by the email address they were asked
under.

---

## [1.5.58] — 2026-10-25

**Members can reach ballots.** The Voting page type wasn't offered in the page
editor, so there was no way to make the page members vote on. It's there now,
and the Ballots screen offers to make the page for you when you don't have one.

**Saving the Privacy Policy or News page keeps it working.** Opening either
page in the page editor and pressing Save quietly turned it into a plain page.
Both are now proper page types and survive a save.

**The Leadership page lists your officers and committees.** It was created
with placeholder notes promising the names would appear "automatically", and
they never did. New sites get the live lists; on existing sites the
placeholders are swapped for them, unless you've rewritten that text.

**Research Help Archive links open the question.** Clicking a question in the
Help Requests Archive widget, or the link in a "your question is resolved"
email, went to the home page. It now opens the thread on your Research Help
page.

**Committee assignments use a dropdown.** Putting a member on a committee meant
typing its name exactly; a typo left them off the committee with no warning.
You now choose from your committees.

**Quieter error log.** Twenty admin screens were registered in a way that
wrote two PHP deprecation notices to the debug log on every admin page load,
burying real errors. They no longer do.

---

## [1.5.57] — 2026-10-25

**Ballots close themselves when voting ends.** A ballot left open past its end
date dropped off the members' Voting page without its results ever appearing
under Past Ballots, until someone remembered to click Close Voting. It now
closes as soon as the end date passes.

**Ballots without dates reach members.** The voting period is optional, but an
open ballot saved without one never showed on the Voting page. It now shows
until an admin closes it, without a "Voting closes" line.

---

## [1.5.56] — 2026-10-25

**Members → Export downloads again.** Clicking Download CSV just reloaded the
page; the part that built the file had been lost in an earlier rewrite. It now
downloads the members matching your filters, with the columns you ticked, and
the number on the screen is always the number of rows in the file. Accented
names open correctly in Excel, a name typed as a spreadsheet formula can't run
when the file is opened, and each export is recorded in the activity log.

## [1.5.55] — 2026-10-25

**Birthdays without a year are kept.** A member can give their birthday but
not their age, and an EasyNetSites export carries exactly that — a month and
day with the year blank or "0000". The import used to throw those away; now
they're kept, and the member gets the "Birthdays this month" email like
everyone else. The member form and My Account have a month-and-day choice
beside Date of Birth for members who'd rather not give the year. A full date
of birth, when there is one, still takes its place.

**Imported member photos with commas or brackets in their names attach.** A
photo named like "Adkins,_Henry.jpg" was looked for under a cleaned-up name,
not found, and skipped without a word. The import now finds it by the name it
was uploaded under. Photos named in the file that aren't on the server yet are
counted on the results screen, with examples, and importing the same file again
after uploading them attaches them — before, a second import never touched
photos at all.

## [1.5.54] — 2026-10-25

**Renewing early no longer costs a member their year.** With an annual
membership year — the default — a member who paid their dues online before
their expiration date was charged and kept the same expiration date, and a
member already paid a year ahead was moved back a year. Renewals now run on
from the member's current expiration, so paying early never loses time.
Rolling memberships already worked this way.

**Members who join online get the same expiration date as members you add
yourself.** The Join form worked out its own date: one day late, ignoring the
late-join credit, and treating lifetime memberships as annual.

## [1.5.53] — 2026-10-23

**The catalog can be sorted and filtered by when an item was acquired.** The
Library Catalog list has a new Date Acquired column. Click its heading to see
the newest additions first, and use the new year dropdown to show only what
came in during a given year. Items with no acquisition date go to the bottom.
The column that already showed how an item came in (donation, purchase, and so
on) is now labeled How Acquired, so the two aren't confused.

**Subject, Media Type and Location tick boxes are one per value again.** On the
Add Item and Edit Item screens, an item filed under several subjects was
offered as one long choice with the subjects joined by vertical bars. Each
value now gets its own tick box, matching the list on Catalog Options.

## [1.5.52] — 2026-10-16

**Files are easier to recognize and to work with in bulk.** The Files screen's
cards are larger, with bigger thumbnails and titles that wrap instead of being
cut off. Clicking an image's thumbnail opens it full size; other files open in
a new tab. A Select all checkbox ticks every file on the page and can extend to
every file in the view, not just the 100 shown. Move, Delete and the new
Download button act on the whole selection, and Download saves it as one zip.

**The Files screen's buttons work again.** A script error stopped every button
and checkbox on the Files screen from responding. Fixed.

## [1.5.51] — 2026-10-16

**Importing no longer adds you twice.** The Import screen asks you to add
yourself as a member first, and then imported your row from the file as a
second copy of you — every time your WordPress account's email differed from
the one in the file. The import now asks whether that row is you, matching by
email or by name, and adds your member number, join date, plan and payment
history to the record you already have. Your sign-in is left alone.

**"Add Yourself as a Member" on the Import screen works.** The button opened
the ordinary Add Member form, which made a separate account and left the
Import screen still asking.

**The email you enter when adding yourself is kept.** It was thrown away, so
your account kept whatever address it was set up with.

**Seasonal addresses keep their dates.** An imported snowbird's months showed
as blank on their record and in My Account, and saving either one erased
them. The months now show, and the exact day from your old system is kept
unless you change the month. October to December had never shown as selected
in My Account at all.

**The import summary shows notes in grey and problems in red.** Plans created
or matched and accounts linked are not errors, and no longer look like them.

## [1.5.50] — 2026-10-07

**Documents are filed by category on the Files screen.** Each document category
gets its own folder inside Documents (Board Meeting Minutes, Financial Reports
and so on), and existing documents move into them. A file you've put in a
folder yourself stays where you put it. Changing a document's category moves
its file, and renaming a category renames its folder.

**Searching Files matches each word separately.** "2026 minutes" finds
2026_02_Feb_Member_Meeting_Minutes.pdf.

## [1.5.49] — 2026-10-07

**Files can be searched, sorted, and shown as a list.** The Files screen has
its own search box, which looks only in the folder you're viewing. A Sort menu
orders files by name, date added, type, or size, either way round, and a
Thumbnails / List switch shows each file's name, filename, type, size, and
date. In the list, click a column heading to sort by it and click again to
reverse, as in Finder. Your sort and view are remembered.

**Every file has a size and type.** Files added by address rather than through
the media library were stored without either, so they sorted to the end and
images showed a document icon. They're filled in on update.

## [1.5.48] — 2026-09-28

**The Join form lists your membership levels again, and joining works.** The
form looked up levels using the wrong column name, so it showed none, and
every attempt to join was turned away with "Invalid membership level
selected."

## [1.5.47] — 2026-09-28

**Surveys can email members an invitation, and remind the ones who haven't
answered.** A new Invitations tab sends each active member their own link.
It lets them answer without signing in, which matters for members who never
set a password, and still only once. Reminders go only to invited members who
haven't answered. The emails go out in small batches in the background, so a
large membership doesn't overwhelm shared hosting. Members who have opted out
of society notices aren't emailed. The subject and message can be edited, and
an anonymous survey's email says so.

**Surveys can open and close on set days.** Choose an opening day and a last
day to answer. Before it opens, the page says when to come back. After the
last day, the survey closes itself.

**Longer surveys can be split into pages.** Add a page break between
questions, with an optional heading for the next page. Members see one page
at a time with a progress bar, and can't move on until that page's required
questions are answered. A page is skipped if none of its questions apply.

**A question can be asked only when an earlier answer calls for it.** For
example, "What kind of help could you give?" can appear only for members who
answered Yes to "Would you consider volunteering?". Answers to questions that
weren't shown aren't saved. If a rule stops making sense after questions are
reworded or moved, it's removed when you save, and you're told.

**New grid question.** Ask several statements on the same scale in one block,
such as how satisfied members are with meetings, the newsletter and the
website. On a phone, each statement becomes its own list of choices. Each
statement is counted and downloaded as its own column.

**Results can be broken down by any single-choice question.** For example,
choose the age question to see how each age group answered everything else.
There's also a printable summary for board reports, and a line showing how
many invited members have answered.

**Surveys can be duplicated and saved as templates.** Duplicate copies a
survey's questions into a fresh draft. Save as Template keeps them to start
from next year. Two ready-made templates are included: Seminar feedback and
Membership survey. The survey screen also shows the shortcode for putting a
survey on another page.

## [1.5.46] — 2026-09-28

**Surveys have their own place in the menu, and running one takes no
knowledge of pages or the page builder.** Choose Add New Survey, type the
questions, and press Publish. The survey makes its own page and gives you the
link to copy into an email or newsletter. Close Survey stops new answers and
leaves the page up to tell latecomers it has ended. Reopen brings it back at
the same link. Results are on the survey's own Results tab: everyone's
answers added up, how many members have answered out of how many could, a
list of who has taken part, and a spreadsheet download.

**Each member can answer once.** A signed-in member who has answered is
told so instead of being shown the questions again. Two quick presses of
the button can't record two answers.

**Surveys can be anonymous, and are unless you say otherwise.** An anonymous
survey records that a member took part, separately from what they said, and
nothing connects the two. The answers keep no name, email, account or
address, and are dated by day only. The list of who took part has no dates
at all, so an answer can't be matched to a member by the day it arrived. The
spreadsheet is shuffled for the same reason. Once anyone has answered, the
Anonymous setting is locked, because members answered under that promise.
Members see one line above the questions telling them which kind of survey
it is. With Anonymous switched off, each member's name is shown with their
answers.

**Surveys are for members by default.** A survey can be opened to anyone
with the link. The survey screen then says in plain words what that costs:
with no sign-in to check, a browser marker stops casual repeat answers, but
someone determined could answer twice.

**Members-only forms and surveys are now checked when answers arrive, not
only when the page is shown.** Before, a non-member who sent answers straight
to the site, without using the page, had them accepted.

**Members answering on the same network are no longer turned away.** The
limit of ten submissions an hour was counted per internet address, so at a
meeting on the library's wifi the eleventh member to answer was refused.
Signed-in members are now counted individually.

**An agree/disagree scale's wording can now be changed on the Forms screen.**
The box for its choices was hidden for that one question type, so the default
wording couldn't be replaced.

**Spreadsheet downloads no longer log warnings on PHP 8.4.**

## [1.5.45] — 2026-09-23

**Two new question types for asking how strongly people feel.** A star rating
from one to five, and an agree/disagree scale that arrives already worded —
Strongly disagree through Strongly agree — which you can rewrite entirely.
Star ratings report an average alongside the breakdown. Worded scales
deliberately do not: they have an order but no arithmetic, and "3.4 Agree"
would be precision the answers never contained.

Both are built from ordinary radio buttons, so they work with a keyboard,
read correctly aloud, and still work if scripting is off. On a phone the
points stack rather than shrink, with finger-sized targets, because five
labels squeezed onto one line is how a rating scale becomes unanswerable.

**Answers to a dropdown, multiple choice, scale or star question are now
checked against the choices the form actually offered.** Checkbox answers
were already filtered this way; the others took whatever was sent. On a
contact form that was untidy. On a survey it meant a single crafted
submission could invent an answer nobody was ever shown and have it counted
alongside the real ones.

## [1.5.44] — 2026-09-23

**Forms now show you what everybody said, not just what one person said.**
A form has always recorded every answer, but reading them meant opening
submissions one at a time. That answers "what did this person say" when the
question a society is actually asking is "what does the membership want more
of". The submissions screen now opens with a tally: every question, every
choice, counts and percentages, with written answers listed underneath.
Options nobody picked are shown at zero, because nobody choosing the Saturday
workshop is a finding rather than an absence. Questions from an earlier
version of the form keep their answers and are marked as retired.

**A form can now be restricted to members in good standing.** Visitors are
asked to sign in rather than shown an empty space, and the form itself is
never sent to the page. Use it for surveys where only the membership should
have a say.

## [1.5.43] — 2026-09-22

**A donation the giver abandoned no longer reads as money on its way in.**
When somebody opens the payment page and closes it without paying, the card
company holds the attempt open for about a day and then expires it. Nothing in
SocietyPress listened for that, and nothing ever asked, so the donation kept the
"Pending" it was given the moment the page opened — permanently. A treasurer
reading the donations list saw gifts arriving that were never coming, and no
amount of waiting cleared them. Abandoned donations are now marked Expired when
the card company says so.

A nightly check also settles anything still pending after two days by asking the
card company directly rather than waiting to be told. That catches the more
expensive version of the same fault: a real gift that arrived while the
notification link was misconfigured, which until now would have gone unrecorded
and unreceipted. Nothing is ever marked paid without the card company
confirming it against that specific donation.

## [1.5.42] — 2026-09-08

**A stray note in the Store's table definition stopped filling the error log.**
An explanatory comment sat inside the statement that builds the store products
table. WordPress reads that statement a line at a time and has no notion of an
SQL comment, so it took the note for a column and tried to add it to the table
on every single admin page load — failing each time and writing the failure to
the log. The columns themselves were always created correctly and no data was
affected; the note now sits above the statement instead of inside it.

## [1.5.41] — 2026-09-08

**Media Type, Subject and Location now take as many values as an item needs.**
A book about Texas cemeteries during the Civil War is all three subjects, and a
volume can be both a periodical and a rare book, but these fields held one
value each. Catalogers did the only thing available and typed several into the
single box, which the catalog then read as one long value: the public filters
offered "Book, Rare Books" and "Rare Books, Book" as though they were two
different collections, and the subject facets split "Alamo, The" into "Alamo"
and "The" — a subject nobody had chosen.

Each of the three is now a list of tick boxes drawn from the society's own
vocabulary, with a box to narrow a long list by typing and the same "add one
that is not listed" it always had. Filters, the Browse by Collection cards, the
Popular Subjects tags and the admin breakdowns all count individual values, so
a facet means what it says. Existing catalogs are converted on upgrade, and the
conversion consults the society's vocabulary before treating any comma as a
separator, so terms that contain one survive whole.

## [1.5.40] — 2026-09-08

**A reference-only library is no longer asked about lending.** Society
libraries are overwhelmingly reference-only — local history, rare material and
one-of-a-kind manuscripts are consulted on the premises and never leave the
building. SocietyPress assumed the opposite: it labelled every item
"Available", asked a cataloger on each item whether it could be checked out,
and — worst of all — flipped that label to "Checked Out" in red the moment an
item was marked non-lendable, telling a researcher a book was away on loan
when in truth it never leaves the shelf.

Library → Catalog Options now asks the society once whether it lends anything
at all. Left unticked, the per-item checkout box disappears, the Status column
is withdrawn from the public catalog, the item detail panel stops reporting a
loan status, and the admin "Available" tile goes with them. A lending library
ticks the box and the whole set returns, with each item's stored setting
exactly as it was left.

## [1.5.39] — 2026-09-08

**Recording what an item is worth no longer puts it up for sale.** The Store
decided what to offer by looking for a price: any catalog item with a Value
above 0 appeared in the shop. But a library records what an item is worth for
insurance and accession long before anyone considers selling it, and most
societies never sell from the collection at all — so a catalog imported with
its values intact would quietly put thousands of reference books in the shop
window the moment the Store was switched on. Selling is now something a
librarian says explicitly: each item has a "List this item for sale in the
Store" tick box, off unless chosen, and a price is still needed for the
listing to make sense. Societies already running a Store keep every priced
item on sale, so nothing disappears from an existing shop on upgrade.

## [1.5.38] — 2026-09-08

**The library's Category field is gone; Media Type does the job.** A catalog
item carried both a Media Type and a Category, and the two shipped with
near-identical lists — Books, Periodicals, Maps, Microfilm — so a cataloger
had to guess which one to use and often filled in both. Only one of them
earned its place: Media Type can be filtered on in the public catalog and the
admin catalog, drives the Browse by Collection cards, and arrives filled in
from an import. Category could only ever be set by hand, one item at a time,
and nothing anywhere let a researcher or a librarian search by it. Removing
it takes away the guesswork and leaves the field that actually works. The
Library Categories admin screen goes with it, and the catalog page builder
block loses its unusable "Filter by category" setting. Nothing stored is
deleted, so a society that had filled the field in keeps that data.

## [1.5.37] — 2026-09-08

**A new library item no longer assumes it can be checked out.** The "Item can
be checked out" box started ticked, so every book a cataloger added quietly
declared itself lendable. Most genealogical and historical society libraries
are reference-only — local history and rare material does not leave the
building — which made the default wrong for the majority of collections, and
wrong in a way nobody had reason to notice. New items now start unticked; a
lending library ticks the box, and existing items are untouched.

## [1.5.36] — 2026-09-08

**Members-only pages no longer appear in the menu for people who aren't
members.** The menu hid "Members" and "Member Directory" from logged-out
visitors, but it decided by asking whether anyone was signed in — not whether
the person signed in actually belongs to the society. Anyone with a site
account but no membership, a volunteer or a lapsed member among them, saw
those links, followed them, and hit a wall. The menu now asks the same
question the page itself asks, so a link that appears is a link that opens.
This covers the member directory and every page a society has marked
members-only.

**A catalog import now shows what it actually brought in.** The import
reported the number of items and nothing more, so a catalog could arrive
cleanly with only titles and authors — every other column left on "Skip", or
blank in the export — and read as a complete success. Months later the
searching and filtering had nothing to work with and nobody knew why. The
results screen now lists every field alongside the column it came from and
how many items received a value, and says plainly when a field arrived empty
so the mapping can be corrected and the import run again.

## [1.5.35] — 2026-09-08

**The library catalog no longer shows filters that have nothing in them.** A
catalog only carries the details a society actually recorded, and plenty of
collections have never used media types, shelf locations or acquisition codes
at all. Until now the filter dropdowns appeared regardless, offering "All
Types" and nothing else, and the browse panels — Browse by Collection, Popular
Subjects, By Media Type, By Acquisition — stood as headings over empty white
space. Both read as a broken page rather than an empty shelf: researchers
opened a dropdown expecting choices and found none, and librarians assumed the
screen had failed to load. Every one of these controls now appears only once
there is something behind it, on the public catalog and in the admin catalog
alike, so a filter on screen is always a filter that works.

## [1.5.34] — 2026-09-04

**Searching a list no longer throws you back to the top of the page.** These
search boxes sit partway down a page the society wrote themselves, under a
heading and a few paragraphs of explanation. Pressing Search reloaded the page
and the browser landed at the very top, so the results the reader had just
asked for were a long scroll away and looked, for a moment, like nothing had
happened. Every list block now lands on its own results instead: vertical
files, surnames, the library catalog, records, events, resources and documents.
Turning to the next page of results does the same.

Reported against the vertical files, but it was never about vertical files.

---

## [1.5.33] — 2026-09-04

**The cart is back at the right end of the menu bar, and the menu centres in
the space beside it.** Yesterday's fix moved the cart in among the menu items
to stop it dragging a centred menu off-centre. It now holds the right end
again without taking the row's spare width with it, and a menu set to centre
does so inside the space the cart is not using. A theme that left-aligns its
menu is unaffected. Behind the hamburger, where the menu is a stacked list,
the cart is one more row like every other.

---

## [1.5.32] — 2026-09-04

**Album photos are filed under the album they belong to.** The Files screen
grew a folder called Albums the day it was built, but the only thing that ever
landed in it was each album's cover picture — the photos inside the albums were
in Unfiled with everything else, which on a society with a few galleries is
hundreds of pictures in one heap. Every album now has its own folder inside
Albums, holding its photos and its cover, and the folder follows the album when
it is renamed. Adding photos, importing a gallery and approving a Picture Wall
submission all file as they go, and a society that already has albums has them
sorted a few at a time as the admin is used.

Deleting an album no longer leaves a folder named after it: the photos go back
to Unfiled, because deleting an album deletes the grouping, not the pictures.

**Phone numbers read the same everywhere.** A number imported as 2103425242 now
shows as 210-342-5242 in the directory, the member list, the printed roster, the
contact card, the account page and the footer. Only the display changes — the
number is stored exactly as it was typed or imported, so exports still match the
file they came from, and anything that is not a ten-digit number is left alone.

**The shopping cart only appears once there is something in it.** Most people
who visit a society's website are not there to buy anything, and a cart icon on
every page made the site look like a shop first. It shows up the moment
something is added, without a page reload.

**A centred menu stays centred with the store switched on.** The cart was
pinned to the right end of the menu bar, which used up the space a centred menu
needs and pushed it back to the left. The cart now rides at the end of the menu
and sits wherever the society put their menu.

---

## [1.5.31] — 2026-09-03

**Volunteers, officers, committees and openings can be imported from a
spreadsheet.** Three new screens take a .csv, .tsv or .xlsx file, show you what
is in it, let you say what each column holds, and then fill the lists — the
same upload-and-check flow the members, events and library imports already use.

- **Import Volunteers** takes one row per position held. Volunteers, officers
  and committee members are all the same list underneath, so a Role Type column
  is what tells them apart, and it reads Officer, Board, Director, Committee and
  Chair as the right thing without being taught.
- **Import Committees** takes the committee list itself, chair included.
- **Import Openings** takes the positions you are recruiting for.

Everyone named in a file has to be a member already: a name that matches nobody
is reported with its row number rather than quietly turned into a new person,
because that is a typo far more often than it is a stranger. Names are matched
on email first and only then on name, and a name shared by two members is
reported rather than guessed at. Running the same file again updates what is
already there instead of duplicating it, so a spreadsheet can stay the master
copy and be re-imported after edits.

---

## [1.5.30] — 2026-09-03

**The dashboard's columns are even, and the empty strip down the middle is
gone.** The cards were only ever placed in two columns however many you asked
for in Screen Options, and WordPress's own dashboard stylesheet then sized the
first column for the count you picked — so at three columns the left side was
squeezed to make room for a third column that had nothing in it, leaving two
hundred pixels of blank page between the two that did. The cards now spread
across as many columns as you choose, every column is the same width, and the
space between them is one even gutter.

---

## [1.5.29] — 2026-09-03

**The cart count is smaller again.** Down to 14px digits in an 18px pill, still
sitting on the same line against the cart's top edge.

---

## [1.5.28] — 2026-09-03

**A smaller count on the cart.** The number rode high enough on the glyph to
compete with it. It is smaller now, and sits where it did against the cart's
top edge.

---

## [1.5.27] — 2026-09-03

**The cart is the size it should have been, and it sits with your name.** The
glyph and its count were drawn a quarter too large, and the cart sat in the
middle of the menu among the pages. It now sits at the right end of the bar
beside the signed-in member's name, which is where a shopper looks for it.

**The page you are on is no longer inside a box.** The current menu item, and
any item under the pointer, were filled with translucent white — invisible on a
dark header and a pale smudge on a light one, with no setting to turn it off.
Hovering underlines the item instead, which reads the same on any header
colour, and the current page keeps the colour it already had.

**A left-aligned menu now lines up with the logo.** Menu links carry padding so
they stay easy to click, which left the first word sitting eighteen pixels
inside the row while the logo above it sat on the edge. The row is pulled over
by exactly that padding, so the two line up and every click target is the size
it was.

---

## [1.5.27] — 2026-09-03

**The cart sits with your name now, at the size it should be.** The glyph and
its count were drawn about a quarter too large, and the cart sat in the middle
of the menu among the pages because nothing pushed it anywhere else. It moves
to the right end of the bar beside the signed-in member's name, which is where
a shopper looks for it, and the count is sized to sit on the cart rather than
cover it.

**The page you are on is no longer inside a box.** The current menu item, and
any item under the pointer, were filled with translucent white — invisible on a
dark header and a pale smudge on a light one, with no setting to turn it off.
Hovering underlines the item instead, which reads the same on any header
colour, and the current page keeps the colour it already had.

**A left-aligned menu now lines up with the logo.** Menu links carry padding so
they stay easy to click, which left the first word sitting eighteen pixels
inside the row while the logo above it sat on the edge. The row is pulled over
by exactly that padding, so the two line up and every click target keeps its
size.

**The menu no longer crowds the logo.** Society logos often finish with a
descending flourish, and the menu row sat close enough to touch it. There are
three more pixels between them.

---

## [1.5.26] — 2026-09-03

**An update now shows up the first time you load the page.** The offline
support kept a copy of the site's stylesheets and scripts and used the saved
copy before checking for a newer one, so the first visit after an update was
drawn with the previous release's design. Somebody told a volunteer a fix was
live, the volunteer opened the site, and the old thing was still there. Styles
and scripts are fetched fresh now, with the saved copy kept only for when the
network is unreachable. Photos and fonts are still served from the saved copy,
because those don't change within a release.

---

## [1.5.25] — 2026-09-03

**The cart is a symbol now, and the member's name lost its ghost box.** The
word "Cart" is gone from the menu — a shopping-cart glyph is one of the few
symbols a visitor reads without a label, and the word made the item twice as
wide as anything else in the navigation. The name still reaches screen readers.
The cart is centred on the menu line rather than sitting on the text baseline,
and the count rides above it on a pale gold pill outlined in navy, which reads
clearly on a light menu and a dark one alike.

**The signed-in member's name no longer sits in a floating box.** The name and
photo were drawn with a translucent white fill and border, which is only
invisible on a dark header. Every society running a cream, white or otherwise
light header saw a pale rectangle around the member's name that no setting
could switch off. The name is a menu item now, drawn like the rest of them, and
the profile photo is larger.

---

## [1.5.24] — 2026-09-03

**The cart count is bigger and sits on the corner.** The number now rides on a
large gold disc at the top right of the cart, outlined in your menu's own text
colour so it reads clearly whether your menu is light or dark — and the cart
underneath still looks like a cart.

---

## [1.5.23] — 2026-09-03

**The cart icon looks like a cart again.** The number's disc was wider than the
basket it sat in, so the whole thing read as a gold coin with wheels. The count
now sits on the top corner of the cart, where it does not cover it, and carries
a thin outline in your menu's own text colour so it stands out whether your menu
is light or dark. The cart is a little smaller and sits closer to the word.

---

## [1.5.22] — 2026-09-03

**Four fixes to the cart in your menu.** The word "Cart" was heavier than every
other item beside it, and sat a few pixels below them; both now match the rest
of your menu exactly. The cart's wheels rest on the same line the menu text
sits on. And the number of items now has its own gold disc behind it instead of
floating over the cart's white outline, so it can actually be read — on a light
menu or a dark one, in any of the themes. It stretches to a pill if the count
reaches double figures.

---

## [1.5.21] — 2026-09-03

**The cart in your menu is easier to see.** It is now a proper cart symbol with
the number of items sitting inside the basket, the way a shopper expects, and
both are drawn large enough to read without leaning in. The count was
previously sized relative to whatever your theme used for menu text, which on
some themes worked out to about ten pixels.

---

## [1.5.20] — 2026-09-03

**A cart symbol in the menu.** The Cart link now carries a drawn cart icon
alongside the word, and the item count is larger and easier to read.

---

## [1.5.19] — 2026-09-03

**Clearer wording on the sales tax setting.** The checkbox now says "digital
downloads" rather than just "downloads", and the help text spells out that it
means any product you attached a file to. The worked example is a neutral 6.5%
instead of a real city's rate, so nobody reads it as an assumption about where
their society is.

---

## [1.5.18] — 2026-09-03

**Sales tax, if your state asks for it.** Store orders have always had a place
to record tax and have always recorded zero. Settings → Store now takes a rate,
the name your state calls it, and a tick box for leaving downloads alone. Set a
rate and it appears in the cart before anyone commits, on the order, and on the
receipt; leave it at zero — which is right for most societies — and nothing
about your store changes.

Tax is worked out on the items, not on postage, because whether postage is
taxable is one of the things that differs from state to state and guessing on
your behalf would be worse than not guessing. What applies to your society is a
question for your treasurer or your state comptroller; SocietyPress holds the
number they give you and does the arithmetic.

---

## [1.5.17] — 2026-09-03

**Sell a file and the buyer gets it the moment they pay.** Attach a PDF, an
EPUB, a ZIP, a spreadsheet or an image to any store product and it becomes a
download: as soon as the payment clears, the buyer's receipt carries a private
link, good for thirty days and five downloads. No account needed, so a
researcher who bought your surname index at midnight has it at midnight instead
of waiting for a volunteer to email it out.

The file itself never sits on a public address. It is kept in a folder that
refuses web requests outright and is only ever handed over after the link is
checked — so the thing you sell is not quietly downloadable by anyone who
guesses at it.

**And when someone writes in saying their link stopped working**, you can see
exactly what they were given. Every order now lists its downloads, how many
times each has been used and when it runs out, with the link there to copy back
into a reply.

---

## [1.5.16] — 2026-09-03

**Anyone can buy from your store now — no account required.** Until this
release the shop only worked for signed-in members: a visitor who clicked Add
to Cart got no response at all, and the cart page told them to log in first.
That is backwards for a society, because the people buying your cemetery
transcriptions and surname indexes are usually researchers who found you
through a search engine and have no reason to want an account.

A visitor's basket now follows them for thirty days, and they check out with
just a name and an email for the receipt. If they do have a membership, the
cart offers them a chance to sign in for member pricing rather than quietly
charging them full price — and anything already in their basket comes with them
through the login instead of vanishing.

**Orders now record where to send things.** SocietyPress has always had places
to store a shipping address on an order and has never once filled them in, so
no society was ever told where to post what somebody bought. Checkout now asks,
for members and visitors alike, and the answer is saved with the order.

---

## [1.5.15] — 2026-09-03

**The store now has a front door.** SocietyPress has had a working shop for
some time — products, member pricing, card and PayPal checkout, orders, refunds
— and almost nobody could find it. The Store and Cart pages were never among
the pages a new site is given, and the routine that creates those pages stops
the moment a site has any page at all, so no society running SocietyPress has
ever been handed either one. Both are now created for you, and a **Cart** appears
in your main menu with a count of what is in it, on every page of the site.

If you already had a page using the Store or Cart layout, yours is left exactly
as it is.

---

## [1.5.14] — 2026-09-03

**Website > Files works again.** The screen carried a "What is using this file"
panel that was meant to stay out of sight until you asked for it. Its styling
overruled that, so the panel and its full-page dimming layer were sitting over
the Files screen from the moment it loaded — an empty box you had not asked
for, and an invisible sheet over everything behind it that quietly ate every
click. Adding files, opening a folder and ticking a box all did nothing, and
the panel's close button did nothing either, so the only way out was the
browser's back button. The panel now stays down until you open it, closes when
you close it, and Files takes clicks normally.

Marking anything hidden now holds across the whole of SocietyPress, so no other
screen can grow the same fault.

---

## [1.5.13] — 2026-09-02

**Record review learned to tell a list from a mistake.** The first pass of the
new Review check treated every column as free text, so a Book column holding
twelve titles across forty thousand rows had its longest title — "Sexton Burial
Records City Cemetery #7" — reported as an oddity five hundred times over. A
column whose values are drawn from a short list is now recognised as a list, and
judged on whether it is filled in rather than on how long its entries are.

Two more things it was wrong about: a transcriber's aside counted towards the
length of a name, so "Frank [inf of]" looked like a three-word given name and
thousands of good rows were set aside; and a middle initial "E." was read as the
Spanish name particle *e*, which flagged everyone in the index recorded by their
initials. Notes in brackets no longer count towards a name's length, and a
single letter is treated as an initial. On a real 40,548-row cemetery index this
took the queue from 2,279 rows to 872, and what is left are genuine faults —
surnames split mid-word, maiden names stranded in the wrong column.

---

## [1.5.12] — 2026-09-02

**Records → Review finds the rows an import split wrongly.** An index typed up
from a book arrives as one line per entry, and splitting that line into columns
is guesswork — "Abbot Martha Louisa Woodhull" is a surname and three given
names, or a surname and a maiden name, and no importer can tell which. Most
guesses are right. A few hundred in forty thousand are not, and once they are
rows in a table they look exactly like the ones that are.

Every collection now has a Review button. It reads through the collection and
sets aside the rows that look wrong: a column that is filled in on nearly every
other record and empty on this one, a column that normally holds two words
holding five, an entry beginning with De or Van where that is normally part of
the name beside it, a quotation mark opened and never closed, a whole entry that
is a note in brackets rather than a name. Each one is listed with its columns
laid out for editing and two buttons — save the fix, or say it is right as it
is. The count of what is waiting rides on the Review button in the collections
list, because a queue nobody is told about is a queue nobody works.

Nothing here is configured. The checks work out what normal looks like from the
collection itself rather than from any knowledge of what a column is called, so
they apply to a cemetery index, a marriage register or a set of obituaries
without being told which is which. The check runs in slices so a collection of
any size finishes rather than timing out, and it can be run again after a batch
of corrections — rows already accepted stay accepted.

---

## [1.5.11] — 2026-09-02

**The help desk takes screenshots now.** Ask for Help had nowhere to put a
picture, so a volunteer describing a fault had to put the screen into words —
and tickets have arrived saying "got the attached screen" with nothing attached,
leaving the person answering to guess at what the picture would have shown.
Both the form and every reply in the conversation now take files, so a
screenshot can travel in either direction: yours when you file, and yours again
when somebody answering asks to see the screen. Up to five files a message, 5 MB
each, pictures and PDFs. Attaching a screenshot with nothing typed is a
perfectly good reply.

Screenshots of an admin screen are screenshots of members, so these are not put
in the media library, where everything is readable by anyone who knows the
address. They are stored outside it and handed back only to the person who filed
the ticket and whoever answers tickets. The notification email says a file is
waiting rather than carrying it, so nothing leaves the login the rest of the
ticket sits behind.

---

## [1.5.10] — 2026-09-02

**A menu item you add now appears, however deep you put it.** Every theme
decided for itself how many levels of drop down menu it would draw, and the six
of them disagreed — three levels in the SocietyPress theme, two in Ledger and
Parlor, one in Coastline. WordPress does not warn about a menu item nested
deeper than the theme allows. It simply renders nothing for it. So a society
that built Resources → Research → Bexar County Records → the five record pages
watched the record pages vanish from the menu with no error and nothing to
click, and a society that switched to Coastline lost every drop down on the site
at once.

Depth is now unlimited, and no theme sets it any more: all six ask the same
shared function for their navigation, so the six of them cannot drift apart
again. Build the menu your society's material actually needs and it renders.

**Deep menus stay on the screen and stay navigable.** Flyouts open to the right
of their parent, so a menu four or five levels deep used to walk off the edge of
the window — with the level you were reaching for as the part that disappeared.
A flyout with no room on the right now opens to the left instead. In the phone
panel each level is indented one step further than its parent, so level five
reads as level five rather than as more of level two. Every item that opens a
menu announces itself to a screen reader whether or not JavaScript has loaded,
and Escape now closes one level and returns you to the item that opened it,
rather than collapsing the whole menu and making you start over.

---

## [1.5.9] — 2026-09-03

**Records results sort by clicking a column heading, and open A–Z.** A
transcribed collection is imported in the order it was typed — for a cemetery
roster or a surname index, alphabetical — and the search then ordered the
results by the row number the import handed out, newest first. That ran the
whole index backwards: every visitor who arrived before typing anything into the
search box got Z to A.

Results now arrive sorted A–Z on the first column, and every heading that names
a single value is a link — click it to sort by that column, click it again to
reverse, with an arrow marking the column in use. The sort runs across the whole
collection rather than the page on screen, so the first page of a sort by Death
Date holds the earliest dates in the collection and not merely the earliest of
the twenty-five rows already visible. Records with that column empty go last in
both directions, and a column of numbers sorts as numbers — Lot 9 before Lot 10
rather than after Lot 1. On a phone, where the table drops its heading row
entirely, the sort appears as two dropdowns beside the search box.

**A society with one collection now sees that collection's own columns.** The
results table showed a Collection column beside a run-together Summary column
until a collection was chosen from the filter — and a society with a single
collection has no filter to choose from. They were left with a column repeating
the same name next to a column of mashed-together values, neither of which can
be ordered by anything a reader recognizes. Their only collection is now treated
as the chosen one, so the table shows its own field names as columns.

**An import can no longer point two spreadsheet columns at the same field.** The
mapping screen allowed it, and the result was two stored values for one field:
the record editor showed one of them and deleted the other on the next save, and
the detail panel printed whichever came back last. The first column mapped to a
field now keeps it.

---

## [1.5.8] — 2026-09-01

**A record collection can now be searched from any page.** The genealogical
records search was only available as a page-builder widget or on the dedicated
records template. That left out the page most societies actually want it on —
the research page they have already written, with their own table of local
cemeteries and their own notes about which courthouse burned in which year.
Rebuilding that page in the builder to gain a search box is not a trade anyone
makes, so in practice the search stayed where visitors weren't, and the page
went on linking out to a file download instead.

Paste `[societypress_records]` into any page or post and the search appears
there. Add `collection="cemeteries-index"` to search one collection — the slug
or the ID both work — or leave it off to search all of them. Access rules are
unchanged: a members-only collection still asks for a login, wherever the
shortcode sits.

---

## [1.5.7] — 2026-09-01

**Importing a record collection no longer throws away repeated lines.** When a
transcribed index lists the same entry more than once, it usually means what it
says. A sexton's book records "Grant Ira [triplets of]" three times because
three infants were buried; a cemetery volume lists two Groenkes on the same page
with the same name. The record importer treated any row identical to one it had
already seen as a duplicate and skipped it, so those extra burials never
arrived — and the only trace was a "duplicates skipped" number that looked
reassuring. It now counts copies instead of merely noticing them: a collection
takes as many copies as the file offers, while importing the same file a second
time still adds nothing. On a 40,000-row county index this was the difference
between 311 lost records and none.

The import summary now also reports how many identical rows it kept, so a
genuine copy-paste slip is still visible rather than silently doubled.

---

## [1.5.6] — 2026-09-01

**More on the formatting bar, and the same bar everywhere.** Underline,
justify, a Highlight button, a divider line and a special-characters button
(©, ½, é, —) have joined the toolbar above the Content box. The divider and
the special characters were already in SocietyPress, but they sat on a second
row behind the "Toolbar Toggle" button, which there was no reason to know
existed — so in practice they may as well not have been there.

**The Rich Text block on a page now has the full toolbar.** Building a page out
of blocks, the Rich Text block gave you five buttons — bold, italic, two kinds
of list, and a link — while the Content box on the same screen had the Table
menu, the Picture menu, fonts, sizes and colours. Same kind of box, two
different sets of buttons, and no way to tell why. They are now one toolbar.

**Highlight follows your theme.** Highlighted text takes its colour from your
society's accent colour rather than having a colour written into the page, so
a page highlighted under one theme still looks right after you switch to
another one.

---

## [1.5.5] — 2026-08-29

**Importing no longer leaves you with the same tier twice.** SocietyPress
starts with five membership tiers, and an import used to add one for every
plan name in your file without checking whether it already had that tier under
a slightly different word. A society whose export said "Joint" and "Life"
finished the migration with eight tiers — "Joint" sitting beside
"Joint/Family", "Life" beside "Lifetime" — and a tidying job nobody asked for.
Those names are now recognised as the tiers you already have.

**The import tells you what it did to your tier list.** Which tiers it created,
and which names it matched onto tiers you already had, both now appear on the
results screen when the import finishes. Folding one name onto another is a
judgement made on your behalf, so it is said out loud rather than left for you
to find in Settings — and if two of them should have stayed separate, you know
straight away which members to move.

Genuinely different tiers are left alone. Only the five SocietyPress ships with
have alternative names recognised; a society's own "Sustaining", "Patron" or
"Senior" tier is never folded into anything, because putting members on a plan
and a price that isn't theirs would be worse than a duplicate in a list.

---

## [1.5.4] — 2026-08-29

**Imported institutions keep their names.** A library or museum in an ENS
export usually appears as a contact person's name with the institution in the
File Name column, and SocietyPress would only file it as an organization when
the Membership Type column said the exact word "Organization." Societies write
"Institutional," or "Corporate," or "Non-Profit" — and when they did, the
institution's name was thrown away during the import with no error and nothing
in the log to notice. The import now recognises the ordinary ways of saying
the same thing.

**And when it still doesn't recognise the word, it says so.** Any row that
carried an organization name the import decided not to use is now counted on
the results screen, along with the Membership Type values it saw, so a society
using its own vocabulary is told which rows to look at rather than finding out
months later that the library is filed under its librarian. Correcting those
rows and importing the file again is safe — a second import updates the same
members instead of duplicating them.

---

## [1.5.3] — 2026-08-29

**The store's page-size control is three buttons instead of a box to type in.**
Choosing how many items to see at once no longer means typing a number and
pressing Go, and no longer means knowing that zero is the way to ask for
everything. The store now offers 20, 50 and All as buttons, with the current
one highlighted. The buttons appear only when the catalog runs past two pages
at the default size — a store with forty items or fewer shows just the page
links, since a page-length choice on a list that short is one more thing to
read for no gain.

---

## [1.5.2] — 2026-08-29

Removes a private domain reference from the shipped plugin and repairs the
build-time scanner that was supposed to have caught it.

**A code comment named a private development site.** A comment explaining the
affiliation-logo safety net cited the maintainer's own test site by name to
illustrate the case it guards against. The illustration was never necessary —
the sentence makes its point better in general terms, since any society that
has customized its footer is in exactly that position — and the name had
shipped inside every release since 1.1.11. The comment now describes the case
without naming anyone.

**The leak scanner had never run.** `build-softaculous.sh` announced
"Scanning for data leaks..." on every build and checked nothing, in three
independent ways: it read its pattern list from a local configuration file that
had never been created, so the list was empty and a guard skipped the scan
entirely; it looked only at the plugin file, never at the parent theme or the
five child themes that ship in the same bundle; and it recorded a hit in a
variable that nothing ever read, so even a detected leak printed a warning and
let the build succeed. The scanner now refuses to build when it has no patterns
configured, scans everything that ships, and exits non-zero on a hit. A scanner
that cannot fail the build is decoration.

**The Softaculous package was missing its wordmark.** `info.xml` opens its
catalog description with an inline `logo.png` that did not exist, so the listing
would have rendered a broken image against its own text. It is a separate file
from the square catalog icon and keeps its literal name rather than taking the
assigned script ID, which is why it went unnoticed.

---

## [1.5.1] — 2026-08-28

Repairs the Softaculous package, which had drifted far enough from both the
product and Softaculous's actual file format that a one-click install would
have produced a half-working site.

**The install bundle was missing the plugin's assets.** The builder copied
`societypress.php` and the translations but not `assets/`, so every Softaculous
install would have shipped without the PWA icons and favicons and without the
CSS and JS behind the gallery viewer, the events pages, the editor table, the
searchable select and the leadership search. The builder now copies them, and
refuses to build at all if they are absent rather than quietly producing a
broken bundle.

**The package files were written against a schema that does not exist.**
Softaculous ignores tags it does not recognise without reporting anything, so
the catalog entry would have appeared with no description, no version and no
PHP requirement, and the installation form would have been empty. The metadata,
install form and upgrade form have been rewritten against the shipped
WordPress package, and the file index rewritten in the plain-text format
Softaculous actually reads.

**Installs no longer hide themselves from search engines.** The installer
forced the "discourage search engines" setting on for every new site, and the
switch that undoes it is buried three menus deep where a volunteer will never
find it. A society exists to be found, so the install form now asks, and
defaults to visible.

**The database table prefix is honoured.** It was hardcoded to `wp_`, which
meant two SocietyPress sites could never share one database. The install form
now offers the prefix and the installer uses it.

**Smaller things.** The install form gained a site tagline field, so a new site
no longer launches carrying WordPress's "Just another WordPress site"
placeholder. Child themes are no longer excluded from upgrades — they ship as
part of one versioned set, and holding them back was what made the Theme
Gallery offer an update that installed and then reappeared forever. The
declared install footprint is now measured from a real build rather than
guessed, and the builder warns when it falls behind.

---

## [1.5.0] — 2026-08-28

The first release SocietyPress considers finished.

Everything a genealogical or historical society needs to run online, in one
free, GPL-licensed WordPress product: members and dues, events and
registrations, a library catalog, record collections, newsletters, blast email,
donations, a store, committees and meetings, ballots, volunteers, documents,
photo galleries, lineage programs, research help, and a help desk of its own.
Eighteen optional modules on top of Members and Finances, which are always
available, so a society runs the parts it actually uses.

**For the volunteer who has to operate it.** A page builder rather than a
theme editor. A setup wizard on first run. Every module screen tells you when
the public cannot see it yet and offers to make the page — and then to put it
in your menu. Nothing that renders is hardcoded: every visible string is
editable from the admin by somebody with no technical background.

**For the society that is moving.** A migration path from EasyNetSites that
reads their export column by column, a handbook that names every field and what
it becomes, and three ways to back out if it goes wrong.

**For the society that outgrows the look.** Five child themes ship with the
product. The Theme Exchange adds saved looks and bundles from other societies,
and full child themes that have been read line by line before they carry a
badge.

**Under it.** 77 custom tables, ~107 AJAX endpoints, XSalsa20-Poly1305
encryption for street addresses and extra phone numbers, GDPR exporters and erasers, a PWA, and
~7,900 translatable strings with templates for the plugin and parent theme.

**What it tells us.** Once a week an install sends its society name, website
address and version, and nothing else. Settings → Privacy shows exactly what
went and says plainly that there is no switch.

The development history that led here is archived in
[CHANGELOG-1.x.md](CHANGELOG-1.x.md).

