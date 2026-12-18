# Pixel Haven

Pixel Haven is a static HTML/CSS/JavaScript design preview for a fictional Grenadian technology store.

The preview demonstrates:

- Login and registration layouts
- A promotional home page
- Product search and category filtering
- A sample shopping cart
- A contact form layout
- Light and dark themes
- Mobile navigation

The PHP application in `index.php` connects to MySQL with PDO. The catalogue is loaded from the `products` table, account registration/login uses the `users` table, and contact submissions are stored in `messages`.

## Run the HTML previews

### Option 1: XAMPP

1. Place the project in `C:\xampp\htdocs\Pixel-Haven`.
2. Start Apache in the XAMPP Control Panel.
3. Open `http://localhost/Pixel-Haven/html/home.html`.

### Option 2: VS Code

1. Open `C:\xampp\htdocs\Pixel-Haven` in VS Code.
2. Open [html/index.html](html/index.html) and use an HTML preview or Live Server.

The five previews are:

- [html/index.html](html/index.html) — login and registration
- [html/home.html](html/home.html) — home page
- [html/products.html](html/products.html) — product catalogue
- [html/cart.html](html/cart.html) — shopping cart
- [html/contact.html](html/contact.html) — contact and inquiry form

The preview data is fixed in the HTML. Forms, login controls, cart controls, and theme state use demonstration JavaScript where available; they do not create accounts, save messages, or update a database.

## Project files

| Path | Purpose |
|---|---|
| [html/](html/) | Static page previews |
| [css/style.css](css/style.css) | Shared layout and themes |
| [js/script.js](js/script.js) | Shared navigation, theme, tab, filter, and validation behavior |
| [js/preview.js](js/preview.js) | Preview-only form and cart behavior |
| [images/](images/) | SVG product and category illustrations |
| [database/pixel_haven.sql](database/pixel_haven.sql) | Example MySQL schema and six sample products |

## Sample database

The SQL file creates a `pixel_haven` database with `users`, `products`, and `messages` tables.

To import it in XAMPP:

1. Start Apache and MySQL.
2. Open `http://localhost/phpmyadmin/`.
3. Import [database/pixel_haven.sql](database/pixel_haven.sql).

Import only once if you want to avoid reinserting the sample product rows.

Open `http://localhost/Pixel-Haven/index.php?page=home` for the database-backed PHP application. The default local connection uses `127.0.0.1:3306`, database `pixel_haven`, user `root`, and an empty password. Override these values with `PIXEL_HAVEN_DB_HOST`, `PIXEL_HAVEN_DB_PORT`, `PIXEL_HAVEN_DB_NAME`, `PIXEL_HAVEN_DB_USER`, and `PIXEL_HAVEN_DB_PASSWORD` environment variables when needed.

The `html/*.html` files remain static previews and do not connect to the database.

## Test checklist

Record results for each browser test before submitting a report.

| Test | Expected result |
|---|---|
| Open the home preview | Home page loads with the shared header, footer, and styles |
| Switch theme | Page changes between the configured light and dark themes |
| Open the mobile menu | Menu opens and closes at small widths |
| Search products | Matching product cards remain visible |
| Filter by category | Only products in the selected category remain visible |
| Open the login preview | Login and registration tabs switch correctly |
| Submit a preview form | Preview behavior is displayed; no database changes occur |
| Resize the browser | Layout adjusts for desktop, tablet, and mobile widths |

## Database design

- `users`: id, name, email, password hash, role, and creation date
- `products`: id, name, category, description, price, and stock
- `messages`: id, user, subject, message, read state, and creation date
- One user can send many messages.
- Products are independent catalogue entries.

## Development and report notes

- Keep the sample prices in Eastern Caribbean dollars.
- Replace the SVG illustrations only with images that have suitable usage rights.
- The site is a student project, not a production e-commerce platform.
- GitHub Pages can host these HTML previews, but it cannot execute MySQL-backed PHP applications.
- For a real submitted store, add a PHP/Node backend, server-side validation, authentication, secure password storage, database access, and an order or inquiry workflow.
