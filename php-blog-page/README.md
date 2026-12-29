<div align="center">

# 📰 simpleBLOG

### A Full-Stack Multi-User Blog Management System

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![Docker](https://img.shields.io/badge/Docker-2CA5E0?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

> **A professional-grade PHP blog platform with separate public-facing and secure admin interfaces. Full CRUD operations, user authentication, image uploads, and containerized deployment.**

[🎥 Demo Video](#-demo) •
[✨ Features](#-features) •
[🗂️ Structure](#️-project-structure) •
[🚀 Installation](#️-installation) •
[⚙️ Configuration](#-configuration) •
[👤 Admin Guide](#-admin-guide) •
[🐳 Docker Deployment](#-docker-deployment)

</div>

---

## 🎥 Demo

🎬 **[Watch Video Demo on YouTube](https://www.youtube.com/watch?v=YKbuZ7UPjUs&t=14s)**

---

## ✨ Features

### 👥 Public Frontend
- 🏠 Dynamic homepage with article previews
- 📖 Full article reading with images
- 📅 Calendar widget in sidebar
- 🔗 Social media links
- 📧 Contact form with email notifications
- 📱 Fully responsive design (mobile-friendly)
- 🎨 Clean, modern Bootstrap UI

### 🔧 Admin Backend
- ✍️ **Create Articles** — Write and publish new blog posts
- ✏️ **Edit Articles** — Modify existing content anytime
- 🗑️ **Delete Articles** — Remove articles with confirmation
- 🖼️ **Image Upload** — Attach images to articles
- 🔐 **Secure Authentication** — Username/password protected admin panel
- 📊 **Article Management** — View all articles with quick actions
- 🏠 **Admin Dashboard** — Overview of all system operations

### 🛡️ Security Features
- 🔑 Session-based authentication
- 🔒 Password hashing & encryption
- 📧 Protected email configuration
- ✔️ Input validation & sanitization
- 🚫 SQL injection prevention (prepared statements)

---

## 🗂️ Project Structure

```
simpleBLOG/
│
├── index.php                        # 🏠 Public homepage (article listing)
├── article.php                      # 📖 Article detail view
│
├── admin/
│   ├── index.php                   # 🔐 Admin dashboard (requires login)
│   ├── add-article.php             # ➕ Add new article page
│   ├── edit-article.php            # ✏️ Edit article page
│   ├── delete-article.php          # 🗑️ Delete confirmation page
│   ├── login.php                   # 🔑 Admin login page
│   ├── logout.php                  # 🚪 Logout handler
│   │
│   └── includes/
│       ├── connection.php          # 🔌 Database connection
│       ├── phpemail.php            # 📧 Email configuration (PHPMailer)
│       └── header.php / footer.php # Template parts
│
├── src/
│   ├── includes/
│   │   ├── connection.php          # PostgreSQL connection
│   │   ├── helpers.php             # Utility functions
│   │   ├── article-model.php       # Article class (CRUD operations)
│   │   └── user-model.php          # User class (authentication)
│   │
│   └── [Other PHP classes and utilities]
│
├── api/
│   └── [RESTful API endpoints for articles & users]
│
├── style/
│   └── main_style.css              # Custom CSS styles
│
├── images/                         # 📸 Article images storage
├── storage/                        # 💾 Session & upload storage
├── logs/                           # 📝 Application logs
│
├── config/
│   └── [Configuration files]
│
├── docker/
│   ├── Dockerfile.web              # 🐳 PHP/Apache container
│   └── [Docker config files]
│
├── docker-compose.yml              # 🐳 Multi-container setup
├── blog_db.sql                     # 🗄️ Database schema (PostgreSQL)
├── .env                            # 🔑 Environment variables
└── README.md                       # 📖 This file
```

---

## 🚀 Installation

### Prerequisites

- **PHP** 7.4+ with extensions: `pdo`, `pdo_pgsql`, `fileinfo`
- **PostgreSQL** 12+
- **Apache** 2.4+ with mod_rewrite
- **Composer** (optional, for package management)
- **Docker & Docker Compose** (for containerized deployment)

### Manual Setup (Local Development)

#### 1️⃣ Clone & Navigate
```bash
git clone <repository-url>
cd php-blog-page
```

#### 2️⃣ Setup Database
```bash
# Import the database schema
psql -U postgres -d your_database_name < blog_db.sql
```

#### 3️⃣ Configure Environment
```bash
cp .env.example .env
# Edit .env with your credentials:
# DB_HOST=localhost
# DB_USER=postgres
# DB_PASSWORD=your_password
# DB_NAME=simple_blog
```

#### 4️⃣ Database Connection
Edit `src/includes/connection.php`:
```php
$hostname = 'localhost';
$username = 'postgres';
$password = 'your_password';
$database = 'simple_blog';
```

#### 5️⃣ Email Configuration
Edit `admin/includes/phpemail.php` (if using email features):
```php
$mail->Host = 'your-mail-server.com';
$mail->Username = 'your-email@example.com';
$mail->Password = 'your-password';
$mail->addAddress('recipient@example.com');
```

#### 6️⃣ Start Apache
```bash
# Ubuntu/Debian
sudo systemctl start apache2

# Or use built-in PHP server for development
php -S localhost:8000
```

Access the blog at: **[http://localhost](http://localhost)**

---

## ⚙️ Configuration

### Database Schema

**users table:**
```sql
CREATE TABLE users (
  user_id SERIAL PRIMARY KEY,
  user_name VARCHAR(255),
  user_password VARCHAR(255)  -- MD5 hashed or bcrypt
);
```

**articles table:**
```sql
CREATE TABLE articles (
  article_id SERIAL PRIMARY KEY,
  article_title VARCHAR(255),
  article_short_text TEXT,
  article_long_text TEXT,
  article_image VARCHAR(255),
  article_publishing_date TIMESTAMP
);
```

### Change Admin Credentials

To change login username/password:

1. Connect to PostgreSQL:
   ```bash
   psql -U postgres -d simple_blog
   ```

2. Update the users table:
   ```sql
   UPDATE users 
   SET user_name = 'newusername', 
       user_password = MD5('newpassword')
   WHERE user_id = 1;
   ```

---

## 👤 Admin Guide

### 🔑 Logging In
1. Click **Admin** link on the homepage
2. Enter credentials:
   - **Username:** `root` (default)
   - **Password:** `root` (default)
3. Click **Login**

### ✍️ Creating an Article
1. Click **Add Article** in admin menu
2. Fill in:
   - Article title
   - Short description (shown on homepage)
   - Full article content
   - Upload image (optional)
3. Click **Add Article** button

### ✏️ Editing an Article
1. Find the article in admin dashboard
2. Click **Edit** button
3. Modify title, content, or image
4. Click **Edit Article** button

### 🗑️ Deleting an Article
1. Click **Delete** button on article
2. Confirm deletion
3. Article is permanently removed

### 🚪 Logging Out
1. Click **Logout** link in admin menu
2. You will be logged out of the admin panel

---

## 🐳 Docker Deployment

### Quick Start with Docker Compose

```bash
# 1. Navigate to project directory
cd php-blog-page

# 2. Create .env file (copy from template if needed)
cp .env.example .env

# 3. Start all containers
docker-compose up -d

# 4. Access the blog
# Public site: http://localhost:8080
# Admin panel: http://localhost:8080/admin
```

### Docker Configuration

The `docker-compose.yml` includes:

- **PHP/Apache Web Server** (port 8080)
- **PostgreSQL Database** (port 5432)
- **Volume Mounts** for persistent data
- **Environment Variables** for configuration
- **Health Checks** for service monitoring

### Environment Variables

Create `.env` file in project root:

```env
# Database Configuration
DB_HOST=postgres
DB_PORT=5432
DB_NAME=simple_blog
DB_USER=postgres
DB_PASSWORD=your_secure_password

# PHP Configuration
PHP_UPLOAD_MAX_FILESIZE=50M
PHP_POST_MAX_SIZE=50M
PHP_MAX_EXECUTION_TIME=300

# Email (optional)
MAIL_HOST=your-mail-server.com
MAIL_USER=your-email@example.com
MAIL_PASSWORD=your-email-password
```

### Docker Compose Services

```yaml
web:
  - Apache 2.4 with PHP 8.1+
  - Mounted volumes for live development
  - Exposed on port 8080

postgres:
  - PostgreSQL 14
  - Persistent volume: postgres_data
  - Exposed on port 5432
```

### Stopping Containers

```bash
# Stop all running containers
docker-compose down

# Stop and remove all data
docker-compose down -v
```

---

## 🛠️ Tech Stack

| Layer | Technology | Details |
|-------|-----------|---------|
| **Frontend** | HTML5, CSS3, Bootstrap 4 | Responsive web design |
| **Templating** | PHP | Server-side rendering |
| **JavaScript** | jQuery, Vanilla JS | Form validation, interactivity |
| **Backend** | PHP 7.4+ | OOP with classes & models |
| **Database** | PostgreSQL | Relational database management |
| **Email** | PHPMailer | SMTP email integration |
| **Server** | Apache 2.4+ | Web server with mod_rewrite |
| **Containerization** | Docker, Docker Compose | Multi-container orchestration |

---

## 📋 Requirements

### Runtime
- PHP 7.4 or higher
- PostgreSQL 12 or higher
- Apache 2.4 (or any PHP-compatible server)

### PHP Extensions
```bash
# Required extensions (usually included in PHP packages)
php-pdo
php-pdo-pgsql
php-fileinfo
php-json
```

### Browser Support
- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## 🐛 Troubleshooting

### "Cannot connect to database"
- Verify PostgreSQL is running
- Check credentials in `.env` and connection files
- Ensure database exists: `CREATE DATABASE simple_blog;`

### "Permission denied on /images folder"
```bash
chmod -R 755 ./images
chmod -R 755 ./storage
```

### "Email not sending"
- Verify SMTP credentials in `phpemail.php`
- Check PHP has SSL extensions enabled
- Review mail server firewall/ports

### "File upload fails"
- Check folder permissions: `chmod 777 ./images`
- Verify `PHP_UPLOAD_MAX_FILESIZE` in `.env`
- Check available disk space

---

## 🚀 Performance Tips

1. **Enable Caching** — Add HTTP cache headers to static assets
2. **Optimize Images** — Compress before uploading
3. **Database Indexing** — Add indexes to frequently queried columns
4. **Use CDN** — Serve static files from a CDN for faster loading
5. **Enable Gzip** — Compress responses in Apache

---

## 📚 Learning Outcomes

This project demonstrates:

✅ **PHP OOP** — Classes, inheritance, encapsulation  
✅ **Database Design** — PostgreSQL schema, CRUD operations  
✅ **Web Security** — Authentication, password hashing, SQL injection prevention  
✅ **Responsive Design** — Bootstrap grid, mobile-first approach  
✅ **REST API Basics** — Endpoint design, HTTP methods  
✅ **Docker Containerization** — Multi-container deployments  
✅ **Full-Stack Integration** — Frontend ↔ Backend ↔ Database  

---

## 🔌 REST API Documentation

The blog includes a complete REST API for managing articles and authentication programmatically.

### Quick Start

**Interactive API Documentation:** Open `swagger-ui.html` in your browser for a visual, interactive API explorer.

**Base URL:**
```
http://localhost/api
```

### Authentication

Protected endpoints (POST, PUT, DELETE) require session-based authentication:
- User must be logged in with valid PHP session (`PHPSESSID` cookie)
- Returns `401 Unauthorized` if not authenticated

### API Endpoints

#### 🔐 Authentication

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| **POST** | `/auth/login` | ❌ | Login with username and password |
| **POST** | `/auth/logout` | ✅ | Logout current user |
| **GET** | `/auth/me` | ✅ | Get current user information |
| **POST** | `/auth/change-password` | ✅ | Change password |

#### 📖 Articles

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| **GET** | `/articles?page=1&limit=10` | ❌ | List all articles (paginated) |
| **GET** | `/articles/{id}` | ❌ | Get single article |
| **GET** | `/articles/search?search=term` | ❌ | Search articles (min 2 chars) |
| **POST** | `/articles` | ✅ | Create new article |
| **PUT** | `/articles/{id}` | ✅ | Update article |
| **DELETE** | `/articles/{id}` | ✅ | Delete article |

### Example Requests

**Login:**
```bash
curl -X POST "http://localhost/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "username": "admin",
    "password": "password123"
  }' \
  -c cookies.txt
```

**Get Current User:**
```bash
curl -X GET "http://localhost/api/auth/me" \
  -b cookies.txt
```

**Change Password:**
```bash
curl -X POST "http://localhost/api/auth/change-password" \
  -H "Content-Type: application/json" \
  -d '{
    "old_password": "oldpassword123",
    "new_password": "newpassword456"
  }' \
  -b cookies.txt
```

**List Articles:**
```bash
curl -X GET "http://localhost/api/articles?page=1&limit=10"
```

**Get Single Article:**
```bash
curl -X GET "http://localhost/api/articles/1"
```

**Search Articles:**
```bash
curl -X GET "http://localhost/api/articles/search?search=PHP"
```

**Create Article (Authenticated):**
```bash
curl -X POST "http://localhost/api/articles" \
  -H "Content-Type: application/json" \
  -d '{
    "article_title": "My Article",
    "article_content": "Article content here",
    "article_image": "image.jpg"
  }' \
  -b cookies.txt
```

**Update Article:**
```bash
curl -X PUT "http://localhost/api/articles/1" \
  -H "Content-Type: application/json" \
  -d '{
    "article_title": "Updated Title",
    "article_content": "Updated content"
  }' \
  -b cookies.txt
```

**Delete Article:**
```bash
curl -X DELETE "http://localhost/api/articles/1" \
  -b cookies.txt
```

**Logout:**
```bash
curl -X POST "http://localhost/api/auth/logout" \
  -b cookies.txt
```

### Request/Response Format

**Login Success Response:**
```json
{
  "success": true,
  "data": {
    "user_id": 1,
    "username": "admin",
    "message": "Login successful"
  },
  "message": "Login successful"
}
```

**Article Success Response:**
```json
{
  "success": true,
  "data": {
    "article_id": 1,
    "article_title": "Article Title",
    "article_content": "Content here...",
    "article_image": "image.jpg",
    "article_created_date": "2024-01-15 10:30:00"
  },
  "message": "Article found"
}
```

**Paginated Response:**
```json
{
  "success": true,
  "data": [...],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 25,
    "pages": 3
  }
}
```

**Error Response:**
```json
{
  "success": false,
  "error": "Error description"
}
```

### Validation Rules

- **Username:** Required for login
- **Password:** Required for login
- **Title:** Required, max 200 characters
- **Content:** Required, max 50,000 characters (line breaks auto-converted to `<br>`)
- **Search:** Minimum 2 characters
- **Article ID:** Positive integer

### Response Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK — Successful request |
| 201 | Created — Resource created successfully |
| 400 | Bad Request — Invalid parameters |
| 401 | Unauthorized — Authentication required |
| 404 | Not Found — Resource doesn't exist |
| 500 | Server Error |

### CORS Support

The API supports Cross-Origin requests:
- `Access-Control-Allow-Origin: *`
- `Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS`
- `Access-Control-Allow-Headers: Content-Type, Authorization`

### Documentation Files

| File | Purpose |
|------|---------|
| `swagger.json` | Complete OpenAPI 3.0 specification |
| `swagger-ui.html` | Interactive API documentation (open in browser) |

---

## 👨‍💻 Author

**Borislav Dostumski** — University of Information Technologies

