# Security notes

How the website and dashboard protect the company's data, what the team must
do to keep it that way, and the limits that remain. No website can be made
impossible to break into; these measures reduce the risk and limit the damage
if something goes wrong.

## Signing in

- The dashboard lives at a private address (`JPOS_ADMIN_PATH`) that is not
  linked from the website, and its pages ask search engines not to index them.
  The address is a first barrier only; every page still needs a signed in,
  verified and active account.
- Accounts are created by invitation only. There is no public sign up.
- Passwords need at least 12 characters with upper and lower case letters, a
  number and a symbol. In production a new password is also checked against
  the public list of leaked passwords. Only the first five characters of its
  hash are sent for that check, never the password.
- Two step sign in with an authenticator app is available to everyone and can
  be made compulsory with `JPOS_REQUIRE_TWO_FACTOR=true`.
- Sign in and two step codes allow five tries a minute. Password reset emails
  are limited per visitor and per address.
- Team, roles, backups and the account page ask for the password again if it
  was not entered in the last fifteen minutes.
- Deactivating someone ends their access on their next click. Each person can
  see their signed in devices and sign the others out.

## Who can do what

- Five roles start with the access their job needs. A manager only sees
  enquiries for their own division.
- Nobody can change their own access, only a Super Admin can change a Super
  Admin, and nobody can give out a role or permission they do not hold. There
  is always at least one active Super Admin.
- Every change made in the dashboard is written to the audit log with who did
  it, when and what changed. The log cannot be edited from the dashboard.

## Data from visitors

- Every form is validated on the server and protected against cross site
  request forgery. Public forms and WhatsApp taps are rate limited.
- Visitor text is always escaped, on the website, in the dashboard and in
  emails, so it cannot add links or scripts.
- Uploaded photos are decoded and saved again as new images, which drops
  anything hidden in the original file. Only JPEG, PNG and WebP photos and PDF
  documents are accepted, and they are stored under random names.
- Enquiry exports are protected against spreadsheet formula tricks.
- Emails never contain passwords. The SMTP password lives only in the
  server's `.env` file and is never stored in the database.

## Server

- Responses carry a Content Security Policy, `X-Content-Type-Options`,
  `X-Frame-Options`, a referrer policy and, over HTTPS in production, HSTS.
- Session cookies are HTTP only and should be marked secure in production
  (`SESSION_SECURE_COOKIE=true`).
- `php artisan jpos:check` and **Settings → System** show whether debug mode,
  HTTPS, email, the queue, the scheduler and two step sign in are set up.

## What the team must do

- Keep `.env` private and never commit it. If it may have been seen by
  someone else, change the database and SMTP passwords and run
  `php artisan key:generate` (everyone will need to sign in again).
- Keep `APP_DEBUG=false` on the live site.
- Turn on two step sign in, then make it compulsory.
- Deactivate accounts as soon as someone leaves.
- Download a backup regularly and keep it somewhere private: backups include
  team accounts with their encrypted passwords and two step secrets.
- Keep PHP and the packages up to date (`composer update` on a copy first,
  then run the tests).

## Known limits

- The Content Security Policy still allows `unsafe-eval` for scripts, which
  the interface library needs in its standard build. Moving to its CSP build
  would remove this; it is the main hardening step still open.
- Backups are not encrypted inside the zip file; they rely on the server's
  private storage and on the password check before download.
- Restoring a backup is only possible from the server's command line, on
  purpose.
