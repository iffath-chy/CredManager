# CredManager

**Know who owes you. Know who you owe.**

CredManager is a web app for tracking money **lent** and **borrowed**. It works like a digital *khata* for individuals, freelancers and small shops: record debts, take partial repayments in BDT (cash, bKash, Nagad), see what is overdue, and keep personal and business records separate.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-4-FF6384?logo=chartdotjs&logoColor=white)

> **Course project:** SWE-322 Web Programming Practice Lab, Metropolitan University
> **Author:** Iffath Parvez Choudhury · ID 242-134-011 · Batch 7th · Department of Software Engineering
> **Submitted to:** Lukman Hussain Nakib, Adjunct Faculty

---

## Contents

1. [The problem](#the-problem)
2. [Screenshots](#screenshots)
3. [Features](#features)
4. [Course requirements checklist](#course-requirements-checklist)
5. [Tech stack](#tech-stack)
6. [Quick start](#quick-start)
7. [Optional: Google sign-in and AI assistant](#optional-google-sign-in-and-ai-assistant)
8. [Pages and routes](#pages-and-routes)
9. [Database design](#database-design)
10. [Business rules](#business-rules)
11. [Security](#security)
12. [The AI assistant](#the-ai-assistant)
13. [Project structure](#project-structure)
14. [AI usage statement](#ai-usage-statement)
15. [Limitations and future work](#limitations-and-future-work)
16. [Credits](#credits)

---

## The problem

People and small shops track loans, customer credit and supplier dues in notebooks or spreadsheets. Records get lost, due dates are forgotten, partial payments are miscounted, and it is hard to see who owes what. Ordinary expense trackers record *spending*, not *money owed*.

CredManager focuses on **two-way debt management**: money owed to you and money you owe, with full repayment history for every person.

## Screenshots

| Dashboard | Debt details |
|---|---|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Debt details](docs/screenshots/debt-view.png) |

| Debts list | AI assistant |
|---|---|
| ![Debts](docs/screenshots/debts.png) | ![Assistant](docs/screenshots/assistant.png) |

| Mobile view |
|---|
| ![Mobile](docs/screenshots/mobile.png) |

## Features

### Core
- **Accounts:** sign up, log in and out, edit profile, change password. Passwords are hashed.
- **Contacts:** individuals, customers and suppliers, with search and pagination.
- **Debts:** record money *lent* or *borrowed* with amount, description, reference number, loan date and due date. Full create, read, update and delete.
- **Partial repayments:** pay a debt in instalments. The outstanding balance is always calculated, never typed in by hand.
- **Personal and business workspaces:** one switch in the top bar separates personal records from each business you add.
- **Search, filter and pagination** on the debts list: contact or description, lent/borrowed, active/overdue/completed, and a date range. Ten rows per page.
- **Fetch (AJAX) actions with loading spinners:** delete rows, record and reverse repayments, create share links, save the theme, all without reloading the page.

### What makes it more than an expense tracker
| Feature | What it does |
|---|---|
| **Net balance per contact** | If you lent someone ৳5,000 and borrowed ৳2,000 from them, it shows *"They owe you ৳3,000"*. |
| **Aging report** | Overdue money grouped into 1–30, 31–60 and 60+ days, as accountants do. |
| **Reversible repayments** | A repayment is never edited or deleted. A mistake is *reversed*, so the history stays honest. |
| **Shareable statement** | A read-only link with a random token. The other person can see the balance with no account. |
| **WhatsApp reminder** | One click opens WhatsApp with a polite message that includes the amount and due date. No API needed. |
| **Local payment methods** | BDT amounts, with Cash, bKash, Nagad, Bank and Other. |
| **Alerts** | Reminders for debts that are overdue or due within three days. |

### Advanced
- **Dashboard** with totals (to receive, to pay, net, overdue), the aging report and a Chart.js bar chart of lent vs borrowed per month
- **Admin dashboard** with user, debt and repayment statistics. Only admins can delete users.
- **CSV export** of your debts (protected against spreadsheet formula injection)
- **Dark and light mode**, saved per user. The default look is Spotify-inspired.
- **Google sign-in** using OAuth 2.0
- **AI assistant** that uses tools to answer questions about your debts, and asks for your confirmation before it changes anything
- **Security extras:** CSRF tokens, login attempt limits, ownership checks, and a small JSON API under `api/`
- **Responsive design:** a sidebar on desktop and a bottom tab bar on phones

## Course requirements checklist

| Requirement | Where it is |
|---|---|
| Bootstrap, responsive on phone and desktop | Whole UI, sidebar and tab bar layouts |
| Form checks before submit | `assets/js/script.js` plus server-side validation in every form |
| Signup and login | `signup.php`, `login.php`, `google-login.php` |
| Pages only for logged-in users | `require_login()` on every protected page |
| PHP OOP | `classes/` (nine classes) |
| MySQL with prepared statements | PDO, with `ATTR_EMULATE_PREPARES` turned off |
| Hashed passwords | `password_hash()` and `password_verify()` |
| Permissions (only admins can delete) | `admin.php` with `require_admin()` |
| Friendly errors | `try/catch` around database calls, with errors logged, never shown |
| CRUD | Contacts and debts |
| 3–4 or more tables | Eight tables |
| Search or filter | Debts and contacts lists |
| Pagination | Debts, contacts, alerts and admin users (10 per page) |
| Fetch action with a loading indicator | Delete, repayments, share link, assistant |
| Required pages | Home, Signup, Login, Profile (edit info and change password), 404 |
| 3 or more advanced features | Admin dashboard, Chart.js, CSV export, dark mode, CSRF and login limits, JSON API, alerts |
| AI log and one feature built without AI | [`docs/AI_LOG.md`](docs/AI_LOG.md) |

## Tech stack

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript, Bootstrap 5.3, Bootstrap Icons, Figtree font |
| Client-side scripting | Vanilla JavaScript with the Fetch API |
| Backend | PHP 8 (object-oriented), PDO |
| Database | MySQL (via phpMyAdmin) |
| Charts | Chart.js 4 |
| Auth | PHP sessions, Google OAuth 2.0 |
| AI | An OpenAI-compatible chat API with tool calling (Google Gemini free tier by default) |
| Environment | XAMPP |

## Quick start

### Requirements
- [XAMPP](https://www.apachefriends.org/) with **PHP 8 or newer** (Apache and MySQL)
- An internet connection for Bootstrap, fonts and Chart.js (loaded from CDNs)

### Steps
1. **Start XAMPP** and run **Apache** and **MySQL**.
2. **Put the project in `htdocs`.**
   ```bash
   cd /Applications/XAMPP/xamppfiles/htdocs        # macOS
   # Windows: C:\xampp\htdocs
   git clone https://github.com/iffath-chy/CredManager.git
   ```
3. **Create the database.** Open `http://localhost/phpmyadmin`, click **Import**, choose `sql/schema.sql` and click **Import**. This creates `credmanager_db` with all tables.
4. **Check the database login** in `config/database.php`. The XAMPP default is already set:
   ```php
   'host' => 'localhost', 'name' => 'credmanager_db', 'user' => 'root', 'pass' => '',
   ```
5. **Open the app:** `http://localhost/CredManager/`
6. **Sign up** with an email and a password of at least 8 characters.
7. **Make yourself an admin (optional).** In phpMyAdmin, open the `users` table, set `role` to `admin` for your row, then log out and in again.

> If you use a different folder name, change `BASE_URL` in `includes/helpers.php` and the path in `.htaccess`.

The app works fully without step "Optional" below. The Google button and the Assistant page simply show that they are not set up.

## Optional: Google sign-in and AI assistant

Secrets live in `config/secrets.php`, which is **git-ignored** and never committed.

```bash
cp config/secrets.example.php config/secrets.php
```

Then fill in the values:

```php
<?php
return [
    'google' => [
        'client_id'     => 'YOUR_CLIENT_ID',
        'client_secret' => 'YOUR_CLIENT_SECRET',
        'redirect_uri'  => 'http://localhost/CredManager/google-callback.php',
    ],
    'ai' => [
        'api_key'  => 'YOUR_AI_STUDIO_KEY',
        'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
        'model'    => 'gemini-3.5-flash-lite',
    ],
];
```

**Google sign-in**
1. In [Google Cloud Console](https://console.cloud.google.com), create a project and configure the OAuth consent screen (External, and add yourself as a test user).
2. Create an **OAuth client ID** of type *Web application*. Leave the AI-agent option unticked.
3. Add the redirect URI `http://localhost/CredManager/google-callback.php` exactly.
4. Copy the Client ID and secret into `secrets.php`.

**AI assistant**
1. Get a free key at [Google AI Studio](https://aistudio.google.com/apikey). No card is needed.
2. Paste it into `secrets.php`. Any OpenAI-compatible provider also works: change `base_url`, `model` and `api_key`.
3. If you get a "model not found" error, pick a current model name from AI Studio and change only the `model` line.

> **Privacy:** on a free tier the provider may use prompts to improve its products. Use demo data, not real people's records, with the assistant.

## Pages and routes

| Access | Page | Purpose |
|---|---|---|
| Public | `/` | Landing page |
| Public | `signup.php`, `login.php` | Create an account or log in |
| Public | `google-login.php` → `google-callback.php` | Sign in with Google |
| Public | `statement.php?t=TOKEN` | Read-only debt statement from a share link |
| Public | `404.php` | Not-found page |
| Logged in | `dashboard.php` | Totals, aging report, chart |
| Logged in | `debts.php` | Search, filter, paginate and delete debts |
| Logged in | `debt-form.php` | Add or edit a debt |
| Logged in | `debt-view.php?id=` | One debt: repayments, history, reversal, share link, WhatsApp reminder |
| Logged in | `contacts.php`, `contact-form.php` | Manage contacts with net balances |
| Logged in | `notifications.php` | Alerts for overdue and upcoming payments |
| Logged in | `assistant.php` | AI assistant chat |
| Logged in | `profile.php` | Edit info, change password, add businesses |
| Logged in | `export.php` | Download debts as CSV |
| Admin only | `admin.php` | Statistics and user management |

**JSON endpoints** (`POST` only, require a login and a CSRF header): `api/debts.php`, `api/contacts.php`, `api/repayments.php`, `api/assistant.php`, `api/theme.php`.

## Database design

```mermaid
erDiagram
    USERS ||--o{ BUSINESSES : owns
    USERS ||--o{ CONTACTS : has
    USERS ||--o{ DEBTS : records
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ AI_REQUESTS : makes
    BUSINESSES ||--o{ CONTACTS : scopes
    BUSINESSES ||--o{ DEBTS : scopes
    CONTACTS ||--o{ DEBTS : "is party to"
    DEBTS ||--o{ REPAYMENTS : "paid by"
    DEBTS ||--o{ NOTIFICATIONS : triggers
```

| Table | Key columns |
|---|---|
| `users` | `user_id`, `full_name`, `email` (unique), `google_id` (unique, nullable), `password` (hashed, nullable for Google accounts), `account_type`, `role` (`user`/`admin`), `theme` (`light`/`dark`) |
| `businesses` | `business_id`, `user_id`, `business_name`, `business_email`, `phone`, `address` |
| `contacts` | `contact_id`, `user_id`, `business_id` (null = personal), `name`, `contact_type`, `phone`, `email`, `address`, `notes` |
| `debts` | `debt_id`, `user_id`, `business_id`, `contact_id`, `debt_type` (`lent`/`borrowed`), `amount`, `description`, `reference_no`, `loan_date`, `due_date`, `status` (`active`/`completed`), `share_token` (unique, nullable) |
| `repayments` | `repayment_id`, `debt_id`, `amount`, `repayment_date`, `payment_method`, `notes`, `status` (`valid`/`reversed`), `reversed_at` |
| `notifications` | `notification_id`, `user_id`, `debt_id`, `title`, `message`, `notification_type`, `is_read` |
| `login_attempts` | `id`, `email`, `ip_address`, `attempted_at` (used for the lockout) |
| `ai_requests` | `id`, `user_id`, `created_at` (used for the assistant's hourly limit) |

The full definition is in [`sql/schema.sql`](sql/schema.sql).

## Business rules

- **Outstanding balance = original amount − sum of valid repayments.** It is calculated in SQL and never stored, so it cannot get out of sync.
- A debt becomes **completed** when its outstanding balance reaches zero, and returns to **active** if a repayment is reversed.
- A debt is **overdue** when it is active and its due date has passed.
- **lent** means someone owes you. **borrowed** means you owe someone.
- A repayment **cannot exceed** the outstanding balance, and cannot be dated in the future.
- Recording a repayment runs inside a **database transaction** with a **row lock** (`SELECT ... FOR UPDATE`), so two quick clicks cannot overpay a debt.
- Repayments are **never edited or deleted**. They are reversed, and reversed ones stay in the history.
- A contact that still has debts **cannot be deleted**.
- Personal records have `business_id = NULL`. Business records are linked to their business, and every query filters by the active workspace.

## Security

| Protection | How |
|---|---|
| Password storage | `password_hash()` (bcrypt) and `password_verify()`. Plain-text passwords are never stored. |
| SQL injection | PDO prepared statements everywhere, with emulated prepares turned off |
| Cross-site scripting | All output goes through `htmlspecialchars()` (`e()`). The chat is built with `textContent`. |
| CSRF | A token in every form, and an `X-CSRF-Token` header on every Fetch request |
| Access control | Every query includes `user_id`. Other users' records return a 404. |
| Admin area | `require_admin()` sends non-admins to the 404 page |
| Brute force | Five failed logins in 15 minutes lock the email for 15 minutes |
| Session safety | `session_regenerate_id()` on login, `HttpOnly` and `SameSite` cookies |
| Google OAuth | Random `state` check, server-side code exchange, **verified emails only** |
| Account linking | When Google links to an existing email account, the old password is cleared, so nobody can pre-register someone else's email |
| Share links | 128-bit random tokens that can be revoked at any time |
| CSV export | Cells starting with `=`, `+`, `-` or `@` are neutralised |
| Secrets | API keys live in `config/secrets.php`, which is git-ignored |

## The AI assistant

The assistant is **agentic**: it is given tools, decides which to call, reads the results, and then answers.

| Tool | Action | Writes data? |
|---|---|---|
| `get_summary` | Totals, overdue amount, aging buckets | No |
| `list_debts` | Debts filtered by status, type or search | No |
| `get_debt` | One debt with its repayment history | No |
| `propose_repayment` | Suggests a repayment | **No.** It only creates a card. |

**Safety design**
- **Human in the loop:** the AI can only *propose* a repayment. Nothing is saved until you press **Confirm**, which calls the same validated `Repayment::record()` as the rest of the app.
- **Scoped by the server:** the user ID always comes from the session, never from the AI, so it can only see your own data.
- **Prompt-injection aware:** text typed into debts and contacts is treated as data, not as instructions, and a confirm click is still required for any change.
- **Cost and abuse control:** 30 questions per user per hour, and a loop limit of six tool rounds per question.

## Project structure

```
CredManager/
├── index.php  signup.php  login.php  logout.php  profile.php
├── google-login.php  google-callback.php
├── dashboard.php  debts.php  debt-form.php  debt-view.php
├── contacts.php  contact-form.php  notifications.php
├── assistant.php  admin.php  export.php  statement.php
├── switch-scope.php  404.php  .htaccess
├── api/
│   ├── debts.php  contacts.php  repayments.php
│   └── assistant.php  theme.php
├── classes/
│   ├── Database.php  User.php  Business.php  Contact.php
│   ├── Debt.php  Repayment.php  Notification.php
│   └── Google.php  Assistant.php
├── includes/
│   ├── bootstrap.php  helpers.php  header.php  footer.php
├── config/
│   ├── database.php
│   └── secrets.example.php        (copy to secrets.php, which is git-ignored)
├── assets/
│   ├── css/style.css
│   └── js/script.js  assistant.js
├── sql/schema.sql
└── docs/AI_LOG.md
```

**Design decisions**
1. **Calculate the balance, never store it.** It costs a little more per query, but the number can never drift from the repayment records.
2. **Reverse, never edit.** Money records need an audit trail, so a mistake becomes a reversal and the history stays complete.
3. **The AI proposes, a human confirms.** The assistant has no write access, so a wrong answer or a manipulated message cannot change data on its own.
4. **One `scope()` helper.** A single function keeps personal and business data apart in every query.

## AI usage statement

AI tools (Claude) were used while building this project, in line with the course rules. Every feature, with its prompt, what the AI produced and what I changed or tested, is recorded in [`docs/AI_LOG.md`](docs/AI_LOG.md).

**Built without AI:** _(write the name of your hand-built feature here before submitting)_

## Limitations and future work

- Runs locally on XAMPP. It has not been deployed to a public server.
- Alerts are generated when the dashboard or Alerts page is opened, because XAMPP has no scheduler. A real server would use a cron job.
- No password reset by email and no file uploads yet.
- Only two roles (user and admin).
- The assistant depends on a third-party free tier with low rate limits.
- Ideas: SMS or email reminders, PDF statements, bKash payment links, a Bangla interface, interest calculation.

## Credits

- [Bootstrap](https://getbootstrap.com/) and [Bootstrap Icons](https://icons.getbootstrap.com/)
- [Chart.js](https://www.chartjs.org/)
- [Figtree](https://fonts.google.com/specimen/Figtree) typeface
- Google OAuth 2.0 and the Gemini API
- The interface is **inspired by** Spotify's dark style. CredManager is not affiliated with Spotify and uses none of its logos or branding.

## Live Link
- https://iffath-chy.infinityfreeapp.com/CredManager/
