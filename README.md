# Link in Bio 🔗

A self-hosted, lightweight landing page system to centralize your social links into one custom-branded URL. Free, open-source alternative to Linktree.

![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

## ✨ Features

- **Dynamic Profile Rendering** - Public page via URL slug (`?u=username`)
- **Secure Admin Dashboard** - Password-protected management area
- **Profile Customization** - Update name, bio, and profile picture
- **Links CRUD** - Add, edit, delete, and reorder social links
- **Secure File Uploads** - Validated image uploads with MIME checking
- **Modern UI** - Glassmorphism design with Tailwind CSS & Lucide icons

## 🚀 Quick Start

### Prerequisites

- PHP 8.4+
- MySQL 8.0+
- XAMPP, Laragon, or similar local server

### Installation

1. **Clone to your web root**

   ```bash
   # XAMPP
   cd C:/xampp/htdocs
   git clone <repo-url> link-in-bio

   # Laragon
   cd C:/laragon/www
   git clone <repo-url> link-in-bio
   ```

2. **Create database**

   ```sql
   CREATE DATABASE link_in_bio;
   ```

3. **Import schema**

   ```bash
   mysql -u root -p link_in_bio < database/schema.sql
   ```

4. **Configure database** (if needed)
   Edit `src/config/database.php`:

   ```php
   private const HOST = 'localhost';
   private const DB = 'link_in_bio';
   private const USER = 'root';
   private const PASS = '';  // Your password
   ```

5. **Run the app**

   ```bash
   cd public
   php -S localhost:8000
   ```

6. **Access the app**
   - Admin: `http://localhost:8000/admin/`
   - Public: `http://localhost:8000/?u=admin`

### Default Login

- **Username**: `admin`
- **Password**: `password123`

> ⚠️ **Change the default password immediately in production!**

## 📁 Project Structure

```
link-in-bio/
├── public/                  # Web root
│   ├── index.php            # Public profile view
│   ├── admin/               # Admin dashboard
│   └── assets/              # CSS & uploads
├── src/
│   ├── config/              # Database config
│   ├── controllers/         # Auth, Profile, Link
│   ├── models/              # User, Profile, Link
│   └── helpers/             # Session, Validator, FileUpload
├── templates/               # Layout templates
└── database/                # SQL schema
```

## 🔒 Security Features

- PDO Prepared Statements (SQL injection protection)
- XSS prevention with `htmlspecialchars()`
- Secure file upload validation
- Session regeneration on login
- HTTP-only session cookies

## License

MIT License - Free to use and modify.

---

Built by **Julius Pelegrino** • Practice Project 2026
