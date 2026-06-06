# QuickSave

QuickSave is a two-part project:

- `api/`: a Laravel app that provides:
  - web authentication
  - a user dashboard
  - API endpoints for the Chrome extension
  - database storage for saved links
- `quick-link-extension/`: a Chrome extension popup that lets users save the current page with a note

The extension sends saved links to the Laravel backend, and the Laravel dashboard lets each user review their own saved items.

## Project Structure

```text
ext-lara/
├── api/                    # Laravel backend + web dashboard
└── quick-link-extension/   # Chrome extension
```

## Features

### Laravel app

- user registration and login
- session-based web authentication
- modern login and register pages
- modern dashboard UI
- searchable saved links table
- per-user saved links listing
- Sanctum token login for the extension

### Chrome extension

- modern popup UI
- extension login with Laravel API
- hides login inputs after successful login
- saves current tab URL, title, and note
- clear error handling for invalid credentials and expired token
- direct buttons to open:
  - web register page
  - web login/dashboard after saving

## Tech Stack

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- MySQL or SQLite
- Vite / Tailwind CSS
- Chrome Extension Manifest V3

## Main Flows

### 1. Web app flow

1. User opens `/register` or `/login`
2. User signs in to the Laravel app
3. User visits `/dashboard`
4. Dashboard shows only that user’s saved links

### 2. Extension flow

1. User opens the extension popup
2. User logs in with Laravel account credentials
3. Extension receives a Sanctum token from `/api/login`
4. User saves the current page to `/api/saved-links`
5. User can open the web dashboard to see all saved links

## Important URLs

### Web routes

- `/login`
- `/register`
- `/dashboard`

### API routes

- `POST /api/login`
- `POST /api/saved-links`
- `GET /api/saved-links`

## Local Development Setup

## 1. Clone and enter the project

```bash
git clone <your-repo-url>
cd ext-lara
```

## 2. Set up Laravel

```bash
cd api
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`, then run:

```bash
php artisan migrate
php artisan db:seed
```

The included seeder creates this demo account:

- email: `admin@example.com`
- password: `password123`

## 3. Run Laravel

```bash
php artisan serve
```

By default Laravel runs on:

```text
http://127.0.0.1:8000
```

## 4. Frontend assets

If you want to rebuild Laravel frontend assets:

```bash
npm install
npm run dev
```

or:

```bash
npm run build
```

Note:
The dashboard’s table search currently uses inline JavaScript in the Blade view, so basic table searching works even if you do not run `npm run build`.

## Chrome Extension Setup

The extension is inside:

```text
quick-link-extension/
```

## 1. Update API URLs if needed

Open:

- `quick-link-extension/popup.js`

Check these constants:

```js
const API_URL = 'https://quicksave.onlinetoolspro.net/api';
const WEB_LOGIN_URL = 'https://quicksave.onlinetoolspro.net/login';
const WEB_REGISTER_URL = 'https://quicksave.onlinetoolspro.net/register';
const WEB_DASHBOARD_URL = 'https://quicksave.onlinetoolspro.net/dashboard';
```

If you are running locally, change them to your local Laravel URL.

Example:

```js
const API_URL = 'http://127.0.0.1:8000/api';
const WEB_LOGIN_URL = 'http://127.0.0.1:8000/login';
const WEB_REGISTER_URL = 'http://127.0.0.1:8000/register';
const WEB_DASHBOARD_URL = 'http://127.0.0.1:8000/dashboard';
```

## 2. Update extension host permissions if needed

Open:

- `quick-link-extension/manifest.json`

Current host permission:

```json
"host_permissions": [
  "https://quicksave.onlinetoolspro.net/*"
]
```

For local development, change it to:

```json
"host_permissions": [
  "http://127.0.0.1:8000/*"
]
```

## 3. Load the extension in Chrome

1. Open `chrome://extensions`
2. Enable `Developer mode`
3. Click `Load unpacked`
4. Select the `quick-link-extension/` folder

## How to Use

### Use the web app

1. Register a user or login
2. Open the dashboard
3. Search saved links from the search input

### Use the extension

1. Open the extension popup
2. Login with a Laravel user account
3. Save the current page with an optional note
4. Click `Open Web Dashboard` to view all saved links

## Searchable Dashboard Table

The dashboard includes a responsive searchable table for saved links.

Search matches:

- title
- URL
- note
- saved date text

Long values are truncated visually in the table and shown fully on hover using the browser tooltip.

## Database

Main tables used by this project:

- `users`
- `personal_access_tokens`
- `saved_links`

The `saved_links` table stores:

- `user_id`
- `title`
- `url`
- `note`
- timestamps

## Authentication Notes

The project uses two authentication styles:

- web app:
  - normal Laravel session login
- extension:
  - Laravel Sanctum token login through `/api/login`

This means:

- logging into the extension does not automatically create a browser web session
- the extension can still open the web login or dashboard page for the user

## Key Files

### Laravel

- `api/routes/web.php`
- `api/routes/api.php`
- `api/app/Http/Controllers/AuthController.php`
- `api/app/Http/Controllers/DashboardController.php`
- `api/app/Http/Controllers/SavedLinkController.php`
- `api/resources/views/auth/login.blade.php`
- `api/resources/views/auth/register.blade.php`
- `api/resources/views/dashboard.blade.php`

### Extension

- `quick-link-extension/manifest.json`
- `quick-link-extension/popup.html`
- `quick-link-extension/style.css`
- `quick-link-extension/popup.js`

## Troubleshooting

### Extension login fails

Check:

- Laravel app is running
- API URL in `popup.js` is correct
- `host_permissions` in `manifest.json` matches your backend domain
- the user exists in the database

### Saving link fails

Check:

- token is still valid
- backend URL is reachable
- `saved_links` table exists
- user is authenticated in the extension

### Dashboard styles do not look updated

If your Blade or assets are cached:

```bash
php artisan view:clear
php artisan optimize:clear
```

If you are using compiled frontend assets and changed frontend source files:

```bash
npm run build
```

## Future Improvements

- edit and delete saved links from the dashboard
- pagination for large saved link collections
- sorting like full DataTables
- categories or tags for saved links
- extension sync feedback with richer success states

## License

This project is provided for your own use and customization.
