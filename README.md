# BlueCoat Painting Business Website

A responsive PHP/MySQL painting-business website for a business serving Grenada. It includes customer accounts, an owner/admin account, quote requests, property-photo uploads, quotation management, job progress and contact messages.

## Main features
- Five main customer pages: Home, Services, Request a Quote, My Requests / Tracking, and Contact.
- Customer registration and login. Customer pages require sign-in.
- Customer dashboard displays only the signed-in customer's requests, quotations and progress.
- Booking requests are saved in MySQL and receive a unique reference code.
- Customers can upload up to five JPG, PNG or WebP photos (5 MB each).
- Owner dashboard shows all requests and uploaded photos; owner can update status, quote amount and notes, and delete bookings.
- Contact form stores messages; owner can review and delete messages.
- Role separation: administrator login goes to the owner dashboard; customer login goes to the customer dashboard.
- PDO prepared statements, password hashing, CSRF protection, escaped output, randomized upload names, MIME/image validation, session cookie protections and basic browser-side validation.
- Responsive layout, keyboard focus indicators, skip link, accessible navigation toggle, hover/focus states and reduced-motion support.

## Requirements
- XAMPP with PHP 8.1+ and MySQL/MariaDB.
- PHP extensions: PDO MySQL, Fileinfo and GD (GD is recommended for image validation).
- VS Code (optional, for editing).


## Important limitations
This is a local coursework project starter, not a fully audited production service. It does not send automatic email/SMS notifications, take online payments, prevent schedule conflicts, or automatically confirm appointments. Customers see status updates when they sign in. A live deployment must use HTTPS, strong database credentials, backups, server-side upload limits and a host that supports PHP and MySQL. GitHub Pages alone cannot run PHP.

## Git workflow for the rubric
From the project folder in Git Bash:
```bash
git init
git add .
git commit -m "Initial painting business website"
git branch feature/customer-accounts
git switch feature/customer-accounts
# Make and test one feature at a time.
git add .
git commit -m "Add customer registration and login"
git switch main
git merge feature/customer-accounts
```
For a hosted GitHub repository, push the branch and open a Pull Request on GitHub before merging. Continue with separate branches/commits for admin CRUD, validation/accessibility and documentation. Do not invent historical commits; the Git history should reflect the work you actually perform from now on.

## Project report and AI disclosure
See `PROJECT-REPORT-GUIDE.md`. Include the actual prompts you used, explain what AI-assisted code you kept/modified, and test the project yourself. Do not claim that AI-generated code was written entirely without assistance.
