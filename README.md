# Eidle Abdiqani Hussein — Personal Portfolio

A responsive PHP/HTML/CSS/JavaScript portfolio with a futuristic navy-purple visual identity.

## Requirements
- PHP 8.0+ recommended
- Web server (Apache/Nginx) with PHP enabled
- No database is required for the current version

## Run locally with XAMPP
1. Copy the `eidle-portfolio` folder into `C:\xampp\htdocs\`.
2. Start Apache from the XAMPP Control Panel.
3. Open `http://localhost/eidle-portfolio/`.

You can also run PHP's built-in server from this folder:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000`.

## Personalise your portfolio
- **Profile photo:** add your image as `assets/profile.jpg`. To display it, replace the `.portrait-placeholder` element in `index.php` with an `<img class="profile-photo" src="assets/profile.jpg" alt="Portrait of Eidle Abdiqani Hussein">` and add appropriate `object-fit: cover` styling.
- **CV:** place your final PDF at `assets/eidle-abdiqani-hussein-cv.pdf`. The Download CV link activates automatically when the file exists.
- **Projects:** edit the `$projects` array in `index.php`. Add real repository URLs, screenshots, descriptions, technologies and demos only after verifying them.
- **Education, certifications, goals and learning:** edit the corresponding arrays/text in `index.php`. Certification section intentionally has no invented credentials.
- **Contact details/social links:** edit the `$site` array in `index.php`.

## Contact form configuration
The form validates fields in the browser and again in `contact.php`. It does not claim to send mail until the server is configured.

Set these environment variables on your hosting server:
- `PORTFOLIO_CONTACT_EMAIL` — inbox that should receive enquiries
- `PORTFOLIO_FROM_EMAIL` — sender address configured/allowed by your host's mail service

PHP `mail()` must be enabled and correctly configured by the hosting provider. For production, use authenticated SMTP via a maintained mail library and add rate limiting / CAPTCHA. If not configured, the form returns a clear error and directs visitors to your email address.

## Deploy
Upload the folder contents to your hosting document root. Ensure PHP is enabled, configure email delivery, add your real photo and CV, then test the contact form on the live domain. Add your final canonical domain to `og:url` and add a matching canonical URL tag before launch.

## GitHub projects
The GitHub API could not be reached while preparing this package, so project cards do not contain guessed repository names or URLs. The GitHub card links to the supplied profile. Replace each editable project card link with the exact repository URL once confirmed.
