# Deploying the website

This guide covers deploying the website and its dashboard to shared or cloud
hosting with SSH access. The company's chosen host is HostBeak. Its control
panel labels are not reproduced here: where a step says "in the control
panel", use the matching HostBeak option, and confirm the items in section 1
with HostBeak support before starting.

## 1. Confirm with HostBeak

| Item | Needed |
|------|--------|
| SSH | SSH access switched on, plus the SSH host, port and username (in the HostBeak control panel, or ask support) |
| PHP | 8.4 or newer (the version required in `composer.json`), for the website **and** for `php` on the command line |
| PHP extensions | ctype, curl, fileinfo, gd, mbstring, openssl, pdo_mysql, tokenizer, xml, zip |
| Composer | Available over SSH, or installable in your home folder |
| Git | Available over SSH |
| Database | One MySQL or MariaDB database and user |
| Cron | A cron job that can run every minute |
| Email | The `noreply@` mailbox and its password (see section 5) |
| SSL | A certificate for the domain, with HTTPS forced |
| Document root | The ability to point the domain at a folder, or to replace `public_html` with a link |

Note each answer before going on. If cron cannot run every minute, emails are
still saved and logged but are sent only when the scheduler runs.

## 2. Connect over SSH

On your computer (PowerShell on Windows, Terminal on a Mac), create a key once
if you do not have one, and add the **public** key (`.pub`) to SSH access in
the HostBeak control panel:

```bash
ssh-keygen -t ed25519 -C "jpos deploy"
```

Then connect, replacing the values with the ones HostBeak gives you:

```bash
ssh -p PORT USERNAME@SSH-HOST
```

Once connected, check the server's tools:

```bash
php -v            # must match the version in composer.json
composer -V
git --version
```

The website needs PHP 8.4 or newer. If `php -v` shows 8.3 or older, choose
PHP 8.4 for the domain in the HostBeak control panel and connect again. If the
command line still shows the old version, ask HostBeak for the path of the
8.4 binary and use that path wherever this guide says `php`, including the
cron job.

If `composer -V` fails, install Composer in your home folder:

```bash
cd ~
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --install-dir=$HOME --filename=composer.phar
rm composer-setup.php
```

Then use `php ~/composer.phar` wherever this guide says `composer`.

## 3. Get the code onto the server

Clone the repository next to the web root, never inside it, so application
files cannot be reached from the web.

If the GitHub repository is private, give the server read only access with a
deploy key. On the server:

```bash
ssh-keygen -t ed25519 -C "jpos server" -f ~/.ssh/jpos_deploy -N ""
cat ~/.ssh/jpos_deploy.pub
```

Add that key in GitHub under the repository's **Settings → Deploy keys**,
leaving write access off. Then tell SSH to use it for GitHub:

```bash
cat >> ~/.ssh/config <<'CONF'
Host github.com
    IdentityFile ~/.ssh/jpos_deploy
    IdentitiesOnly yes
CONF
chmod 600 ~/.ssh/config
```

Clone and install:

```bash
cd ~                      # or the folder that holds public_html
git clone git@github.com:OWNER/REPOSITORY.git jpos
cd jpos
composer install --no-dev --optimize-autoloader
```

## 4. Build the front end and upload it

Hosting plans rarely include Node.js, and `public/build` is not stored in Git,
so build it on your computer, in the project folder:

```bash
npm ci
npm run build
```

Then copy it to the server over SSH:

```bash
scp -P PORT -r public/build USERNAME@SSH-HOST:~/jpos/public/
```

(`-P` is a capital P for `scp`.) Repeat this whenever the design or scripts
change.

Some hosts make uploaded and cloned files private, so the web server answers
403 for styles, pictures and the video. After uploading, make the public
folder readable (the deploy script does this on every update):

```bash
chmod -R u=rwX,go=rX ~/jpos/public
```

### Serve the `public` folder only

The web server must serve `jpos/public`, never the project root. Either set
the domain's document root to that folder in the control panel, or keep a
copy of `public_html` and replace it with a link:

```bash
cd ~
mv public_html public_html_backup
ln -s ~/jpos/public public_html
```

#### HostBeak: a real folder instead of a link

HostBeak's web server refuses every file reached through a link (pages work,
but styles, pictures and the video answer 403), and its document root cannot
point elsewhere. There, keep `public_html` as a real folder and copy the
public files into it:

```bash
cd ~
[ -L public_html ] && rm public_html
mkdir -p public_html
rm -f ~/jpos/public/storage
bash ~/jpos/scripts/sync-public.sh ~/public_html
```

