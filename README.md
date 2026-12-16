<div align="center">

  <img src="assets/studio-obrahon-github-banner.png" alt="Studio OBRAHON — Creative Packaging and Branding Studio" width="100%">

  # Studio OBRAHON

  **Creative Packaging & Branding Studio**

  A brand-led company website and dynamic packaging catalog for Studio OBRAHON, based in Kalibo, Aklan, Philippines.

  **TECH STACK**

  ![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
  ![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
  ![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
  ![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
  ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
  ![phpMyAdmin](https://img.shields.io/badge/phpMyAdmin-6C78AF?style=for-the-badge&logo=phpmyadmin&logoColor=white)
  ![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

</div>

---

## Table of Contents

- [About the Project](#about-the-project)
- [Goals and Features](#goals-and-features)
- [Website Pages](#website-pages)
- [Technology Stack](#technology-stack)
- [Database Design](#database-design)
- [Getting Started](#getting-started)
- [Admin Access](#admin-access)
- [Project Structure](#project-structure)
- [Design System](#design-system)
- [CRUD Workflow](#crud-workflow)
- [Security](#security)
- [Testing Checklist](#testing-checklist)
- [Project Information](#project-information)

---

## About the Project

**Studio OBRAHON** is a creative packaging and branding studio based in **Kalibo, Aklan, Philippines**. The studio creates distinctive packaging concepts using modern art, illustration, typography, and branding to make products more noticeable and memorable.

OBRAHON believes packaging should do more than protect a product: it should communicate a brand's personality, create a strong first impression, and make the customer experience memorable.

This website introduces the studio, presents its packaging offerings and services, communicates its creative approach, and gives potential clients a way to make an inquiry. It was developed for **ICT 123 — Web Information Systems, Track B (Shop)**. The public catalog connects to MySQL, while an authenticated administrator manages catalog records through PHP-based CRUD functionality.

## Goals and Features

### Project Goals

- Establish Studio OBRAHON's identity as a creative packaging and branding studio.
- Present packaging offerings in a clear, visually engaging catalog.
- Explain the studio's services and creative approach.
- Give prospective clients a straightforward way to make an inquiry.
- Demonstrate MySQL database integration through a dynamic public catalog.
- Implement administrator authentication and Create, Read, Update, and Delete operations.

### Public Website

- Brand-led homepage introducing the studio and its value proposition.
- Dynamic catalog loaded from the MySQL database.
- Studio and service information.
- Contact details and a project inquiry call to action.
- Consistent navigation, header, and footer.
- Responsive desktop, tablet, and mobile layouts.

### Admin Area

- Administrator login and logout using PHP sessions.
- Password hashing with `password_hash()` and verification with `password_verify()`.
- Protected admin pages using a shared authentication check.
- Create, view, update, and delete catalog records.
- Server-side form validation.
- Delete confirmation and POST-only deletion.
- Public catalog reflects database changes.

## Website Pages

The public website is intentionally compact. Each page has a clear purpose rather than repeating the same content.

| Page | Suggested file | Purpose |
|---|---|---|
| Home | `index.php` | Brand introduction, hero statement, selected catalog highlights, service summary, and inquiry call to action. |
| Catalog | `catalog.php` | Packaging products and offerings retrieved from the `products` table, including descriptions, images, and prices or starting prices. |
| Studio / Contact | `studio.php` | Studio introduction, service and process overview, contact details, and inquiry information. |
| Admin Login | `admin/login.php` | Administrator authentication. |
| Admin Dashboard | `admin/index.php` | Overview and navigation for catalog management. |
| Manage Catalog | `admin/products.php` | List of catalog records with Edit and Delete actions. |
| Add Catalog Item | `admin/product-create.php` | Form for creating a catalog record. |
| Edit Catalog Item | `admin/product-edit.php` | Prefilled form for updating an existing record. |

The public navigation should contain only **Home**, **Catalog**, and **Studio / Contact**. Admin routes should not appear in public navigation.

## Technology Stack

| Technology | Purpose |
|---|---|
| **HTML5** | Semantic page structure and content. |
| **CSS3** | Visual design, layout, responsive behavior, and brand styling. |
| **JavaScript** | Lightweight client-side interactions and interface enhancements. |
| **PHP** | Server-side rendering, form processing, sessions, and database operations. |
| **MySQL** | Persistent storage for administrator accounts and catalog content. |
| **phpMyAdmin** | Local database administration and SQL export/import. |
| **XAMPP** | Local development environment for Apache, PHP, and MySQL. |

The implementation uses straightforward PHP and MySQL. A frontend framework or complex backend architecture is unnecessary for this project's scope.

## Database Design

The project uses a MySQL database managed through phpMyAdmin. The required tables are `users` and the main CRUD table, `products`.

**Suggested database name:** `studio_obrahon`

If the implemented project uses a different database name or schema, update this documentation to match the actual configuration.

### `users` — Admin Accounts

| Column | Suggested type | Description |
|---|---|---|
| `id` | `INT PRIMARY KEY AUTO_INCREMENT` | Unique account identifier. |
| `username` | `VARCHAR(50) UNIQUE NOT NULL` | Administrator username. |
| `password` | `VARCHAR(255) NOT NULL` | Password hash generated by `password_hash()`. |
| `created_at` | `TIMESTAMP` | Account creation timestamp. |

> Never store plain-text passwords. Store only password hashes.

### `products` — Main CRUD Table

This is the main table for the Track B — Shop requirement. It stores the packaging products and catalog offerings displayed to visitors.

| Column | Suggested type | Description |
|---|---|---|
| `id` | `INT PRIMARY KEY AUTO_INCREMENT` | Unique catalog item identifier. |
| `name` | `VARCHAR(150) NOT NULL` | Product or offering name. |
| `category` | `VARCHAR(100) NOT NULL` | Packaging type or category. |
| `description` | `TEXT NOT NULL` | Catalog description. |
| `price` | `DECIMAL(10,2) NOT NULL` | Price or starting price in PHP. |
| `image` | `VARCHAR(255) NULL` | Image filename or relative path. |
| `created_at` | `TIMESTAMP` | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Last update timestamp. |

Add at least **five genuine catalog records** before submission. Suitable entries may include custom mailer boxes, product boxes, packaging sleeves, branded labels, and custom stickers. Replace sample copy and pricing with approved project content.

### Database Checklist

- [ ] The SQL export creates both `users` and `products`.
- [ ] The `products` table contains at least five real records.
- [ ] The database is exported from phpMyAdmin as an `.sql` file.
- [ ] The export can recreate the database structure and content.
- [ ] No plain-text administrator passwords are included in the database export.

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/)
- A modern web browser
- A code editor such as Visual Studio Code

### 1. Clone or Download the Repository

```bash
git clone <repository-url>
```

Alternatively, download and extract the repository ZIP.

### 2. Place the Project in XAMPP

Move the project folder into the XAMPP web root. For example:

```text
C:\xampp\htdocs\studio-obrahon
```

### 3. Start the Required Services

Open the XAMPP Control Panel and start **Apache** and **MySQL**.

### 4. Create or Import the Database

1. Visit `http://localhost/phpmyadmin`.
2. Create a database named `studio_obrahon`, or use the database name configured by the project.
3. Select the database and open the **Import** tab.
4. Import `database/studio_obrahon.sql` if the SQL export is included.
5. If no export is available, create the required tables and add the initial catalog records.

### 5. Configure the Database Connection

Update the database configuration file with the credentials for your local MySQL installation.

Example PDO configuration for a default local XAMPP setup:

```php
<?php
$host = "localhost";
$dbname = "studio_obrahon";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}
```

This is an example only. Use the credentials configured on your machine. Do not commit production credentials or secrets to a public repository.

### 6. Run the Website

**Public website**

```text
http://localhost/studio-obrahon/
```

**Admin login**

```text
http://localhost/studio-obrahon/admin/login.php
```

## Admin Access

| Detail | Value |
|---|---|
| Login URL | `/admin/login.php` |
| Username | Set when creating the administrator account. |
| Password | Set when creating the administrator account. |
| Authentication | PHP sessions |
| Password handling | `password_hash()` and `password_verify()` |

Do not publish real or reused credentials in a public GitHub repository. If your instructor requires demonstration credentials, use temporary classroom credentials or keep the repository private.

## Project Structure

The following is a suggested organization. Adjust it to match the actual files in the repository.

```text
studio-obrahon/
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── auth.php
│   ├── index.php
│   ├── products.php
│   ├── product-create.php
│   └── product-edit.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
│       ├── logo/
│       └── products/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── database/
│   └── studio_obrahon.sql
├── index.php
├── catalog.php
├── studio.php
└── README.md
```

Keep this README synchronized with the final repository structure.

## Design System

Studio OBRAHON uses a dark, expressive visual identity inspired by creative packaging, editorial layouts, and playful graphic details.

### Brand Palette

| Color | Hex | Intended use |
|---|---|---|
| **Pitch Black** | `#000000` | Primary background and dark surfaces. |
| **White** | `#FFFFFF` | Main text, contrast, and clean surfaces. |
| **Violet** | `#AC58E9` | Primary accent, highlights, and brand expression. |
| **Aqua** | `#64DBE8` | Secondary accent and interactive details. |
| **Energetic Orange** | `#FF6D04` | High-impact highlights and calls to action. |

### Visual Direction

- **Creative and expressive:** bold typography and confident visual hierarchy.
- **Modern and slick:** intentional, legible, responsive layouts.
- **Packaging-inspired:** restrained details based on labels, tape, seals, folds, stickers, and shipping marks.
- **Dark-first:** Pitch Black as the primary content background, balanced with White and selective accents.
- **Purposeful color:** Violet leads the identity; Aqua and Energetic Orange add contrast without competing.

Avoid unnecessary decorative sections and repeated showcases. Each section should establish the brand, explain an offering, or help a potential client take action.

## CRUD Workflow

The `products` table is the main content table for Track B — Shop.

| Operation | Expected behavior |
|---|---|
| **Create** | Administrator submits a form; the server validates the fields and inserts a new record. |
| **Read** | Administrator can view all records; public visitors see catalog content retrieved from MySQL. |
| **Update** | Administrator opens a form prefilled with the selected record and saves changes using `UPDATE ... WHERE id = ?`. |
| **Delete** | Administrator confirms the action; deletion is processed through POST using `DELETE ... WHERE id = ?`. |

**Expected result:** When an administrator adds, edits, or deletes a catalog item, the public catalog reflects the change after refresh without editing source code.

## Security

Apply these practices in the PHP implementation:

- Hash passwords with `password_hash()` and verify them with `password_verify()`.
- Use PHP sessions for administrator authentication.
- Require the shared `auth.php` check at the start of every protected admin page.
- Redirect unauthenticated visitors to the login page.
- Use prepared statements (PDO or MySQLi) for database queries.
- Validate submitted values on the server before `INSERT` or `UPDATE`.
- Escape output with `htmlspecialchars()` before rendering database content in HTML.
- Process delete requests through POST only, never through a GET link.
- Ask for confirmation before deleting a record.
- Validate image file types and sizes if uploads are supported.
- Keep real credentials and secrets out of public version control.

## Testing Checklist

### Public Website

- [ ] All public pages load.
- [ ] Navigation works on every public page.
- [ ] Header and footer are consistent.
- [ ] Catalog records are loaded from MySQL.
- [ ] At least five genuine catalog records are displayed.
- [ ] Layout works on desktop, tablet, and mobile.
- [ ] Images and local assets load correctly.
- [ ] Contact details and inquiry links are correct.

### Admin Authentication

- [ ] Administrator can log in with valid credentials.
- [ ] Invalid credentials are rejected.
- [ ] Passwords are stored as hashes, not plain text.
- [ ] Administrator can log out.
- [ ] Logged-out visitors cannot access protected pages by entering their URLs.
- [ ] Protected pages redirect unauthenticated visitors to login.

### CRUD

- [ ] Administrator can create a catalog record.
- [ ] Required fields are validated before insertion.
- [ ] Administrator can view all catalog records.
- [ ] Edit form displays the current record values.
- [ ] Administrator can update a record.
- [ ] Administrator can delete a record after confirmation.
- [ ] Deletion is processed through POST.
- [ ] Public catalog reflects additions, edits, and deletions without code changes.

### Database and Submission

- [ ] Database includes `users` and `products`.
- [ ] `products` contains at least five real records.
- [ ] SQL export imports successfully.
- [ ] README documents the database name, admin access instructions, and page list.
- [ ] Website PHP, CSS, JavaScript, and image assets are included.

## Project Information

| Detail | Information |
|---|---|
| **Project** | Studio OBRAHON |
| **Project Type** | Company Website — Track B (Shop) |
| **Business Category** | Creative Packaging & Branding Studio |
| **Location** | Kalibo, Aklan, Philippines |
| **Course** | ICT 123 — Web Information Systems |
| **Client Name in Proposal** | Kirk B. Soguilon |
| **Prepared By in Proposal** | Kia I. Soguilon |
| **Proposal Date** | August 28, 2026 |

### Brand Statement

> “We create packaging people don't want to throw away.”

Studio OBRAHON helps businesses turn ordinary packaging into something more personal, artistic, and memorable.

---

<div align="center">

  **STUDIO OBRAHON**

  Creative Packaging and Branding Studio

  <sub>Make the first impression part of the product.</sub>

</div>
