# AI Assistant

A chat box on your website that answers visitors' questions out of your own site — your calendar, your library catalog, your newsletters, your pages. It also gives the volunteers who run the site a help screen called **Ask SocietyPress**, which knows how *this* installation is set up rather than reciting a generic manual.

Two things to know before you start. You supply your own key from Anthropic, and you pay Anthropic directly for every question asked — SocietyPress never sees the traffic and never bills you for it. And the assistant can only answer; it cannot change anything on your site, for anybody, ever.

## Setting it up

**Settings → AI Assistant.** You can open this screen before switching the feature on, so set it up first and turn it on when you're happy.

1. **Anthropic API Key.** Create one at console.anthropic.com and paste it in. It's stored encrypted, the same way your payment keys are. Once a key is saved the box shows dots — leave it blank to keep the key you have, and tick **Remove the saved key and switch the assistant off** if you want it gone.
2. **Model.** Leave this on **Claude Haiku 5.5** unless you have a reason not to. The screen lists what each one costs per million words in and out, so you can compare before you choose. Sonnet is better at questions needing judgement and costs about twenty times as much; Opus is the most careful and the most willing to say it doesn't know.
3. **Show the assistant to.** Everyone visiting the website, logged-in members only, or nobody.
4. Check your limits under **Cost controls** (below), then press **Save Settings**.
5. **Settings → Features** — make sure **AI Assistant** is on. It arrives switched on, but with no key it can't answer anything, so nothing appears on your site until step 1 is done.

If you'd rather not have a live key sitting in the database, your host can define `SOCIETYPRESS_ANTHROPIC_KEY` in `wp-config.php` instead. The settings screen then says the key is set on the server and stops offering to edit it.

## Where it appears

With **Show the assistant to** set to everyone or to members, a chat button sits in the bottom corner of every page.

To put it on one page instead — an "Ask us" page, say — set **Show the assistant to** to **Nobody** and add this to the page:

```
[societypress_ai_assistant]
```

That hides the floating button everywhere but leaves the assistant working wherever you place it. A page carrying the shortcode never shows the floating button as well, so the two don't collide.

## Making it sound like yours

- **What to call it** is the label on the chat button. The default is "Ask the Society".
- **Button icon** offers a speech bubble, a leaf, a tree and a family tree, drawn on screen so you can see what you're picking rather than guessing from a name. A leaf or a tree says the assistant belongs to a genealogical society; the bubble just says it's a chat.
- **Opening message** is what it says before anyone types. Naming two or three things it's good at gets you far better questions than "how can I help?".
- **Small print** sits under the title so visitors know they're talking to software before they start. Leave it blank for the standard wording.
- **Things it should always know** is the most useful box on the screen. Put in the facts that aren't written anywhere on the site but come up constantly: where to park, that the library closes in August, that research requests go to a particular officer. The assistant reads this with every single question.

## What it can and can't see

**It can read** your events calendar, your library catalog, your resource links, your newsletter archive and your published pages. It also gets your society's name, postal address, telephone and contact email from your settings, plus whatever you typed into **Things it should always know**.

Members-only events follow the same rule they follow everywhere else: a logged-in member asking about one gets an answer, and a visitor asking the same question doesn't.

**It never gets your member directory.** Not when the assistant is public, and not when you've limited it to logged-in members either. Member records are held back whatever the setting, because the assistant answers in a box a stranger can type into.

**It cannot do anything.** It has no ability to change a setting, send an email, edit a page or delete a record. The worst a bad answer can do is be wrong.

## Cost controls

Three settings decide the worst case on the society's credit card:

- **Questions per person, per hour** — 12 by default. A real conversation is rarely longer than that, and this is what stops one visitor monopolizing the assistant.
- **Questions across the whole site, per day** — 100 by default. This is the ceiling a crawler or a bad week can't exceed. Once it's reached, visitors are told to try again tomorrow. Volunteers asking through **Ask SocietyPress** don't count toward it.
- **How hard it thinks** — Quick, Balanced or Thorough, for the public assistant. Quick is right for looking things up on your own site. Raise it only if answers feel thin.

**The last 30 days** appears at the top of the settings screen once anyone has used the assistant: how many questions, how many tokens, and an estimated cost. Treat it as a guide, not an invoice — it prices everything at the model you have selected now, so a month where you switched models will read roughly right rather than exactly right. Anthropic's own console is the authority on what you owe.

## What visitors have been asking

The bottom of the settings screen lists the last 25 public questions.

This is often the most valuable thing the assistant produces. The same question coming up again and again almost always means the answer *is* on your site but nobody can find it — and that's worth fixing on the page rather than leaving the assistant to paper over.

**Keep conversations for** sets how long these are held, 90 days by default and a week at the least. Older ones are deleted for you. They're included in member data exports and erasures, so a member who asks for their data gets their questions too.

## Ask SocietyPress — help for the volunteers

**Help Desk → Ask SocietyPress** in the sidebar.

This one is for the people running the site, not for visitors. Ask it how to do something and it answers for *your* site: which features are switched on here, and which screens you're allowed to open. If you come to it straight from another SocietyPress screen it notices which one, so "how do I change this?" usually works without explaining where you were.

It gives steps. It can't carry them out, so nothing it suggests happens until you do it.

Turn it off with **Help for volunteers** on the settings screen. The menu entry also hides itself whenever there's no key saved, rather than leading to a screen that can only apologize.

## If something looks wrong

**No chat button on the site.** Check, in this order: is **AI Assistant** on under Settings → Features; is a key saved; is **Show the assistant to** set to Nobody; and if you set it to members only, are you looking while logged out? A page carrying the shortcode also won't show the floating button — that's deliberate.

**"Ask SocietyPress" isn't in the menu.** Either no key is saved, or **Help for volunteers** is unticked. The entry is hidden rather than shown broken.

**Visitors get told to come back tomorrow.** The daily limit has been reached. Raise **Questions across the whole site, per day**, or leave it — that's the limit doing its job.

**"The assistant is not available right now."** The feature has been switched off, or the key was removed, since that page was loaded.

**"This page has been open a while and the security check expired."** Exactly that. Reload the page and ask again.

**It can't find something that is on the site.** It searches published content, so a page still in draft isn't there to find, and a cancelled event is deliberately left out. It reads a newsletter's title and description, not the words inside the PDF. Putting the fact into **Things it should always know** is the fix for anything it ought to know but can't look up.

**Answers are shallow.** Raise **How hard it thinks** one step, or move up a model. Do one at a time so you can see which helped.

**It costs more than you expected.** Look at **The last 30 days**, then lower the two limits and make sure you're on Haiku. Most societies don't need more.
