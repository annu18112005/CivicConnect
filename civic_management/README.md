# Civic Issue Reporting & Accountability Management System

A beginner-friendly PHP + MySQL MCA project with five modules:
1. User & Authentication Management
2. Civic Complaint Management
3. Complaint Tracking & Resolution
4. Deadline & Escalation Management
5. Reports, Analytics & Feedback

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.x recommended
- MySQL / MariaDB
- Web browser

## Installation
1. Extract `civic_management.zip` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check `includes/config.php`. Default XAMPP settings are:
   - host: localhost
   - database: civic_management
   - username: root
   - password: blank
6. Open `http://localhost/civic_management/`.

## First admin account
For safety, public signup only creates Citizen accounts. Create the first administrator using phpMyAdmin after registering a citizen:
```sql
UPDATE users SET role='admin' WHERE mobile='YOUR_REGISTERED_MOBILE';
```
Replace the mobile number with the one used during signup. Log out and log in again.

## Demo workflow
1. Register a citizen and create a complaint.
2. Log in as admin and assign it to an officer.
3. Create an officer account through signup, then promote it in phpMyAdmin:
```sql
UPDATE users SET role='officer', department_id=1 WHERE mobile='OFFICER_MOBILE';
```
4. Log in as officer, update the complaint to In Progress, then Pending Verification and add resolution evidence/remarks.
5. Log in as citizen and confirm or reopen the complaint.
6. Admin can review overdue complaints and reports.

## Important notes
- This is an educational starter project. Review and harden it before any real-world deployment.
- Use HTTPS, secure session cookie settings, rate limiting, CSRF protection, stricter upload scanning, and audited role administration before production.
- Complaint deadlines are set from the category's default deadline. The escalation page flags overdue open complaints when an admin visits it.
- Uploads are stored under `uploads/`. Ensure PHP has permission to write there.
