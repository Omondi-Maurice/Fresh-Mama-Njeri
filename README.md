# Mama Njeri Kitchen

A responsive one-page Kenyan restaurant website coursework project using HTML, CSS, JavaScript, PHP and MySQL.

## Project folders
- `html/index.html` — single-page website
- `css/style.css` — responsive styling
- `javascript/script.js` — mobile navigation and client-side reservation checks
- `php/db_connect.php` — PDO database connection (local XAMPP defaults)
- `php/reserve.php` — validates and stores reservation form submissions
- `database/mama_njeri_kitchen.sql` — creates the database and reservations table
- `images/` — original SVG illustrations used by the site

## Run on XAMPP
1. Copy the `Mama-Njeri-Kitchen` folder to `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Visit `http://localhost/phpmyadmin/`.
4. Select **Import**, choose `database/mama_njeri_kitchen.sql`, and import. (Alternatively paste the SQL into the SQL tab.)
5. Open `http://localhost/Mama-Njeri-Kitchen/html/index.html`.
6. Submit a sample reservation and check the `reservations` table in the `mama_njeri_kitchen` database.

The reservation page is processed by PHP, so use Apache/XAMPP rather than opening the HTML file directly. This sample is intended for local coursework. Before public deployment, use environment-based credentials, HTTPS, anti-spam controls, CSRF protection, and a deployment-appropriate database setup.


## Images
This starter project uses locally included, original SVG food illustrations so they work without downloading external images. If you replace them with photographs from Wikimedia Commons or other sources, add each image's creator, source link and license to an attribution file and follow the license conditions.


## Notes
- Contact/location, menu prices, offers, hours, and testimonials are sample content. Replace them with details you have permission to publish.
- Reservation submission stores requests but does not send email or automatically confirm a table.
