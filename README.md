# SaveHours website

Laravel 13 (PHP 8.3+). No database and no front-end build step are needed.

## Run locally

```bash
composer setup
```

```bash
php artisan serve
```

Then open http://localhost:8000.

## Where things are

- `routes/web.php`: every page URL, plus 301 redirects from the old `.php` URLs
- `resources/views/pages`: one Blade view per page
- `resources/views/partials`: shared header and footer
- `public/assets`: CSS, JavaScript, images and video
- `app/Http/Requests/StoreEnquiryRequest.php`: fields and validation for every form
- `app/Mail/EnquiryReceived.php`: the email sent for each submission

## Go live

- Point the web server's document root at `public/`, not the project root.
- In `.env`, set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL`.
- Set `MAIL_MAILER=smtp` and the other `MAIL_*` values. Until then, form emails are only written to `storage/logs/laravel.log`.
- Job applications accept CVs up to 5 MB. `public/.user.ini` raises PHP's 2 MB default on PHP-FPM hosting; on other setups set `upload_max_filesize=6M` and `post_max_size=8M` yourself.
- `CONTACT_EMAIL` is where form submissions go. Separate several addresses with commas and wrap them in quotes.
- Set `APP_URL` to the exact live address (for example `https://savehours.co.uk`). Search engine tags and the sitemap use it.
- Page titles and descriptions for search engines are in `config/seo.php`.
- Extra spam protection: add free Cloudflare Turnstile keys as `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY`.
- Behind Cloudflare or a load balancer, set `TRUSTED_PROXIES=*` so the form limits count each visitor separately.
- Client reviews live in `config/testimonials.php`. The home page section is hidden until you add some.

## Tests

```bash
composer test
```

## Product pages

`products/` holds one plain HTML/CSS page per product. Upload the contents of each folder to its own subdomain:

| Folder | Subdomain |
| --- | --- |
| `products/taxreturn` | taxreturn.savehours.co.uk |
| `products/careers` | careers.savehours.co.uk |
| `products/chat` | chat.savehours.co.uk |
| `products/voice` | voice.savehours.co.uk |
| `products/business` | business.savehours.co.uk |

Their forms are sent to this Laravel site, which must be live at the `SITE` address at the top of each `form.js`.
Only `savehours.co.uk` and its subdomains are allowed (`config/cors.php`).

The products are not available yet, so the pages say "Coming soon" and the form is a waiting list.

To check that the connection is ready on the live site, open https://savehours.co.uk/form-token. It should show a token, not a 404 page.

To try the pages locally, run `php artisan serve` (with `APP_ENV=local`), then open any `products/*/index.html` file.
