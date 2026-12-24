# Deploying to Hostinger

This guide covers deploying the phase 1 website (no database) to a Hostinger
plan with SSH access, such as Premium, Business or a cloud plan. Menu names in
hPanel change from time to time, so look for the closest equivalent if a label
differs.

## 1. Requirements

| Item | Needed |
|------|--------|
| PHP | The version required in `composer.json` (8.3 or newer) |
| PHP extensions | ctype, curl, fileinfo, mbstring, openssl, pdo, tokenizer, xml |
| Access | SSH enabled for the hosting account |
| Domain | Pointing to the hosting account, with SSL issued |

In hPanel, open **Advanced → PHP Configuration**, choose the required PHP
version for the domain and confirm the extensions above are enabled.

## 2. Build the front end on your computer

Shared hosting does not usually include Node.js, so build the assets locally.
The `public/build` folder is not stored in Git.

```bash
npm ci
npm run build
```

## 3. Put the code on the server

Connect over SSH (hPanel shows the host, port and username under
**Advanced → SSH Access**) and clone the repository next to `public_html`,
not inside it, so that application files are never reachable from the web:

```bash
cd ~/domains/YOUR-DOMAIN
git clone https://github.com/imdanielubani/Jpos-Integrated-Services-Ltd-Website.git jpos
cd jpos
composer install --no-dev --optimize-autoloader
```

Upload the `public/build` folder from step 2 to `~/domains/YOUR-DOMAIN/jpos/public/build`
using SFTP or the hPanel File Manager.

## 4. Point the domain at the `public` folder

The web server must serve `jpos/public`, never the project root. Keep a copy
of anything already in `public_html`, then replace it with a link:

```bash
cd ~/domains/YOUR-DOMAIN
mv public_html public_html_backup
ln -s jpos/public public_html
```

## 5. Configure the environment

```bash
cd ~/domains/YOUR-DOMAIN/jpos
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set at least:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOUR-DOMAIN
SESSION_SECURE_COOKIE=true
LOG_LEVEL=warning
JPOS_PREVIEW_MODE=true
```

Keep `JPOS_PREVIEW_MODE=true` until the booking and enquiry backend is live.
While it is on, every form tells visitors that nothing was sent and offers
WhatsApp and phone instead, and `robots.txt` keeps the site out of search
results. Never commit `.env` or share it.

## 6. Permissions and caches

```bash
chmod -R 775 storage bootstrap/cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 7. HTTPS

Issue the free SSL certificate in hPanel under **Security → SSL** and turn on
**Force HTTPS** for the domain. The application sends HSTS only on secure
production requests.

## 8. Check the deployment

- [ ] The homepage loads over `https://` with styles and the hero video.
- [ ] `https://YOUR-DOMAIN/.env` returns 403 or 404.
- [ ] `https://YOUR-DOMAIN/up` returns a success page.
- [ ] Spirits pages ask for age confirmation first.
- [ ] A test enquiry on the contact page says it has not been sent.
- [ ] `https://YOUR-DOMAIN/robots.txt` shows `Disallow: /` while in preview.
- [ ] Response headers include `Content-Security-Policy` and `X-Content-Type-Options`.

## 9. Updating the site

```bash
cd ~/domains/YOUR-DOMAIN/jpos
php artisan down
git pull
composer install --no-dev --optimize-autoloader
# upload the new public/build folder from a local npm run build
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
```

## 10. Going live with search engines

When the content checklist (`docs/client-content-checklist.md`) is complete
and the backend is ready, set `JPOS_PREVIEW_MODE=false`, run
`php artisan config:cache`, then submit `https://YOUR-DOMAIN/sitemap.xml` in
Google Search Console.
