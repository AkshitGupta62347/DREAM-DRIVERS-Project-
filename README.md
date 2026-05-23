Dream Drivers — Student Applications CMS
A PHP/MySQL web application for managing student course applications. Built as part of the
ICT802 Capstone Project at the Victorian Institute of Technology.
Group: Cohort A · Group 1
Authors: Akshit Gupta (62347) · Aaditya Dhiman (62894) · Sanjay Kumar (62453)
Submission: Assessment 1 · Part E · Session 11
Overview
The Dream Drivers CMS is a secure, single-administrator Content Management System that
allows an authorised Administrator to manage student course applications — view, approve,
decline, edit, search, filter, add, and delete records — through a clean web-based dashboard.
Features
Secure Login — Brute-force lockout after 5 failed attempts (15-minute lockout)
CSRF Protection — All POST forms protected with CSRF tokens
Password Hashing — bcrypt via PHP password_hash() (PASSWORD_DEFAULT)
Session Security — HTTP-only cookies, SameSite=Strict, session ID regeneration on login
SQL Injection Prevention — All queries use PDO prepared statements
Real-time Dashboard — Live counts of Total, Pending, Approved, and Declined
applications
Full Application Management — Approve, Decline, Edit, Delete, and Add applications
Search & Filter — Keyword search + status filter, usable together
Responsive Layout — Optimised for desktop, tablet, and mobile browsers
Project File Structure
dream_drivers_fixed_v2/
│
├── index.php # Main entry point — routing, login,
dashboard, all sections
├── style.css # Layout, typography, status badges,
responsive breakpoints
├── setup.php # One-time admin account creation (DELETE
after use)
├── database.sql # MySQL schema + sample data
Requirements
Component Requirement
Operating System Windows 10/11, macOS, or Linux
Web Browser Google Chrome, Mozilla Firefox, or Microsoft Edge
Local Server XAMPP or WAMP (Apache + MySQL)
PHP Version 8.0 or higher
MySQLVersion MySQL 5.7+ or MariaDB 10.3+
Database Tool phpMyAdmin (included with XAMPP/WAMP)
Installation & Setup
1.Install XAMPP or WAMP
Download from https://www.apachefriends.org and install. Start both Apache and MySQL from
the Control Panel.
2. Copy Project Folder
Copy the dream_drivers_fixed_v2 folder into your web root:
XAMPP: C:\xampp\htdocs\
WAMP: C:\wamp\www\
├── README.md # This file
│
└── includes/
├── db.php # PDO database connection (DB_HOST, DB_NAME,
DB_USER, DB_PASS)
├── auth.php # Login, logout, session management, CSRF
tokens, brute-force lockout
├── section_applications.php # Approve/decline/delete POST actions,
search/filter, table render
└── section_app_form.php # Add/Edit form — validation, duplicate email
check, INSERT/UPDATE
3. Create the Database
Open http://localhost/phpmyadmin, click New, and create a database named:
4.Import the Schema
Select the dream_drivers_cms database → Import tab → Choose File → select database.sql →
click Go.
5. Configure Database Credentials
Open includes/db.php and confirm:
6. Create the Admin Account
Navigate to:
Enter a secure username and password (minimum 8 characters) and click Create Admin
Account.
⚠️IMPORTANT: Delete setup.php immediately after creating your account. Leaving it
accessible is a critical security vulnerability.
7. Log In
Navigate to:
Log in with your administrator credentials.
Usage
Dashboard
Displays real-time counts: Total Applications, Pending, Approved, Declined.
dream_drivers_cms
php
define('DB_HOST', 'localhost');
define('DB_NAME', 'dream_drivers_cms');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP — change if you have a MySQL password
http://localhost/dream_drivers_fixed_v2/setup.php
http://localhost/dream_drivers_fixed_v2/index.php
Managing Applications
Action How
View all Click All Applications in the sidebar
Search Type in the Search box (name, email, or course)
Filter by status Click Pending, Approved, or Declined in the sidebar
Approve Click the green Approve button on the application row
Decline Click the red Decline button on the application row
Edit Click the blue Edit button → update fields → Save Changes
Delete Click the red Delete button → confirm in the popup
Add new Click + Add NewApplication in the sidebar
Logging Out
Click your username avatar (bottom-left of sidebar) → Logout.
Security Notes
After setup, delete setup.php from the project folder
Change DB_PASS in includes/db.php to a strong password for any network-facing
deployment
Enable HTTPS for all production/internet-facing deployments
Set session.cookie_secure = true in php.ini for HTTPS-only sessions
Restrict phpMyAdmin to localhost in production environments
Known Issues
Bug ID Severity Description Status
BUG-01 High Login button stops responding after 5 failed attempts Fixed
BUG-02 Medium Mobile layout overlap on narrow screens Open
BUG-03 High Status filter lost afterApprove/Decline redirect Fixed
Bug ID Severity Description Status
BUG-04 Medium Duplicate email validation incorrect when editing (unchanged email) Fixed
BUG-05 Low Course dropdown doesn't select non-standard current value on edit form Fixed
License
This project was developed for educational purposes as part of ICT802 Capstone Project at the
Victorian Institute of Technology, 2026. Not licensed for commercial use.
References
XAMPP — Apache Friends
PHP Documentation — The PHP Group
MySQL Documentation — Oracle
phpMyAdmin Documentation — phpMyAdmin Project
VS Code Documentation — Microsoft
OWASP CSRF — OWASP Foundation
OWASP SQL Injection — OWASP Foundation
