# USER MANUAL

## Retrieva – Campus Lost and Found Platform
### University of Makati (UMak)
**Web System and Technologies (Elective 4) — Case Study**

**Instructor: Engr. Michael C. Olivo**

---

## Chapter 1 – Introduction

### 1.1 System Overview

Retrieva is a prototype web-based Campus Lost and Found Platform designed for the University of Makati (UMak). It centralizes the recording, verification, and tracking of lost-item reports, found-item logs, ownership claims, and item pickups across campus.

The platform follows a structured end-to-end workflow:

- **Reporting or Logging Items:** Students and Professors submit lost-item reports, while authorized Security Personnel and Administrators log items turned in to campus custody.
- **Claiming & Verification:** Students and Professors browse available unclaimed items and submit an identifying detail without seeing sensitive item metadata. Security Personnel and Administrators review pending claims and approve, flag for manual review, or reject them.
- **Single-Use QR Pickup:** Once a claim is approved, the system generates a unique single-use 64-character hexadecimal QR token. The claimant presents the QR code from their Claims page, and Security or Admin staff scan or verify it to mark the item as returned.
- **Monitoring & Reporting:** Real-time notifications, analytics charts, downloadable CSV/PDF reports, and an Administrator-only audit trail keep all transactions transparent and accountable.

### 1.2 Purpose

Traditional campus lost-and-found processes often rely on paper logbooks, scattered social media posts, or manual walk-in inquiries, which can lead to:

- Lost or incomplete records of turned-in belongings.
- Difficulty verifying true ownership without accidentally revealing identifying details to unauthorized claimants.
- Slow communication when matching items or approving claims.
- Lack of auditability, proof of pickup, and structured reporting for campus administration.

Retrieva solves these problems by providing a secure, role-based, real-time web platform that enforces `@umak.edu.ph` campus authentication, protects item details until ownership is verified, issues single-use QR codes for item release, and generates exportable CSV and PDF reports.

### 1.3 Intended Users

Retrieva implements server-side Role-Based Access Control across four user roles:

- **Administrator (Admin):** Full system oversight. Has access to the Dashboard with Integrations Status, Found Items, Lost Items (All Active Reports), Claims review, Pending Verifications, QR Pickup Verification, Reports & Export (including the Admin-only Audit Trail report), the Audit Trail module, and Account Settings.
- **Security Personnel (Security):** Campus operations and verification staff. Has access to the Dashboard, Found Items logging and management, Lost Items (All Active Reports), Claims review, Pending Verifications, QR Pickup Verification, Reports & Export (Lost Items, Found Items, Claims, Pickups, and Item Inventory, excluding Audit Trail), and Account Settings.
- **Professor:** Campus faculty member. Has access to the client Dashboard, Lost Items (submitting lost-item reports), Claims (browsing unclaimed items, filing claims, viewing personal claim status and pickup QR codes), and Account Settings.
- **Student:** Campus student. Has access to the client Dashboard, Lost Items (submitting lost-item reports), My Reports (restricted to students to track, resolve, or delete their own searching reports), Claims (browsing unclaimed items, filing claims, viewing personal claim status and pickup QR codes), and Account Settings.

### 1.4 System Features

Only features implemented in the current Retrieva codebase are listed below:

