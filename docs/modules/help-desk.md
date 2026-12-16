# Help Desk

A place for your volunteers to say "this is broken", "can we have this?" or "how do I do this?", and for whoever looks after the website to answer them. Each one becomes a ticket with a conversation attached, and replies are emailed both ways so nobody has to remember to check.

It's for the people who work on the site, not for the public. Visitors and ordinary members never see any of it.

## Reporting something

There are four ways in, and they all land in the same place:

- **Report a Problem** near the bottom of the SocietyPress sidebar, beside View Site and Log Out.
- A small **Report a problem** button in the bottom-left corner of the public site — only people who can file tickets ever see it.
- **Report a problem** in the WordPress toolbar, if your society turns the toolbar on.
- **Help Desk → Ask for Help** in the sidebar.

Use one of the first three when you're looking at the problem. They quietly record which page you were on and how big your browser window was, which saves the most tedious part of the conversation — and catches the kind of fault that only happens on a phone, which nobody ever thinks to mention.

Then the form asks **what kind of thing is this?** and the rest of the questions change to match:

- **Something is broken** — sum it up in one line, where you saw it, what happened, what you expected instead, and how much it's affecting you.
- **I want something added or changed** — your idea, where it would go, and how much it would help.
- **I have a question** — your question and which page it's about.

You don't have to know what version you're running or what browser you use. That's all recorded for you.

**Attach a picture.** Up to five files, 20 MB each, pictures and PDFs. A photo of the screen usually explains a fault faster than a paragraph describing it. Only you and whoever answers can see them.

Press **Send it**. Everyone who can answer tickets gets an email straight away.

## Answering tickets

**Help Desk** in the sidebar lists everything, newest activity first: what it's about, what kind it is, who asked, where it stands, and when it was last touched.

Volunteers see only their own tickets here. Anyone who can change SocietyPress settings sees all of them.

Open a ticket and you get the original report, the whole conversation, and a box to reply in. Underneath it, **What they were running** lists the page and screen they were on, their browser window and screen size, which features are switched on, and the SocietyPress, theme, WordPress, PHP and browser versions — gathered rather than asked for.

**Where it stands** sets the status, and changing it emails the person who asked:

- **New** — nobody has picked it up.
- **Being looked at** — somebody has.
- **Waiting on you** — you've asked the reporter a question and need their answer.
- **Done** — fixed, or answered.
- **Not doing** — a decision, not an oversight. Say why in your reply; it's the one status that needs an explanation.

You can reply, change the status, or both at once.

### From the command line

If the person who looks after your website works over SSH, WP-CLI can do the same job. Replies and status changes made this way email the reporter, just as the screen does.

```
wp sp-tickets list
wp sp-tickets show 12
wp sp-tickets reply 12 --user=jane --message="Fixed." --status=done
wp sp-tickets status 12 progress --user=jane
```

## Sending a fault to the SocietyPress team

If a ticket looks like a fault in SocietyPress itself rather than something particular to your site, the ticket screen offers **Tell the SocietyPress team**.

What goes: your society's name and website address, the kind of ticket, the title, the description, what was expected, the impact, the page it was seen on, and everything listed under **What they were running**. Read the description first: if somebody typed a member's name or details into it, those go too.

What never goes: the name or email of whoever reported it, and any attachments. Who noticed a fault is no part of fixing it.

Each ticket can be sent once. If it won't send, nothing is lost — try again later.

## Turning it off

**Settings → Features → Help Desk.** It arrives switched on.

With it off, the menu entry and every report button disappear. Existing tickets aren't deleted; they come back if you switch it on again.

## Who can do what

- **File a ticket and see their own:** anyone signed in who can open SocietyPress screens at all.
- **See every ticket, reply, set the status, and send a fault upstream:** anyone who can change SocietyPress settings, plus full WordPress administrators.
- **Everyone else, including ordinary members and the public:** nothing. They see no buttons and no tickets.

Tickets are personal data, since they're tied to the account that filed them. They're covered by the WordPress export and erasure tools. Erasure is worth understanding: the ticket survives with the reporter scrubbed out of it, rather than being deleted. The society acted on that report, and possibly sent it upstream — removing it would destroy the history of a bug rather than the identity of a person.

## If something looks wrong

**No Report a Problem button anywhere.** Check **Settings → Features → Help Desk** is on. Then check you're signed in — the buttons only appear for people who can open SocietyPress screens, which is the point of them.

**A volunteer says they can't see their ticket.** They can see their own, so either they're signed in as somebody else, or the ticket was never sent. An empty Help Desk screen says which case you're in.

**Nobody got the email.** The ticket is still there — email is the notification, not the record. If no SocietyPress email is arriving on your site, the fix is in [Email Setup](email-setup.md), not here.

**An attachment was refused.** The screen says which file and why. Pictures and PDFs only, 20 MB each, five per message. A video needs a link instead.

**The page address wasn't recorded.** That only gets picked up when you use one of the buttons on the page itself. Starting from **Ask for Help** in the menu means there's no page to record — type where you saw it into the form.

**Tell the SocietyPress team won't send.** It needs to reach the internet from your server, so a host that blocks outbound connections will stop it. Nothing is lost when it fails, and the ticket stays as it is on your own site.
