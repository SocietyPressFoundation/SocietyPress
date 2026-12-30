# Stripe for Treasurers

If your society takes card payments on its website, the money goes through Stripe before it reaches your bank. This guide is for the treasurer who has never used Stripe. It covers only the parts you'll actually touch: where the money is, when it arrives, how to match it to your books, and how to give money back. Setting up Stripe in the first place is the webmaster's job (see [Donations](donations.md), "Before you start").

## The one idea to hold onto

**SocietyPress keeps your records. Stripe moves your money.**

- SocietyPress knows *who* paid and *what for* — Jane Smith, 2027 dues; Bob Jones, library fund donation.
- Stripe knows *the money itself* — the card charge, the fee Stripe kept, and when the rest went to your bank.

You'll use both. Most weeks, you'll only need SocietyPress.

## How to get into Stripe

Ask whoever set up the Stripe account to invite you. In Stripe, they go to **Settings**, find the **Team** section, and add your email. Ask for a role that lets you see payments and payouts and issue refunds, but not change the bank account — that should stay with one or two people.

Don't share one login between officers. Each person gets their own, so Stripe keeps a record of who did what, and you can remove someone cleanly when their term ends.

Stripe also has a phone app (search "Stripe Dashboard" in the App Store or Google Play) if you'd like to check deposits without a computer.

## How the money gets to your bank

1. A member pays on your website.
2. Stripe takes its processing fee off the top. The rest sits in your Stripe **balance** for a couple of business days while the payment settles.
3. Stripe sends it to your bank in a **payout**. By default that's daily; you can change it to weekly, monthly, or manual on the **Payouts** page in Stripe.

Two things surprise every new treasurer:

- **The very first payout takes 7 to 14 days.** That's normal. After that, it settles into the schedule.
- **Payouts are bundled.** One deposit on your bank statement can be ten members' dues added together, minus ten fees. That's why the deposit never matches any single payment.

If your bank statement and SocietyPress don't agree, the difference is almost always Stripe's fees. Fees are a real expense — record them as one.

## How to see what came in (SocietyPress)

**Money → Payment History.** Everything you've received, online or by hand: dues, donations, store orders and event fees. The boxes at the top total each category. Click one to see only its payments.

- Filter by **Category**, **Method**, or date range to narrow it down — "every Stripe payment in March," for instance.
- Click **Income Categories** to rename a category, add your own, or choose where each kind of event's fees are counted.
- Click **Export CSV** to get a spreadsheet for your books or your board report.

The amounts here are what members *paid*, before Stripe's fee. That's the right number for "income" in your books.

For donations specifically, **Money → Donations** has the full list with campaigns and receipts. For a once-a-year summary, **Reports → Annual Report**.

## How to match a bank deposit to payments (Stripe)

When you need to know exactly what was in one deposit:

1. In Stripe, go to **Balances**, then **Payouts**.
2. Click the payout whose date and amount match your bank statement.
3. Stripe lists every payment in it, each fee, and the total that went to your bank.

That list is your proof for the deposit. Export it if your auditor or finance committee wants it.

## How to give someone their money back

Do it from SocietyPress. Where you start depends on what they paid for:

- **Dues or another member payment:** **Money → Payment History**, find the payment, click **Refund**. The amount is filled in with the whole payment; change it if you're only giving part back. Click **Refund** again and confirm.
- **A donation:** **Money → Donations**, click **Refund** on the donation, check the amount, and click **Refund**.
- **Event registration:** **Events**, open the event, find the person in the registrations list, and click the refund button.
- **Store order:** **Money → Store Orders**, open the order, and click **Refund**.

The money goes back to the card it came from. SocietyPress adds a minus line for it, so your totals stay right. The original payment stays on the list, too, so you can see both.

**Refunding dues doesn't end anyone's membership.** People get refunds for paying twice or picking the wrong level. If the person really is leaving, change their status on their member record.

**Refunded on the Stripe website instead?** That's fine. Stripe tells SocietyPress, the same minus line appears on its own, and you get an email about it.

Refunds take a few business days to show on the card holder's statement. Stripe generally does **not** give back its original fee on a refunded payment, so a refund costs the society a little.

## How to cancel someone's monthly donation

A member who gives monthly or yearly has a **subscription** in Stripe. To stop it:

1. In Stripe, go to **Customers** and search for the donor's name or email.
2. Open their subscription and cancel it.

SocietyPress hears about the cancellation automatically and stops expecting further gifts.

## What Stripe doesn't do (SocietyPress does)

- **Donation receipts.** SocietyPress emails a receipt the moment a donation goes through. Stripe's own email receipts aren't tax receipts.
- **Who's a member, who's paid dues, who owes.** That's all in **Members** and **Payment History**.
- **Checks and cash.** Stripe never sees these. Record them in **Money → Payment History → Record Payment** (dues and other payments) or **Money → Donations → Record Donation** (gifts), so your books are complete in one place.

## If something looks wrong

**A payment shows in SocietyPress but no deposit came.** Check the payout schedule in Stripe. If it's set to manual, money waits in your Stripe balance until someone clicks to pay it out. If it's your very first payment, wait out the 7 to 14 days.

**A deposit is smaller than the payments added up.** Stripe's fees, or a refund taken out of that day's money. Open the payout in Stripe — it shows both.

**You get an email about a "dispute."** A card holder told their bank they didn't recognize the charge. Stripe pulls the money back while it's sorted out and charges a dispute fee. SocietyPress marks the payment **Disputed** and emails you the deadline. Answer it in Stripe before then, and include what SocietyPress has on that person: their membership record, the receipt email, the event registration. Often the member simply didn't recognize the society's name on their statement. If the bank sides with the card holder, SocietyPress records the money as refunded. If it sides with you, the Disputed mark goes away.

**A refund or dispute email says SocietyPress "couldn't match" it.** The payment is one SocietyPress has no record of, often a very old one. Open it in Stripe to see who it was, and record it by hand.

**You've changed banks.** Changing the bank account in Stripe is a security-sensitive change. Do it in Stripe under the payout settings, and expect Stripe to ask you to confirm who you are.

**Members want to know why "STRIPE" or a strange name is on their statement.** Ask your webmaster to set the **statement descriptor** in Stripe to something members will recognize, like your society's name.

## Related guides

- [Donations](donations.md) — the donate form, campaigns, and receipts
- [Store](store.md) — selling publications and merchandise
- [Events](events.md) — paid registration
- [Glossary](glossary.md) — plain-English definitions
