# Binti Events — PHP Website

A lightweight six-page PHP website inspired by the supplied Binti Events reference image.
It uses PHP templates, CSS and vanilla JavaScript. It does not use a database, CMS, customer login, online payment gateway or admin dashboard.

## Design direction

The supplied reference is the design guide:
- Warm cream/off-white page background: `#FBF8F4`
- Deep navy headings and primary buttons: `#14284B`
- Muted gold accents: `#C6A75E`
- Soft cream panels: `#F4EEE7`
- Editorial Playfair Display headings and DM Sans interface text
- Hero with copy on the left and large event photograph on the right
- Horizontal benefits strip
- Three image-led package cards
- Six rental category cards
- Gallery preview and three booking steps
- Multi-column footer
- Responsive mobile navigation and stacked cards

## Project structure

```text
binti-events-php/
├── index.php                  # Homepage
├── packages.php               # Packages page
├── rentals.php                # Event rentals page
├── gallery.php                # Gallery page + lightbox
├── booking.php                # Booking enquiry form
├── privacy.php                # Starter privacy policy
├── includes/
│   ├── header.php             # Shared navigation and document head
│   └── footer.php             # Shared footer and JS include
├── assets/
│   ├── css/styles.css         # All styling and responsive breakpoints
│   └── js/main.js             # Mobile nav, gallery lightbox, form AJAX
├── api/
│   └── submit-booking.php     # Validates form and sends Resend emails
├── config.example.php         # Example configuration only
├── Dockerfile                 # PHP/Apache image for Vercel Container Runtime
├── Dockerfile.vercel          # Explicitly selects Vercel's Container preset
├── vercel.json                # Explicit Vercel Container framework selection
├── docker-entrypoint.sh       # Binds Apache to Vercel's runtime port
├── .dockerignore              # Keeps local secrets out of the image
└── .gitignore
```

## Requirements

- PHP 8.1 or newer
- PHP cURL extension enabled
- PHP mbstring extension enabled
- Docker Desktop for local container testing
- HTTPS on the live website
- A Resend account
- A domain verified in Resend for sending email

No Composer packages or database are required.

## Local setup

1. Install PHP 8.1+ and enable `curl` and `mbstring`.
2. Open a terminal in this project directory.
3. Set the environment variables (examples below).
4. Run:

   ```bash
   php -S localhost:8000
   ```

5. Open `http://localhost:8000`.

On Windows PowerShell, set environment variables for the current terminal session:

```powershell
$env:RESEND_API_KEY="re_your_real_key"
$env:BOOKING_OWNER_EMAIL="owner@example.com"
$env:BOOKING_FROM_EMAIL="Binti Events <bookings@your-verified-domain.co.ke>"
php -S localhost:8000
```

Do not use the example values in production. Do not put the Resend API key in JavaScript, HTML, or any publicly accessible file.

## Resend configuration

1. Create a Resend account.
2. Add the sender domain you control.
3. Add the DNS records Resend provides (typically SPF and DKIM; follow the current instructions in your Resend dashboard).
4. Wait for the domain to verify.
5. Create an API key.
6. Configure these environment variables on the PHP host:

   - `RESEND_API_KEY` — secret Resend API key.
   - `BOOKING_OWNER_EMAIL` — business owner's destination email.
   - `BOOKING_FROM_EMAIL` — verified sender, e.g. `Binti Events <bookings@yourdomain.co.ke>`.

The form endpoint sends:
- A detailed booking enquiry to the owner.
- An acknowledgement to the customer.

If the owner notification fails, the form reports an error. If only the customer acknowledgement fails, the owner still receives the enquiry and the failure is logged by PHP.

## Booking flow

1. Customer opens `booking.php`.
2. Customer enters contact details, event type/date/location, guest count and package/rental requirements.
3. Browser performs required-field validation.
4. `assets/js/main.js` posts the form to `api/submit-booking.php`.
5. PHP validates the data again on the server.
6. PHP sends the owner's email through Resend.
7. PHP sends a receipt/acknowledgement email to the customer.
8. The page displays a success or error message.

This is an enquiry form, NOT a reservation system. There is no live stock check, booking calendar, approval dashboard, payment collection or automatic booking confirmation. The business owner must review the enquiry and contact the customer.

## Deploying to Vercel

