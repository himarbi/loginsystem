LOGIN SYSTEM PROJECT - CA236
========================================

Student Name: Ibrahim Abukar Ahmed
Student ID: C1230525
Class: CA236

i used some help from Different Ai models like copilot Chatgpt


Project Description
-------------------
A simple PHP and MySQL login system with user registration, login,
logout, protected dashboard, admin-only access, a 15-minute inactive
session timeout, username indexing, and a remember-username cookie.

Files Included
--------------
1. database.sql
2. db.php
3. auth.php
4. register.html
5. login.html
6. remember_username.php
7. dashboard.php
8. admin.php
9. logout.php

Requirements
------------
- XAMPP (Apache and MySQL)
- PHP 7.4 or later (PHP 8+ recommended)
- MySQL
- PHP mysqli extension enabled

Installation
------------
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin and run/import database.sql.
3. Copy this folder into your XAMPP htdocs directory.
4. Open db.php and update the database credentials if necessary.
5. Visit http://localhost/CA236_Login_System/register.html
   to create a normal user account.
6. Visit http://localhost/CA236_Login_System/login.html to log in.

Creating an Admin
-----------------
Public registration always creates a normal user account. To promote
an account, run this SQL command in phpMyAdmin:

Replace your_username with the account's actual username. Log out and
log in again so the new role is stored in the session.

How the Features Work
---------------------
- Passwords are stored using password_hash() and checked with
  password_verify().
- Prepared statements are used for database queries.
- dashboard.php requires a valid logged-in session.
- admin.php checks that the session role is admin.
- Sessions expire after 15 minutes of inactivity.
- The username is indexed in the users table.
- The optional cookie remembers only the username, never the password.
- AJAX is implemented with JavaScript fetch().

Security Note
-------------
For a production website, use HTTPS, secure server configuration,
CSRF protection, rate limiting, and secure cookie settings.