- **User Authentication and Account Management:** Local email/password sign-in, account lockout after 5 consecutive failed attempts (15-minute cooldown), password reset flow, and Google reCAPTCHA v2 verification on Login and Forgot Password.
- **Google OAuth (Where Configured):** Campus-restricted `@umak.edu.ph` Google Sign-In and registration using Google OAuth, plus one-time Student ID and optional password setup modals.
- **TOTP-Based Multi-Factor Authentication:** Email-delivered 6-digit verification codes during local sign-in with a one-click pre-fill link and Paste Code support, plus optional authenticator app secret setup and disable in Account Settings.
- **Lost-Item Reporting:** Submit lost-item reports with category, optional custom Others category description, last-seen location, date lost, and description, plus a dedicated My Reports module for students.
- **Found-Item Registration and Management:** Log found items, filter by status, mark items as disposed, or delete records.
- **Item Matching:** Update lost-item report statuses (Searching, Matched, Resolved) in real time via AJAX, supported by the item matching records in the database.
- **Claims Management and Verification:** File claims against unclaimed found items, and allow Admin/Security staff to Approve, Reject, or Flag claims for manual review.
- **QR-Based Pickup Verification:** Automatic single-use QR token generation upon claim approval, claimant QR modal display, and staff camera scanner or manual 64-character token verification.
- **Notifications:** Persistent database-backed notification bell and real-time toast alerts across all user roles.
- **Search and Filtering:** Topbar global search on the Dashboard, scoped by role, plus status, date, and action filters in Found Items, Reports, and Audit Trail.
- **Dashboard Statistics and Real-Time Updates through Pusher:** Role-scoped KPI cards, 7-day line chart and category doughnut chart, and authenticated Pusher private channels that refresh statistics and module tables without page reloads.
- **Reports and Analytics:** Interactive report viewer with real-time AJAX date-range and status filtering across 6 report types.
- **CSV and PDF Exports:** Native PHP CSV exports with formula-injection protection and formatted PDF exports powered by Dompdf.
- **Audit Logs:** Dedicated Administrator-only Audit Trail module tracking login attempts, item actions, claim reviews, QR verifications, and report exports.
- **Account Settings and Security Preferences:** Profile overview, password change with a live 5-rule strength checklist, authenticator setup/disable modal, and personal activity history.

---

## Chapter 2 – System Requirements

### 2.1 Hardware Requirements

The following hardware specifications are intended for running Retrieva locally on a XAMPP server. These are general minimum and recommended requirements, separate from the specific development computer used to build the project.

**Table 1. Hardware Requirements**

| Component | Minimum Requirement | Recommended Requirement |
|-----------|--------------------|-----------------------|
| Processor (CPU) | Dual-core 2.0 GHz (x64) | Quad-core 2.4 GHz or higher |
| Memory (RAM) | 4 GB RAM | 8 GB RAM or higher |
| Storage | 2 GB free disk space | 5 GB free SSD space |
| Display | 1280 × 720 resolution | 1366 × 768 or 1920 × 1080 resolution |
| Camera (Optional) | None (manual QR token entry supported) | Built-in or USB webcam for live QR scanning |

### 2.2 Software Requirements

- **Operating System:** Microsoft Windows 10 or Windows 11 (64-bit)
- **Web Server Stack:** XAMPP for Windows (bundling Apache and MariaDB/MySQL)
- **Web Server:** Apache HTTP Server (included in XAMPP)
- **PHP:** PHP 8.0 or higher (tested with PHP 8.2.4)
- **Database:** MySQL / MariaDB (tested with MariaDB 10.4.28, InnoDB, utf8mb4_unicode_ci)
- **Dependency Manager:** Composer (for installing PHP packages)
- **Web Browser:** Modern browser (Google Chrome, Microsoft Edge, or Mozilla Firefox) with JavaScript enabled

**Required PHP Extensions:**
- `pdo_mysql` and `mysqli` (database connectivity)
- `curl` (Google OAuth, Pusher, and Google reCAPTCHA siteverify requests)
- `openssl` (HTTPS/TLS, password hashing, and token generation)
- `mbstring` and `dom`/`xml` (required by Dompdf for PDF generation)
- `json`, `session`, `fileinfo`, `filter`

**Composer Dependencies:**
- `league/oauth2-google` (^5.0)
- `phpmailer/phpmailer` (^7.1)
- `pusher/pusher-php-server` (^7.3)
- `dompdf/dompdf` (^3.1)

**Frontend CDN Libraries:**
- Chart.js v4 (dashboard analytics)
- Pusher JS 8.2.0 (real-time WebSockets)
- qrcodejs (claimant QR code rendering)
- html5-qrcode (staff camera QR scanning)
- Google reCAPTCHA v2 API

### 2.3 Network Requirements

**Localhost Access (Offline-Capable Core):**

Apache and MySQL communicate locally via `localhost` (127.0.0.1). Core local operations — such as local password login, logging found/lost items, filing and reviewing claims, manual QR token verification, viewing the Audit Trail, and exporting CSV/PDF reports — work over localhost without external internet access (assuming Composer dependencies are already installed).

**Internet Connectivity Required for External Integrations:**

