# Project Report Guide — Painting Business Booking and Job Management Website

> Use this as a guide and replace every bracketed item with your actual information, screenshots and results. Do not claim tests or hosting that you have not completed.

## 1. Introduction and objectives
This project is a responsive website for a painting business operating in Grenada. Its objective is to provide customers with a convenient way to learn about services, create an account, submit painting requests, upload property photos, receive quotations and monitor job progress. The administrator can review requests, manage quotations and update job statuses.

## 2. Business description
Business name: Jerry Paints.
Location/service area: Grenada.
Contact: jerryCharles@gmail.com.

## 3. Technologies
- HTML5: semantic page structure and forms.
- CSS3: responsive layout, typography, colour system, transitions and accessibility focus states.
- JavaScript: mobile navigation, client-side form feedback and photo selection validation.
- PHP: registration, login, session access control, form processing, file uploads and administrator actions.
- MySQL: customer accounts, administrator accounts, bookings and messages.
- XAMPP/phpMyAdmin: local PHP/MySQL development and database administration.

## 4. Design and implementation
Describe the blue-and-white visual design, navigation, five main customer pages, customer portal, owner dashboard, form design, responsive breakpoints and photo upload workflow. Insert screenshots of the actual running site on desktop and mobile.

## 5. Database design
The database is `bluecoat_painting` and contains four tables:
- `admins`: administrator email and password hash.
- `customers`: customer name, email, phone and password hash.
- `bookings`: customer reference, service details, preferred date, photo filenames, job status and quotation.
- `messages`: contact messages associated with the customer account.

Explain primary keys, unique email/reference fields, the customer-to-bookings relationship and the customer-to-messages relationship. Include an ERD generated from the actual imported schema.

## 6. Testing and deployment
Record the actual results of the tests below. Include your actual hosting URL only after deployment.
- [ ] Customer registration with valid details.
- [ ] Duplicate email registration is rejected.
- [ ] Login works for customer and administrator roles.
- [ ] Protected customer pages redirect signed-out visitors to login.
- [ ] Customer A cannot see Customer B's requests.
- [ ] Booking is saved and unique reference is generated.
- [ ] Valid image upload works; oversized/unsupported images are rejected.
- [ ] Administrator can view photo, update status and quotation.
- [ ] Customer sees the updated quotation/status in their portal.
- [ ] Administrator can delete a booking and contact message.
- [ ] Contact form stores messages.
- [ ] Invalid form inputs are rejected.
- [ ] Navigation and layout work on desktop and mobile.
- [ ] Keyboard focus and skip link can be used.
- [ ] Git commits and pull request workflow are visible in repository history.


## 7. ## 7. Security and Limitations

### Security

The BlueCoat Painting website uses PHP and MySQL to manage customer accounts, bookings, messages and property images. Security is important because the website handles customer information.

The following security practices are relevant to the project:

- **Password hashing:** Passwords should be stored as secure hashes using PHP's `password_hash()` function and checked using `password_verify()`. Passwords should never be stored as plain text.
- **Prepared SQL statements:** Database queries should use prepared statements with bound parameters to reduce the risk of SQL injection.
- **CSRF protection:** Forms that perform important actions should use CSRF tokens. These tokens help prevent unauthorized websites from submitting requests on behalf of a logged-in user. This protection must be confirmed in the form-handling code.
- **Output escaping:** User-submitted information should be escaped before being displayed on web pages, using a function such as `htmlspecialchars()`. This helps reduce the risk of cross-site scripting (XSS).
- **Session cookie settings:** Login sessions should use secure cookie settings, including HttpOnly and SameSite. The Secure setting should also be enabled when the website is running over HTTPS.
- **Image validation:** Uploaded property images should be checked for permitted file types, file sizes and valid image content. Uploads should use safe filenames to reduce the risk of malicious files being uploaded.

Before the website is used by real customers, all these protections must be checked and any missing safeguards implemented.

### 7. Limitations

Although the website supports important painting business activities, it has some limitations:

1. It does not automatically send email or SMS notifications when customers submit bookings or when administrators update job information.
2. It does not support online payment processing.
3. It does not automatically detect scheduling conflicts between different bookings.
4. It does not instantly confirm appointments. Booking requests must be reviewed and approved by the administrator.
5. Customers must log in to view their booking information and any available job updates.

For live business use, the website requires secure hosting, an active HTTPS certificate, secure database credentials, regular database and file backups, and a privacy notice explaining how customer information is collected, stored and used.

---

## 8. Reflection and Conclusion

Developing the BlueCoat Painting website helped me improve my understanding of web development and how front-end and back-end technologies work together. I gained practical experience using HTML, CSS and JavaScript to create the website's interface, while using PHP and MySQL to manage customer information and website functionality.

One of the most challenging parts was connecting the PHP pages to the MySQL database and making sure that information submitted through forms was saved correctly. Setting up the administrator account, managing customer bookings and allowing property images to be uploaded also required testing and troubleshooting.

I tested the main website features, including customer registration, administrator login, booking submissions, contact messages, property photo uploads, quotations and job status updates. These tests helped me identify and correct setup issues and confirm that the main features worked locally using XAMPP.

If I were to improve the project further, I would add automatic email and SMS notifications, online payment processing, calendar scheduling and stronger security protections. I would also continue improving the website's design and test it thoroughly on different devices.

Overall, this project gave me valuable experience building a functional database-driven website for a painting business and helped me understand the process of developing, testing and preparing a website for deployment.

---

## 9. AI Use Disclosure

During the development of the BlueCoat Painting website, I used AI tools occasionally to get guidance and assistance with certain parts of the project. This was helpful when planning features, working with PHP and MySQL, fixing errors and improving the overall design of the website.

Some of the ways I used AI assistance included:
- Getting ideas for features to include in the painting business website.
- Understanding how to connect PHP with a MySQL database.
- Getting help with errors and troubleshooting.
- Finding ways to improve the website's layout and responsiveness.
- Getting guidance on features such as customer bookings, image uploads and the administrator dashboard.

### Prompts
- "What features would be useful for a painting business website?"
- "How do I connect my PHP website to a MySQL database?"
- "How can I fix errors in my PHP code?"
- "How can I make my website look better on mobile devices?"
- "How can I display customer bookings in an admin dashboard?"

I was involved in setting up, customizing and testing the website throughout the project. I also made adjustments to ensure the features suited the needs of BlueCoat Painting. AI was mainly used as a support tool when I needed extra guidance, while I reviewed the suggestions and tested the website to make sure everything worked properly.
