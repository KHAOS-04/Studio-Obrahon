STUDIO OBRAHON
Creative packaging and branding studio website
ICT 123 Final Project, Track B (Shop)

Developer: Kia I. Soguilon - BSCS 4B

DATABASE
  Name:   studio_obrahon
  Tables: users, products

SETUP
  1. Copy the studio-obrahon folder into C:\xampp\htdocs\
  2. Open the XAMPP Control Panel and start Apache and MySQL.
  3. Open phpMyAdmin (http://localhost/phpmyadmin), click Import, choose
     database/studio_obrahon.sql and click Import. The file creates the
     studio_obrahon database itself, so there is no need to create it first.
  4. Visit http://localhost/studio-obrahon/

ADMIN LOGIN
  URL:      http://localhost/studio-obrahon/admin/login.php
  Username: admin
  Password: Obrahon2026!

PUBLIC PAGES
  Home      index.php
  Products  products.php
  Studio    studio.php

ADMIN PAGES (admin/)
  login.php            sign in
  dashboard.php        overview: counts, recent additions, all images
  categories.php       the six categories with live counts
  manage-category.php  one category's images: preview, edit, delete, reorder
  create-product.php   add an image (validated upload)
  edit-product.php     edit an image's details or replace its file
  delete-product.php   POST only
  reorder-product.php  POST only (up/down buttons and drag-and-drop "Save order")
  logout.php           POST only

TECH
  PHP 8 (PDO prepared statements, native sessions), MySQL / MariaDB,
  semantic HTML, CSS custom properties, vanilla JavaScript with Motion for
  JavaScript. Built with Vite: source in src/, build output in assets/dist/.
  Node.js is only needed to rebuild (npm install, then npm run build);
  the site itself runs from assets/dist/ with no Node at runtime.

NOTES
  - The inquiry form on the Studio page validates input but does not send
    email in this local demo. Its success message says so.
  - The .htaccess files keep config/, includes/, database/ and the source
    and build files from being downloaded through the browser.