- **Google OAuth:** Requires outbound HTTPS access to Google Accounts for `@umak.edu.ph` sign-in and registration.
- **Google reCAPTCHA v2:** Requires internet access in the user's browser to load the reCAPTCHA widget and on the server to verify tokens.
- **SMTP / Email Delivery (PHPMailer):** Requires outbound SMTP access (e.g., `smtp.gmail.com`, port 465) to send 6-digit verification codes unless `MAIL_DEV_MODE` is enabled for local logging.
- **Pusher Real-Time WebSockets:** Requires internet access for real-time dashboard/table synchronization and live notification bell updates, as well as loading the required CDN scripts.

---

## Chapter 3 – System Installation

### 3.1 Web Server Installation

1. Download the XAMPP for Windows installer (with PHP 8.0 or higher) from the official Apache Friends website.
2. Run the installer and install XAMPP to the default directory `C:\xampp`. Ensure Apache and MySQL (and phpMyAdmin) are selected.
3. Open the **XAMPP Control Panel**.
4. Click **Start** next to **Apache** and wait until the status turns green (ports 80/443).
5. Click **Start** next to **MySQL** and wait until the status turns green (port 3306).
6. Open a web browser and visit `http://localhost/dashboard/` to verify that Apache is running properly.

### 3.2 Application Installation

1. Obtain the Retrieva source code either by cloning the GitHub repository or extracting the project archive.
2. Place the project folder inside `C:\xampp\htdocs\` so the application root is `C:\xampp\htdocs\Retrieva`.
3. Open PowerShell or Command Prompt, navigate to the project directory, and install Composer dependencies:

```bash
cd C:\xampp\htdocs\Retrieva
composer install
```

If Composer is installed via XAMPP's `composer.phar`, run:

```bash
php C:\xampp\php\composer.phar install
```

4. Verify that the `vendor` directory and `vendor/autoload.php` are present.

### 3.3 Database Installation

Retrieva includes two SQL files in the `database` folder:

- **`database/schema.sql`** — The intended clean database schema (creates the `retrieva_db` database, all core tables, and a starter `admin@umak.edu.ph` account).
- **`database/retrieva_db.sql`** — A phpMyAdmin sample data export containing sample records and tables.

**To install the database using phpMyAdmin:**

1. Open your browser and navigate to `http://localhost/phpmyadmin/`.
2. Click **New** in the left sidebar.
3. Enter the database name (e.g., `retrieva_db`), select collation `utf8mb4_unicode_ci`, and click **Create**.
4. Select your newly created database in the left sidebar, then click the **Import** tab at the top.
5. Click **Choose File** and select either the clean schema file or the sample data export.
6. Scroll down and click **Import** (or **Go**). Wait for the green confirmation banner indicating all queries executed successfully.

### 3.4 Database Configuration

Open the database configuration file and verify that the PDO connection constants match your local MySQL/MariaDB setup:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'your_database_name'; // e.g., 'retrieva_db'
const DB_USER = 'your_db_username';   // XAMPP default: 'root'
const DB_PASS = 'your_db_password';   // XAMPP default: '' (blank)
```

### 3.5 Application Configuration

Review the following configuration files before using optional external integrations:

**Local Application URL:** Access the application in your browser at `http://localhost/Retrieva/`. To open the sign-in screen directly, navigate to `http://localhost/Retrieva/auth/login.php`.

**Google OAuth Configuration:** If Google Sign-In (`@umak.edu.ph`) is enabled, update the Google OAuth Client ID, Client Secret, redirect URI, and allowed email domain with your Google Cloud OAuth 2.0 Web Application credentials:

```php
const GOOGLE_CLIENT_ID     = 'YOUR_GOOGLE_CLIENT_ID';
const GOOGLE_CLIENT_SECRET = 'YOUR_GOOGLE_CLIENT_SECRET';
const GOOGLE_REDIRECT_URI  = 'http://localhost/Retrieva/database/google_oauth_callback.php';
const ALLOWED_EMAIL_DOMAIN = 'umak.edu.ph';
```

**SMTP / Email Configuration:** Configure your SMTP host, port, username, and app password to deliver 6-digit TOTP and password-reset emails. For offline local testing without SMTP, set `MAIL_DEV_MODE = true` so codes are written to the PHP error log instead of sending live emails:

