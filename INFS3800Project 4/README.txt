INFS 3800 Project - Ryan Tran

SETUP
1. Run INFS3800Project.sql in MySQL (creates DB, user joe/joe123, tables, and login jma/jma123).
2. Put this folder in your PHP server root (XAMPP htdocs, etc.) and open index.php.
3. Add your profile photo as img/Portfolio.png.

WORKFLOW
Public:  index.php, public_info1.php, public_info2.php
Login:   login.php (collector) -> login_handler.php (DB checkup, session setup, redirect)
         success -> private_home.php (Main Menu) | failure -> login_failure.php
Private: private_home.php (Main Menu), private_info1.php, private_info2.php
Search:  search.php (collector) -> search_handler.php (DB query) -> search_result.php
Shared template: includes/header.php, includes/footer.php, css/style.css, js/main.js
Session check (common): includes/session_check.php


CHECKPOINT 3 (server-side functions: Login + Search, both fully database-driven, no hard coding)
- Login:  login.php -> login_handler.php checks the typed username/password against the `users` table
          (prepared statement, SHA-256 hashed password). Test credential: jma / jma123
- Search: search.php -> search_handler.php -> search_result.php; handler queries the `portfolio_items` table (prepared statement, LIKE
          on title/description/category). Try keywords such as: Python, Power BI, intern, Docker.
- Database connection (includes/db.php): user joe / password joe123, database INFS3800Project.
- SQL script INFS3800Project.sql begins with the required DROP USER / DROP DATABASE statements, then
  creates the database, user joe (all privileges on INFS3800Project), and both tables with data.
