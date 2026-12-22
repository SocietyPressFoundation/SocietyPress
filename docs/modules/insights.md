# Insights

One page that answers the question every board asks: "How are we doing?" It pulls a headline number from every feature you use — active members, events held, volunteer hours, money raised, newsletters published — and shows them side by side for the time window you pick.

Members never see it. Features you've turned off under **Settings → Features** don't appear.

## How to open it

**Reports → How We're Doing.**

If it isn't in your sidebar, your account needs the **Reports** access area. Administrators always have it; for anyone else, see [User Access](user-access.md).

## How to read the page

Each card shows the feature, a big number for the chosen window, a line saying what it counts, and a small line chart showing how it moved across the window.

The numbers count only what's actually recorded. If your records only go back three months, a year's window shows three months' worth.

## How to change the time window

Use **Time window** at the top:

- **Last 30 days** — what's changed since the last board meeting.
- **Last 90 days** — the default; this quarter's trend.
- **Last 365 days** — the past year.
- **This fiscal year** — from the start of your society's year to today.
- **Last fiscal year** — the whole of the previous year, for comparison.

Your society's year starts in the month set as **Period Starts** under **Settings → Membership** (July unless you change it). Every card uses the same window.

## What each card counts

| Feature | Number |
|---|---|
| Members | Active members — members who signed in, or whose page views were logged, during the window |
| Events | Events held |
| Library | Catalog items added |
| Newsletters | Issues published |
| Resource Links | Links added |
| Volunteers | Volunteer hours logged |
| Store | Orders placed |
| Records | Records added |
| Donations | Total raised |
| Email | Emails sent to members |
| Photos | Photos uploaded |
| Research Help | Questions asked |
| Documents | Documents uploaded |
| Voting | Ballots opened |
| Lineage Programs | Applications received |
| Paid Research | Cases opened |

## Website Visitors

**Reports → Website Visitors** shows how many people come to your website. You can look at the last 7, 30 or 90 days, or 12 months. It needs no Google account and no setup.

You see visitors, pages viewed, a chart by day, your most-viewed pages, where people came from, and whether they used a phone, tablet or computer.

A person counts once a day in each browser they use. Administrators and known robots are left out. SocietyPress keeps only totals, never who visited, and sets no cookie for this. Counting starts the day you update, so earlier visits aren't included.

To stop counting, untick **Count visits to this website** under **Settings → Site Basics**.

## Records to Check

**Reports → Records to Check** lists records that might have been typed wrong, and says why each one is there:

- Payments and donations of $1,000 or more, or dated before 1990 or in the future.
- Library items worth $500 or more, or with a value that matches the year they were published.
- Members marked lapsed who are paid up, and groups of ten or more who all joined on the same day. That's usually the day of an import.
- People filed under a committee that isn't on the Committees screen.

Choose **Fix it** to open the record. Choose **It's fine** if it's right, and it comes off the list for everyone. It comes back only if the amount, date or other detail that put it there changes. To undo an **It's fine**, open **records marked as fine** under the list and choose **Put it back**.

A payment in Payment History can't be edited. If one is wrong, delete it there and record it again.

You see only the kinds of record your account can already edit. If you can edit none of them, the screen isn't in your menu. The dollar limits are at the bottom of the screen; enter 0 to stop checking amounts.

## If something looks wrong

**Active members looks low.** It counts members who signed in during the window. If you also turn on **Log Page Views** under **Settings → Privacy → Activity Logging**, members who stay signed in between visits are counted too. How long those page views are kept is set there as well; a short retention limits how far back the count can see.

**This fiscal year looks wrong.** Check **Period Starts** under **Settings → Membership**. Many societies run July to June; others use the calendar year.

**A feature you use isn't showing.** Check it's turned on under **Settings → Features**.

**Total raised looks too low.** Failed, pending, cancelled and refunded donations aren't counted. A card payment that stays pending usually means Stripe couldn't reach your site to confirm it — check the Webhook Signing Secret under **Settings → Payments**, and look for the gift under **Money → Donations**.

## Related guides

- [User Access](user-access.md) — who can see this page
- [Donations](donations.md) — what counts toward Total raised
- [Governance](governance.md) — how volunteer hours are logged