```php
const MAIL_DEV_MODE = false; // Set to true for local error_log testing
$mail->Host     = 'smtp.gmail.com';
$mail->Username = 'your_campus_email@umak.edu.ph';
$mail->Password = 'YOUR_APP_PASSWORD';
```

**Pusher Real-Time Configuration:** Ensure the Pusher App ID, Key, Secret, and Cluster match your Pusher Channels app, and confirm the matching public key and cluster are set in the dashboard's JavaScript configuration.

**Google reCAPTCHA v2 Configuration:** Store your Google reCAPTCHA v2 Site Key and Secret Key in the dedicated configuration file:

```php
<?php
define('RECAPTCHA_SITE_KEY',   'YOUR_RECAPTCHA_SITE_KEY');
define('RECAPTCHA_SECRET_KEY', 'YOUR_RECAPTCHA_SECRET_KEY');
```

> **Security Note:** The reCAPTCHA configuration file (`database/recaptcha_config.php`) is listed in `.gitignore` and must never be committed to a public repository.

---

## Chapter 4 – System Operation

### 4.1 System Login

All users — Students, Professors, Security Personnel, and Administrators — sign in through the same gateway at `http://localhost/Retrieva/auth/login.php`.

**[Insert Screenshot: Login Page]**

#### Option A: Email and Password Sign-In (With TOTP)

1. Open the sign-in page.
2. Enter your registered `@umak.edu.ph` email address and password.
3. *(Optional)* Check **Remember Me** to save your email locally in your browser.
4. Complete the **Google reCAPTCHA v2** checkbox ("I'm not a robot").
5. Click **Sign In**.

> **Note:** Five consecutive failed password attempts trigger a **15-minute security cooldown lockout**.

6. Upon password verification, you are redirected to the **Two-Factor Security** page.
7. Check your email inbox for the 6-digit security code:
   - Click **Open Two-Factor Security** in the email to open the page with the code pre-filled, or
   - Copy the 6-digit code from the email and click **Paste Code** (or type the digits into the boxes).
8. Click **Verify Code** to enter your Dashboard.

**[Insert Screenshot: Two-Factor Security Verification Page]**

#### Option B: Google Sign-In (@umak.edu.ph)

1. On the Sign In page, click **Sign in with Google** (or **Register here** for new `@umak.edu.ph` accounts).
2. Choose your official `@umak.edu.ph` Google account.
3. On first sign-in:
   - Students without a Student ID on file are prompted by a modal to enter their Student ID before continuing.
   - Google-authenticated users without a local password are offered an optional modal to set a fallback password (or click **Later**).

#### Forgot Password Flow

1. Click **Forgot Password?** on the Sign In page.
2. Enter your `@umak.edu.ph` email, complete the reCAPTCHA checkbox, and click **Send Security Code**.
3. Enter the 6-digit code sent to your email (or click **Back to Sign In** if you cannot receive the code).
4. Set and confirm your new password, then return to the Sign In page to sign in.

### 4.2 Dashboard

After signing in, users land on the Dashboard. The interface adapts automatically based on your role:

- **Navigation Sidebar:** Displays only the modules permitted for your role, along with a live red badge on Pending Verifications for Admin/Security users.
- **Top Header Bar:**
  - **Global Search:** Search items or claims.
  - **Notification Bell:** Shows an unread count badge and a dropdown of recent system, report, and claim notifications. Opening the dropdown marks notifications as read; **Clear all** clears your notification list.
  - **User Menu:** Displays your profile avatar, name, and role, with links to Profile overview, Settings, and Log out.
- **KPI Stat Cards:**
  - *Admin / Security:* Total Found Items, Total Lost Reports, Total Claims, and Items Returned (blue card).
  - *Student / Professor:* Available Unclaimed, My Lost Reports, My Total Claims, and Successful Claims (blue card).
- **Analytics & Widgets:**
  - **Items Overview:** Interactive 7-day line chart comparing Found vs. Lost items.
  - **Recent Found Items:** Shows the 5 most recent found items (with smart masking applied for Student/Professor views).
  - **Pending Verifications Summary** *(Admin / Security only):* Quick count of claims awaiting review.
  - **Items by Category:** Interactive doughnut chart and category count breakdown.
  - **Quick Actions:** Role-specific shortcut buttons.
  - **All Systems Secure & Integrations Status** *(Admin / Security; Integrations card is Admin-only):* Displays Google OAuth and live Pusher WebSocket connection status.