Then add these two lines to `.env` (section 5), using your own home folder
(`pwd` shows it):

```dotenv
JPOS_WEB_ROOT=/home/sites/.../public_html
JPOS_UPLOADS_PATH=/home/sites/.../public_html/storage
```

The copy script writes a small `index.php` into `public_html` that loads the
application from `~/jpos`, leaves uploaded photos in `public_html/storage`
alone, and makes everything readable. `scripts/deploy.sh` runs it on every
update while `JPOS_WEB_ROOT` is set, so skip `php artisan storage:link` in
section 6.

## 5. Configure the environment

```bash
cd ~/jpos
cp .env.example .env
php artisan key:generate
```

Edit `.env` on the server (for example with `nano .env`), then lock it so
only your account can read it. It must never be committed or shared.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOUR-DOMAIN
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=file

MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.stackmail.com
MAIL_PORT=465
MAIL_USERNAME=noreply@jposintegrated.com
MAIL_PASSWORD=...            # the mailbox password
MAIL_FROM_ADDRESS="noreply@jposintegrated.com"
MAIL_REPLY_TO_ADDRESS="support@jposintegrated.com"
MAIL_TEAM_INBOX="support@jposintegrated.com"

JPOS_ADMIN_PATH=...          # long and unguessable, see below
JPOS_REQUIRE_TWO_FACTOR=false
JPOS_PREVIEW_MODE=true
JPOS_QUEUE_FROM_SCHEDULER=true

APP_NAME="Jpos Integrated Services"
# Copy the confirmed JPOS_ contact, address, hours and notice lines from your
# local .env as well.

LIVE_ADMIN_EMAIL=...         # see section 8; delete the password afterwards
LIVE_ADMIN_PASSWORD=...
```

```bash
chmod 600 .env
```

Create the private dashboard address with:

```bash
php -r "echo 'office-'.bin2hex(random_bytes(6)), PHP_EOL;"
```

Share it only with the team. The dashboard is not linked from the website,
and its pages tell search engines not to index them.

The company's email at HostBeak runs on StackMail (the domain's MX record is
`mx.stackmail.com`). Its outgoing server is `smtp.stackmail.com`, port 465
with SSL, or port 587 with `MAIL_SCHEME=smtp` for STARTTLS. The username is the
full mailbox address, and `MAIL_FROM_ADDRESS` must be that same mailbox:
StackMail only sends as the mailbox that signed in.

Customers therefore see `noreply@` as the sender, but pressing Reply goes to
`MAIL_REPLY_TO_ADDRESS` (support). Website enquiries arrive in
`MAIL_TEAM_INBOX`, and replying to one of those answers the customer directly.
A division inbox set in **Settings → Email delivery** takes priority; a field
left blank there keeps the value from `.env`. A mailbox can send up to
8,000 emails a day. The domain's SPF record already allows StackMail; turn on
DKIM for the domain in the HostBeak control panel as well, so emails are less
likely to land in spam.

Besides the division inbox, every active team member who handles that
division gets their own copy of each new enquiry at the address they sign in
with. Each person can turn this off under **Notifications → Alert settings**.
Nobody gets the same enquiry twice when their address is also the division
inbox, and someone who has not yet accepted their invitation gets nothing.

The SMTP password lives only in `.env`. The dashboard never stores it; the
sender name, reply address and the inbox for each division are set in
**Settings → Email delivery** once you can sign in.

## 6. Database, storage and caches

```bash
php artisan migrate --force
php artisan db:seed --force          # roles, permissions and the starting content
php artisan storage:link
chmod -R 775 storage bootstrap/cache
php artisan optimize
```

The seeders only add what is missing, so running them again after an update
does not overwrite anything edited in the dashboard.

## 7. The scheduler

Add one cron job in the control panel, running every minute:

```
* * * * * cd ~/jpos && php artisan schedule:run >> /dev/null 2>&1
```

On HostBeak, where the default `php` is older, give the full path of PHP 8.4
instead:

```
* * * * * cd ~/jpos && /usr/bin/php84 artisan schedule:run >> /dev/null 2>&1
```

It sends queued emails, takes the nightly backup at 02:30 Lagos time and
clears old failed jobs. The system page in the dashboard shows when it last
ran.

## 8. The first Super Admin

```bash
php artisan jpos:invite-admin owner@YOUR-DOMAIN "Full Name"
```

The invitation email has a link to choose a password. If email is not
working yet, add `--show-link` to print the link instead, and open it within
the time shown.

Alternatively, create the account straight from `.env`: set
`LIVE_ADMIN_EMAIL` and `LIVE_ADMIN_PASSWORD` (12 or more characters with upper
and lower case letters, a number and a symbol), then run:

```bash
php artisan jpos:live-admin
```

Then delete the `LIVE_ADMIN_PASSWORD` line from `.env` and run
`php artisan optimize`, so the password is not left on the server. Running the
command for an account that already exists changes nothing unless `--reset`
is added. After signing in, open **Your account**, turn on two step
sign in, then set `JPOS_REQUIRE_TWO_FACTOR=true` and run
`php artisan optimize` so everyone must use it.

## 9. Check the deployment

```bash
php artisan jpos:check
```

Then in a browser:

- [ ] The homepage loads over `https://` with styles and the hero video.
- [ ] `https://YOUR-DOMAIN/.env` returns 403 or 404.
- [ ] `https://YOUR-DOMAIN/up` returns a success page.
- [ ] Spirits pages ask for age confirmation first.
- [ ] A test message from the contact page appears in the dashboard inbox,
      the division inbox receives an email, and the sender gets a confirmation.
