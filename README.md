# 🔐 LifeLocker — Structured Personal Data Vault

Web Technologies (23CSE404) Capstone Project

---

## Quick Setup (XAMPP)

1. Clone / copy the `lifelocker/` folder into your XAMPP `htdocs/` directory.
2. Open XAMPP Control Panel → start **Apache** and **MySQL**.
3. Open **phpMyAdmin** → create a database named `lifelocker`.
4. Import `lifelocker.sql` into the `lifelocker` database.
5. Open your browser and visit: `http://localhost/lifelocker`
6. Log in with: `demo@life.com` / `demo123`

---

## File Structure

```
lifelocker/
├── index.php           Landing page
├── login.php           Login + Register (tabbed)
├── register.php        Redirect to login#register
├── dashboard.php       Main dashboard (auth required)
├── add_entry.php       Add entry + view all entries (auth required)
├── about.php           About / project info page
├── contact.php         Contact form
├── lifelocker.sql      Database schema + sample data
│
├── css/
│   └── styles.css      Full stylesheet
│
├── js/
│   └── script.js       All frontend JavaScript (form handling, fetch, filters)
│
├── php/
│   ├── db_connect.php          Database connection
│   ├── login_process.php       Login handler (returns JSON)
│   ├── register_process.php    Register handler (returns JSON)
│   ├── add_entry_process.php   Save entry + file upload handler (returns JSON)
│   ├── get_entries.php         Fetch entries with category/search filters (returns JSON)
│   └── logout.php              Destroys session, redirects to index
│
└── uploads/            User-uploaded files stored here
```

---

## Database Tables

### `users`
| Field | Type |
|-------|------|
| id | INT PK AUTO_INCREMENT |
| name | VARCHAR(100) |
| email | VARCHAR(150) UNIQUE |
| password | VARCHAR(255) — bcrypt hashed |
| created_at | TIMESTAMP |

### `entries`
| Field | Type |
|-------|------|
| id | INT PK AUTO_INCREMENT |
| user_id | INT FK → users.id |
| title | VARCHAR(200) |
| description | TEXT |
| category | ENUM(Documents, Finance, Notes, Contacts) |
| tags | VARCHAR(300) — comma-separated |
| file_path | VARCHAR(300) — relative path in uploads/ |
| created_at | TIMESTAMP |

---

## Deployment (InfinityFree / 000webhost)

1. Push all files to GitHub.
2. Upload project files to your host's `public_html/` via FTP or file manager.
3. Create a MySQL database on your hosting panel.
4. Import `lifelocker.sql`.
5. Update `php/db_connect.php` with your hosting DB credentials.
6. Visit your live URL.

---

## Demo Credentials

- Email: `demo@life.com`
- Password: `demo123`

---

## Notes

- All passwords are hashed using PHP `password_hash()` (bcrypt).
- File uploads are validated by MIME type and size (max 5 MB).
- Session-based authentication protects dashboard and entry pages.
- All DB inputs are sanitized with `mysqli_real_escape_string()`.