**[Insert Screenshot: Admin Dashboard]**

**[Insert Screenshot: Student Dashboard]**

### 4.3 User Management

Retrieva does not include a separate User Management CRUD page for creating, editing, or deleting user accounts from the dashboard. Instead:

- **Account Creation:** New Student/Campus accounts are provisioned automatically when users sign in with an `@umak.edu.ph` Google account, or via database seed/import for local Staff/Admin accounts.
- **Self-Service Account Management:** Every signed-in user can view their profile details (Name, Email, Role, and Student ID if applicable), change their password using the 5-rule strength checklist, enable or disable an authenticator app (TOTP), and review their personal activity history.
- **Administrator Account Monitoring:** Administrators monitor all login successes, failed password attempts, account lockouts, blocked-account attempts, and password/TOTP changes through the Audit Trail module and real-time admin notifications.

### 4.4 Main Transactions

#### 1. Submitting a Lost-Item Report (All Roles)

1. Click **Lost Items** in the sidebar.
2. Fill out the **Report a Lost Item** form:
   - Item name
   - Category *(if you select Others, an additional Specify item type / description field appears)*
   - Last seen location
   - Date lost
   - Description (identifying features such as color, brand, or contents)
3. Click **Submit Report**. Admin and Security staff receive a notification of the new report.
4. *(Students)* Click **My Reports** to view your submitted reports, click **Mark Resolved** when recovered, or **Delete** a report while its status is still *Searching*.

**[Insert Screenshot: Lost Items Reporting Form]**

#### 2. Viewing Found Items

- *Students & Professors:* Open **Claims** to browse the list of currently Unclaimed found items (category, location found, and date found).
- *Admin & Security:* Open **Found Items** to view all found items across all statuses (Unclaimed, Pending Verification, Claimed, Disposed).

#### 3. Logging a Found Item (Admin & Security Only)

1. Open **Found Items** from the sidebar.
2. Under **Log a Found Item**, enter the Item name, select the Category (and fill in Specify item type / description if Others is selected), enter Location found, and select Date found.
3. Click **Log Found Item**. The status starts as *Unclaimed*, and users are notified.
4. From the **All Found Items** table, authorized staff can also click **Dispose** (with confirmation modal) on unclaimed items or **Delete** a record.

**[Insert Screenshot: Found Items Management Page]**

#### 4. Reviewing and Matching Items (Admin & Security Only)

1. Open **Lost Items**.
2. Scroll to **All Active Reports**.
3. Use the status dropdown in the Actions column of any row to switch a report between *Searching*, *Matched*, and *Resolved*.
4. The status updates immediately in-place via AJAX without reloading the page and notifies the reporter.

#### 5. Submitting a Claim (Student & Professor)

1. Open **Claims** from the sidebar.
2. Locate the matching item in the unclaimed items table.
3. In the **Claim** column, type a specific **Identifying detail** proving ownership (for example, unique stickers, serial number, or contents).
4. Click **Claim**. The item is locked as *Pending Verification*, and Admin/Security staff are notified.

**[Insert Screenshot: Student Claims Page]**

#### 6. Reviewing and Approving or Rejecting Claims (Admin & Security Only)

1. Open **Pending Verifications** or **Claims**.

   > **Note:** In Pending Verifications, claims flagged for Manual Review appear first.

2. Compare the claimant's submitted **Answer** against the item's logged details.
3. Choose an action:
   - **Approve** — Marks the claim *Approved*, updates the found item to *Claimed*, generates a unique single-use pickup QR token, and notifies the claimant.
   - **Flag** — Moves a *Pending* claim to *Manual Review* for closer inspection.
   - **Reject** — Marks the claim *Rejected* and returns the found item to *Unclaimed*.

**[Insert Screenshot: Pending Verifications Page]**

#### 7. QR Pickup Verification & Confirming Item Return

**Claimant Side:** Once a claim is approved, the Student or Professor opens **Claims**, scrolls to **My Claims**, and clicks **View Pickup QR** to display their single-use QR code and 64-character token.