This project is packaged as a Docker container using PHP 8.3 with Apache, cURL and mbstring. Vercel's **Container Runtime is currently in beta**; confirm it is available for your Vercel account before deploying. It runs the whole PHP site (including `api/submit-booking.php`) in the container rather than translating PHP pages into Vercel Functions. The root `Dockerfile.vercel` is intentional: it selects the Container preset when Vercel would otherwise treat `.php` files as static downloads.

1. Push this repository to GitHub and import it into Vercel.
2. Keep the project root as the Root Directory. `vercel.json` explicitly selects the **Container** framework and `Dockerfile.vercel` selects the Container preset when it conflicts with another detected framework. If the project is already assigned another framework, confirm **Project Settings → Build and Deployment → Framework Preset** is **Container**, then redeploy. Do not configure a static output directory.
3. Add these Production (and Preview, if required) environment variables in **Project Settings → Environment Variables**:
   - `RESEND_API_KEY` — secret Resend API key.
   - `BOOKING_OWNER_EMAIL` — destination email for booking enquiries.
   - `BOOKING_FROM_EMAIL` — sender address on the verified Resend domain, e.g. `Binti Events <bookings@yourdomain.co.ke>`.
4. Deploy. The container entrypoint configures Apache to listen on `PORT` (defaults to Vercel's documented port 80); remove any manually configured `PORT` variable unless you intentionally match it to Apache's port. In the deployment logs, verify that Vercel builds the container image. The deployed page should return rendered HTML, not `Content-Type: application/x-httpd-php` or a PHP file download.
5. After deployment, test each PHP page, submit a test booking enquiry, and check both the owner and customer inboxes. Configure a custom domain in Vercel if needed.

The Docker build intentionally excludes `.env` and `config.php`; use Vercel environment variables for production secrets. Do not commit credentials. A Vercel deployment can use ephemeral container storage, so this site must not rely on local files for permanent uploads or booking data. It currently stores no bookings on disk or in a database.

### Test the production container locally

With Docker Desktop running, build and run the same Apache image used for deployment:

```bash
docker build -t binti-events .
docker run --rm -p 3000:3000 -e PORT=3000 -e RESEND_API_KEY=re_test -e BOOKING_OWNER_EMAIL=owner@example.com -e "BOOKING_FROM_EMAIL=Binti Events <bookings@example.com>" binti-events
```

Open `http://localhost:3000`. Do not submit a real booking with placeholder email settings. To test Vercel's deployment emulation locally, install the Vercel CLI and run `vercel dev`; Vercel's Container Runtime documentation requires Docker and a running Docker daemon for this workflow.

For deployment to a traditional PHP host instead, the PHP project can also be deployed directly; configure the same three Resend environment variables there.

## Before launch — replace placeholders

- Replace `+254 700 000 000` with the real business phone number.
- Replace `hello@bintievents.co.ke` with the real business email if different.
- Verify the correct sender domain and owner destination email.
- Replace sample Unsplash image URLs with the client's licensed/approved event photographs.
- Confirm package names, package inclusions, rental categories and all contact details with the client.
- Review the privacy policy and obtain appropriate legal/privacy wording.
- Test the booking form on mobile and desktop.
- Submit test enquiries using a real customer email address.
- Check both owner and customer inboxes, including spam folders.
- Confirm PHP error logs do not expose secrets.

## Updating content

- Homepage sections: `index.php`
- Package content: `packages.php` and homepage package cards in `index.php`
- Rental categories: `rentals.php` and homepage rental strip in `index.php`
- Gallery photos: `gallery.php` and homepage gallery preview in `index.php`
- Navigation/footer: `includes/header.php` and `includes/footer.php`
- Colours, fonts, spacing and responsive layout: `assets/css/styles.css`

## Security notes

The API key must only exist in server environment variables. Keep PHP updated, use HTTPS, limit form lengths, keep server-side validation enabled and monitor hosting logs. The hidden honeypot field is basic spam friction, not a complete anti-abuse system. For a public production form, consider adding a rate limiter or CAPTCHA/Turnstile and a CSRF/session strategy appropriate to the chosen hosting environment.

## Configuration

Environment variables take precedence. As a local or hosting fallback, copy `config.example.php` to `config.php` and complete it. The endpoint will also read `config.php` only if the corresponding environment variables are absent. Do not place a real API key inside a public document root or commit `config.php`.