- [ ] Each team member who handles that division also received a copy at
      their own address.
- [ ] With the dashboard open in another tab, the test message pops up in the
      bottom corner within about a minute, with a short chime, and the bell
      count goes up without reloading. (The sound only plays after you have
      clicked once on the dashboard page.)
- [ ] Emails → Delivery log shows the emails as sent.
- [ ] Settings → System shows every check as fine, and **Back up now** works.
- [ ] Response headers include `Content-Security-Policy` and `X-Content-Type-Options`.

## 10. Updating the site

1. On your computer, push the changes to GitHub. If the design or scripts
   changed, run `npm run build` and upload `public/build` as in section 4.
2. On the server, over SSH:

```bash
cd ~/jpos
bash scripts/deploy.sh
```

The script finds PHP 8.4 or newer by itself (set `JPOS_PHP=/path/to/php` in
front of the command to choose one), puts the site into maintenance mode,
pulls the latest code,
installs packages, runs any database changes, rebuilds the caches, restarts
the email sender and brings the site back. If any step fails it stops there
and the site is brought back up, so check the message it prints. It ends with
`php artisan jpos:check`.

### Releasing the live alerts and enquiry email update

This release adds a database change (the alert settings for each person) and
new dashboard scripts, so do both parts:

1. On your computer, in the project folder:

   ```bash
   git pull
   npm ci
   npm run build
   scp -P PORT -r public/build USERNAME@SSH-HOST:~/jpos/public/
   ```

2. On the server:

   ```bash
   cd ~/jpos
   bash scripts/deploy.sh
   ```

   The script runs the database change, adds the new **Reply to an enquiry**
   email template, rebuilds the caches and restarts the email sender.

3. Sign in, open **Notifications** and check **Alert settings**. Everyone
   starts with enquiry emails and the sound turned on.

Nothing needs adding to `.env` for this release.

How the live alerts behave, so nobody is surprised:

- While any dashboard page is open, it checks for new activity about every
  30 seconds. A new enquiry, a WhatsApp booking tap, a trade account request,
  an enquiry passed to you by a colleague, or an email that could not be sent
  pops up in the bottom corner. Clicking it opens the record.
- Checking pauses while the tab is hidden and stops after 30 minutes with
  nobody touching the page, so an unattended screen is not kept signed in.
  Moving the mouse or pressing a key starts it again.
- Emails go out through the scheduler, which runs every minute, so a team
  email can take up to a minute to arrive.

## 11. Backups and restoring

A backup of the database and uploaded media runs every night and the newest
fourteen are kept in `storage/app/private/backups`. Download one regularly
from **Settings → System** and keep it somewhere private: backups include
team accounts with their encrypted passwords.

To restore, upload the backup to that folder and run:

```bash
php artisan down
php artisan jpos:restore-backup jpos-backup-YYYYMMDD-HHMMSS.zip
php artisan up
```

The restore replaces every record in one step; if it fails, nothing in the
database is changed.

## 12. Going live with search engines

When the content checklist (`docs/client-content-checklist.md`) is complete,
set `JPOS_PREVIEW_MODE=false`, run `php artisan optimize`, then submit
`https://YOUR-DOMAIN/sitemap.xml` in Google Search Console. While preview
mode is on, `robots.txt` keeps the site out of search results; the forms and
dashboard work either way.