**Security / Admin Side:**

1. Open **QR Pickup Verification**.
2. Click **Start Camera** (select camera if multiple are available) and point it at the claimant's QR code, **or** paste the 64-character hexadecimal token into **Manual QR Token Fallback** and click **Verify Token**.
3. The system verifies the token in a database transaction, marks the pickup timestamp and verifying staff member, displays the Verification Result card, updates the Pickup Queue & Recent Verifications table, and notifies the claimant that the item has been picked up. Each QR code can only be used once.

**[Insert Screenshot: QR Pickup Verification Page]**

### 4.5 Search

- **Dashboard Global Search:** Available in the top header bar when viewing the Dashboard. Type at least 2 characters to search across matching found items, lost items, and claims. Results are automatically filtered by your role — Admin/Security search all records, while Students/Professors search unclaimed found items and their own lost reports/claims. Click any result to jump directly to the corresponding module.
- **Module-Specific Filters:**
  - *Found Items:* Filter the table by status (All statuses, Unclaimed, Pending Verification, Claimed, Disposed).
  - *Reports:* Filter dynamically by report type, status, Date from, and Date to via AJAX.
  - *Audit Trail:* Search by user name, email, details, or IP address, and filter by action type.

### 4.6 Reports

Authorized Admin and Security users click **Reports & Export** in the sidebar.

1. Select a **Report type:**
   - Lost Items Report
   - Found Items Report
   - Claims & Claim Status Report
   - Pickups & QR Verification Report
   - Item Inventory Summary
   - Security & System Audit Trail Report *(restricted to Administrators only; hidden and blocked server-side for Security)*
2. *(Optional)* Choose a Status filter, **Date from**, and **Date to**. The report table updates automatically via AJAX without reloading the page.
3. Click **Reset Filters** to clear all active filters.
4. Click **Export CSV** to download a spreadsheet-safe UTF-8 CSV file, or **Export PDF** to download a formatted PDF report generated with Dompdf.

**[Insert Screenshot: Reports and Export Page]**

### 4.7 Logout

1. Click your profile name/avatar in the top-right corner of the header bar.
2. Click **Log out**.

The system records a logout entry in the audit trail, clears and destroys the PHP session, and redirects you to the Sign In page. Always log out when using shared campus or security-desk computers.

---

## Chapter 5 – Administrator Guide

### 5.1 User Accounts

Administrators oversee campus account activity rather than manually creating or deleting user rows in the UI:

- **Seeded & OAuth Accounts:** Local Admin/Security accounts are created during database setup or SQL administration, while Students and Faculty can sign up/sign in using `@umak.edu.ph` Google OAuth.
- **Account Security Controls:**
  - Local accounts lock automatically for 15 minutes after 5 failed password attempts.
  - Accounts with `status = 'blocked'` in the `users` table are prevented from signing in (both local and Google OAuth) and trigger an admin alert.
- **Personal Account Settings:** Administrators can update their own password (enforcing at least 8 characters, uppercase, lowercase, number, and special character) and manage their own TOTP authenticator secret.

### 5.2 Roles and Permissions

Access control is enforced server-side. Admin and Security do not have identical access.

**Table 2. Roles and Permissions**

| Module / Capability | Admin | Security | Professor | Student |
|---------------------|:-----:|:--------:|:---------:|:-------:|
| Dashboard | Full Stats & Widgets | Full Stats & Widgets | Client Stats & Widgets | Client Stats & Widgets |
| Integrations Status Card (Dashboard) | ✅ | ❌ | ❌ | ❌ |
| Found Items | ✅ | ✅ | ❌ | ❌ |
| Lost Items – Submit Report | ✅ | ✅ | ✅ | ✅ |
| Lost Items – All Active Reports & Status Update | ✅ | ✅ | ❌ | ❌ |
| My Reports | ❌ | ❌ | ❌ | ✅ |
| Claims – Browse Unclaimed & File Claim | ❌ | ❌ | ✅ | ✅ |
| Claims – Approve / Reject / Flag | ✅ | ✅ | ❌ | ❌ |
| Pending Verifications | ✅ | ✅ | ❌ | ❌ |
| QR Pickup Verification | ✅ | ✅ | ❌ | ❌ |
| Reports & Export (Lost, Found, Claims, Pickups, Inventory) | ✅ | ✅ | ❌ | ❌ |
| Reports & Export – Audit Trail Report | ✅ | ❌ | ❌ | ❌ |
| Audit Trail Module | ✅ | ❌ | ❌ | ❌ |
| Settings | ✅ | ✅ | ✅ | ✅ |
| Pusher `private-staff` Channel | ✅ | ✅ | ❌ | ❌ |

