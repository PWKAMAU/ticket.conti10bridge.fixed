# Resend approval email and QR gate pass setup

## Required Vercel environment variables

- `RESEND_API_KEY` — create a fresh key in Resend. Never place it in GitHub or frontend JavaScript.
- `RESEND_FROM_EMAIL` — example: `Nakuru Business Connect <tickets@notifications.conti10bridge.com>`
- `RESEND_REPLY_TO` — example: `conti10bridgegroup@gmail.com`
- `APP_URL` — `https://ticket.conti10bridge.com`

Optional event content variables: `EVENT_NAME`, `EVENT_DATE`, `EVENT_TIME`, `EVENT_VENUE`, and `EVENT_DESCRIPTION`.

## Resend domain

1. In Resend, add and verify a sending domain. A subdomain such as `notifications.conti10bridge.com` is recommended.
2. Copy the DNS records shown by Resend into the DNS manager for `conti10bridge.com`.
3. Wait for the domain to show Verified.
4. Add `RESEND_FROM_EMAIL` using an address at that verified domain.
5. Add all variables in Vercel for Production and Preview, then redeploy.

## Admin workflow

1. Open `/AdminLogin`.
2. Review a pending booking and payment suffix.
3. Click **Review & approve**.
4. Edit the subject/message and inspect the preview.
5. Click **Approve & send email**.
6. The record is approved, a secure QR gate token is generated, and Resend sends the branded confirmation.
7. The QR opens `/GatePass?token=...`, which verifies live against Neon and displays the attendee name with a green approved sign.

If delivery fails, the registration remains approved and the dashboard shows the failure. Use **Preview / resend email** after fixing the Resend configuration.
