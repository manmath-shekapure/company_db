# Company Admin Panel

A PHP + MySQL admin panel for managing companies, transactions, and users.

## Quick Setup

1. **Import the database:**
   ```
   mysql -u root -p < company_db.sql
   ```

2. **Place the project folder** in your web server root:
   - XAMPP: `C:/xampp/htdocs/company_project/`
   - WAMP:  `C:/wamp64/www/company_project/`
   - Linux: `/var/www/html/company_project/`

3. **Configure DB credentials** in `includes/db.php` if needed (default: root / no password).

4. **Open in browser:** `http://localhost/company_project/auth/login.php`

5. **Login:** `admin@company.com` / `admin123`

## File Structure

```
company_project/
├── auth/
│   ├── login.php       — Login page
│   └── logout.php      — Logout handler
├── assets/
│   ├── style.css       — All styles (dark theme)
│   └── assets.js       — JS helpers
├── includes/
│   ├── auth_check.php  — Session guard
│   ├── db.php          — DB connection
│   ├── header.php      — HTML head + layout open
│   ├── sidebar.php     — Sidebar navigation
│   └── footer.php      — Layout close + scripts
├── dashboard.php       — Stats overview
├── company.php         — Company list
├── add_company.php     — Add company form
├── transactions.php    — Transaction list
├── add_transaction.php — Add transaction form
├── users.php           — User list
└── company_db.sql           — Database schema + seed data
```

## Bugs Fixed

| File | Issue | Fix |
|------|-------|-----|
| `includes/db.php` | Had HTML layout code mixed in | Separated — DB only |
| `includes/header.php` | Missing Bootstrap Icons CDN | Added |
| `includes/sidebar.php` | Unclosed `<div>` tags | Fixed layout wrapping |
| `includes/footer.php` | Mismatched closing tags | Fixed |
| `includes/auth_check.php` | Used `$_SESSION['user']` (set login uses `user_id`) | Fixed to `user_id` |
| `auth/login.php` | No HTML output (just PHP logic) | Added beautiful login UI |
| `auth/logout.php` | Empty file | Fixed to destroy session + redirect |
| `auth_login.php` | Duplicate/broken root-level login | Removed |
| `add.transaction.php` | Empty + wrong filename | Replaced with `add_transaction.php` |
| `transactions.php` | Linked to non-existent `add_transaction.php` | Now correct |
| `users.php` | Wrong CSS path (`assets/css/style.css`) | Fixed via `includes/header.php` |
| CSS | Basic / incomplete styles | Full premium dark theme |