### 5.3 System Configuration

Retrieva separates user-level settings from server/developer configuration:

- **User-Accessible Settings:** Password updates, TOTP authenticator setup/disable, and personal activity history.
- **Server / Developer Configuration Files** *(edited directly on the server by an Administrator/Developer):*
  - **Database configuration:** MySQL/MariaDB PDO connection, session cookie parameters, CSRF helpers, and RBAC guards.
  - **Google OAuth configuration:** Google OAuth 2.0 Client ID, Client Secret, redirect URI, and allowed email domain.
  - **SMTP / Email configuration:** PHPMailer SMTP credentials and `MAIL_DEV_MODE` toggle.
  - **Pusher Real-Time configuration:** Pusher App ID, Key, Secret, and Cluster.
  - **Google reCAPTCHA v2 configuration:** Site Key and Secret Key (excluded from Git via `.gitignore`).

### 5.4 Audit Logs

The Audit Trail module is restricted exclusively to the `admin` role.

**Recorded Events:**

- *Authentication:* `login_password_ok`, `login_success`, `login_failed`, `login_blocked`, `account_locked`, `google_signup`, `google_login`, `logout`, `password_changed`, `password_set`
- *Transactions:* `found_item_logged`, `found_item_status_changed`, `found_item_deleted`, `lost_item_reported`, `lost_item_status_changed`, `lost_item_deleted`, `claim_filed`, `claim_approved`, `claim_rejected`, `claim_manual_review`, `pickup_verified`, `report_exported`

**Viewing & Filtering:**

1. Click **Audit Trail** in the sidebar.
2. Search by user name, email, details, or IP address, or filter by a specific **Action** from the dropdown.
3. Browse paginated results (25 events per page) showing timestamp, user/role, color-coded action badge, details, and IP address.

> **Importance:** Regular monitoring helps Administrators detect brute-force login attempts, verify staff claim approvals and QR pickups, and audit exported reports.

**[Insert Screenshot: Admin Audit Trail Page]**

### 5.5 Backup

Perform regular backups of both the database and application files:

**Database Backup via phpMyAdmin:**

1. Open `http://localhost/phpmyadmin/` and select your Retrieva database (e.g., `retrieva_db`).
2. Click the **Export** tab at the top.
3. Select **Quick** (or **Custom** to verify all tables are selected and Structure and data are enabled), keep the format as **SQL**, and click **Export**.
4. Save the `.sql` file with a clear date stamp (e.g., `retrieva_backup_YYYYMMDD.sql`) in a secure location outside `htdocs`.

**Application Files & Media Backup:**

- Copy the entire Retrieva project folder (or back up its `assets`, `database`, `dashboard`, `auth`, `composer.json`, and `composer.lock`) to secure external or cloud storage.
- Ensure private configuration files are stored securely and never uploaded to public repositories.

### 5.6 Restore

Follow these steps carefully when restoring a backup:

**Database Restore via phpMyAdmin:**

1. Open `http://localhost/phpmyadmin/`.
2. **Precaution:** Verify the target database name matches the database configured for Retrieva, and back up any current data before overwriting.
3. Create a fresh empty database (with `utf8mb4_unicode_ci`) or drop old tables in the target database so existing tables do not conflict with `CREATE TABLE` statements.
4. Select the target database, open the **Import** tab, choose your `.sql` backup file, and click **Import**.
5. Confirm schema compatibility (including the `notifications` table and `other_category` columns if restoring into a newer codebase).

**Application Files Restore:**

1. Restore the backed-up Retrieva project folder into `C:\xampp\htdocs\Retrieva`.
2. If the `vendor` directory was not included in the backup, run `composer install` inside the project folder.
3. Verify the database and reCAPTCHA configuration files are present and properly configured, then test sign-in at `http://localhost/Retrieva/auth/login.php`.

