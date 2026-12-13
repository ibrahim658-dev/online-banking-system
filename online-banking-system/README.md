# Online Banking System (PHP + MySQL)

A web-based banking application with separate **customer** and **admin** portals. It's built with PHP, MySQL (PDO) and plain HTML/CSS, and runs locally on XAMPP.

Customers can manage their accounts, transfer funds, pay bills and apply for cards or cheque books. Admins manage users, review transactions and approve requests.

> Educational project. "Raj Online Bank" is a fictional bank, and no real money or banking services are involved.

## Features

### 👤 Customer Portal
- Sign up and log in with hashed passwords (`password_hash` / `password_verify`)
- Dashboard with account number, balance and status
- Quick balance check and a hide/show balance toggle
- Fund transfers and beneficiary management
- Bill payments (electricity, water, internet, phone)
- Withdrawal requests (ATM, branch or online)
- Debit/credit card and cheque book applications
- Daily, monthly and ATM account limits
- Transaction history, profile management and a support page

### 🔑 Admin Portal
- Secure admin login
- Admin dashboard
- Manage (view and delete) customer accounts
- Transaction management and monitoring
- Cheque book approval
- Reports, logs and user login history
- Admin profile management

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8 (sessions, PDO prepared statements) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, JavaScript |
| Local server | XAMPP (Apache + MySQL) |

## Database Design

The schema has 12 tables, linked to `users` through foreign keys:

`users` · `accounts` · `admins` · `beneficiaries` · `card_applications` · `cheque_book_applications` · `bill_payments` · `fund_transfers` · `withdrawals` · `transactions` · `login_history` · `account_limits`

- `database/banking_tables.sql` creates the database and all the tables
- `database/banking_sample_queries.sql` has example INSERT, SELECT and UPDATE queries for each table

## Getting Started

1. **Install [XAMPP](https://www.apachefriends.org/)** and start **Apache** and **MySQL**.
2. **Copy the project** into `C:\xampp\htdocs\online-banking-system`.
3. **Create the database:** open `http://localhost/phpmyadmin`, go to **SQL**, paste the contents of `database/banking_tables.sql` and click **Go**.
4. **Create the default admin:** visit `http://localhost/online-banking-system/createAdmin.php` once.
5. **Open the app** at `http://localhost/online-banking-system/`.

### Default admin login

| Username | Password |
| --- | --- |
| `admin` | `admin123` |

Change this password after your first login. Customers create their own accounts from the sign-up page.

Database settings are in `config.php`. The defaults are XAMPP's: `root` with no password, on `localhost`.

## Project Structure

```text
online-banking-system/
├── index.php                 # redirects to the portal selection page
├── adminOrUser.php           # choose the admin or customer portal
├── config.php                # PDO database connection
├── createAdmin.php           # one-time admin setup script
├── UserLogin.php, signUp.php, userDashboard.php, ...   # customer pages
├── adminLogin.php, adminDashboard.php, manageUser.php, ... # admin pages
├── *.css                     # one stylesheet per page
└── database/
    ├── banking_tables.sql
    └── banking_sample_queries.sql
```

## Security Notes

- All queries use **PDO prepared statements**, which protects against SQL injection
- Passwords are stored as **bcrypt hashes**, never as plain text
- Session-based authentication protects the customer and admin pages

## Limitations and Next Steps

- Fund transfers and withdrawals are recorded as requests, but they don't update account balances yet. The next step is atomic balance updates using database transactions.
- There's no CSRF protection or email/OTP verification yet
- There's no "edit user" page in the admin panel yet
- Possible additions: a REST API, a responsive redesign, and PDF account statements
