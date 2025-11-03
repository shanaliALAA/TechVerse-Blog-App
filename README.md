# Blog Application - Setup Instructions

## Prerequisites

- XAMPP/WAMP/MAMP (PHP 7.4+ and MySQL)
- Web browser
- Text editor (VS Code recommended)
- Composer (for dependency management)

## Local Setup

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install and start Apache and MySQL services

### Step 2: Install Composer
1. Download Composer from [https://getcomposer.org](https://getcomposer.org)
2. Install Composer globally
3. Verify installation: `composer --version`

### Step 3: Create Project
1. Navigate to `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
2. Create a folder named `Blog-App`
3. Create all project files in the folder

### Step 4: Install Dependencies
1. Open terminal/command prompt in your `Blog-App` folder
2. Run: `composer install`
3. This will install:
   - `vlucas/phpdotenv` - For loading environment variables from .env file
   - Required dependencies automatically

## Project Structure

```
BLOG-APP
│   .env                      ← Environment variables (API keys, config)
│   .gitignore               ← Git ignore file
│   composer.json            ← Composer dependencies
│   composer.lock            ← Composer lock file
│   contact.php              ← Contact page with EmailJS
│   create-blog.php          ← Create new blog post
│   delete-blog.php          ← Delete blog post
│   edit-blog.php            ← Edit existing blog post
│   index.php                ← Homepage with Pexels images
│   login.php                ← User login
│   logout.php               ← User logout
│   README.md                ← This file
│   register.php             ← User registration
│   view-blog.php            ← View single blog post
│   add-comment.php
├── config
│   └── database.php         ← Database connection
│
├── css
│   └── styles.css           ← Stylesheet
│
├── includes
│   ├── footer.php           ← Footer template
│   └── header.php           ← Header template (includes EmailJS CDN)
│
├── js
│   └── script.js            ← JavaScript (includes EmailJS handler)
│
├── sql
│   └── database.sql         ← Database schema
│
├── test
│   └── images.html          ← Test page for images
│
└── vendor/                  ← Composer dependencies (auto-generated)
    ├── autoload.php         ← Main autoloader
    ├── composer/            ← Composer's internal system
    ├── graham-campbell/     ← Helper library
    ├── phpoption/          ← PHP options handler
    ├── symfony/            ← Reusable PHP components
    └── vlucas/             ← phpdotenv library
```

### Step 5: Setup Environment Variables
1. Create a `.env` file in the root directory (`Blog-App/.env`)
2. Copy this template:

```env
# Database Configuration
DB_HOST=localhost
DB_NAME=blog_db
DB_USER=root
DB_PASS=

# Pexels API Configuration
PEXELS_API_KEY=your_pexels_api_key_here

# EmailJS Configuration
EMAILJS_PUBLIC_KEY=your_emailjs_public_key_here
EMAILJS_SERVICE_ID=your_emailjs_service_id_here
EMAILJS_TEMPLATE_ID=your_emailjs_template_id_here
```

3. **Configure Database:**
   - For XAMPP default setup, leave as is
   - For custom MySQL setup, update DB_HOST, DB_USER, and DB_PASS
   - DB_PASS is empty by default for XAMPP

4. **Get Pexels API Key:**
   - Sign up at [https://www.pexels.com/api/](https://www.pexels.com/api/)
   - Generate a free API key
   - Replace `your_pexels_api_key_here` with your key

5. **Get EmailJS Credentials:**
   - Sign up at [https://www.emailjs.com/](https://www.emailjs.com/)
   - **Add Email Service** → Copy the Service ID
   - **Create Email Template** → Copy the Template ID
   - **Account → General** → Copy the Public Key
   - Replace the three placeholders in `.env`

### Step 6: Setup Database
1. Open phpMyAdmin: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click "Import" tab
3. Choose `sql/database.sql` file
4. Click "Go" to import

**OR manually:**
1. Create database named `blog_db`
2. Copy SQL from `sql/database.sql`
3. Run in SQL tab

### Step 7: Database is Already Configured! 
 database connection is now automatically configured through `.env` file. The `config/database.php` file will read the credentials from the `.env` file.

**No manual configuration needed!** Just ensure your `.env` file has the correct database details.

### Step 8: Setup .gitignore
Create a `.gitignore` file in root directory:
```
.env
vendor/

```

### Step 9: Test Application
1. Open browser and go to: [http://localhost/blog-app](http://localhost/blog-app)
2. Default test account:
   - Username: `admin`
   - Password: `password123`

## Online Hosting

### Option 1: InfinityFree
1. Sign up at [https://infinityfree.net](https://infinityfree.net)
2. Create account and hosting
3. Upload files via FTP or File Manager (exclude `vendor/` folder initially)
4. Run `composer install --no-dev` on the server OR upload `vendor/` folder
5. Create `.env` file on server with your API keys
6. Create MySQL database in Control Panel
7. Import `database.sql`
8. Update `config/database.php` with hosting credentials

### Option 2: 000WebHost
1. Sign up at [https://www.000webhost.com](https://www.000webhost.com)
2. Create website
3. Use File Manager to upload files (exclude `vendor/` initially)
4. Upload `.env` file with your credentials
5. Create database in MySQL section
6. Import database
7. Update configuration

**Note:** Some free hosting providers don't support Composer. You may need to:
- Upload the entire `vendor/` folder from your local setup
- OR use hosting that supports SSH and run `composer install`

## Features

- User Registration & Login
- Create, Read, Update, Delete (CRUD) blogs
- User Authorization (only edit/delete own blogs)
- Rich text content
- Responsive design
- Form validation
- Secure password hashing
- SQL injection prevention
- **Dynamic tech images from Pexels API**
- **Contact form with EmailJS integration**
- **Environment variable support (.env)**

## New Features Explained

### 1. Pexels Integration
- Automatically fetches relevant tech images for blog posts
- 13 tech categories: programming, AI, web dev, cybersecurity, etc.
- Fallback to Unsplash if Pexels fails
- Proper attribution for photographers

### 2. EmailJS Contact Form
- Serverless email sending
- No PHP mail() configuration needed
- 200 free emails/month
- Spam protection
- Success/error feedback

### 3. Environment Variables
- Secure API key storage
- Never commit sensitive data to Git
- Easy configuration across environments

## Security Features

- Password hashing using `password_hash()`
- SQL injection prevention using prepared statements
- XSS protection using `htmlspecialchars()`
- Session-based authentication
- Authorization checks on edit/delete
- **Environment variables for sensitive data**
- **API keys stored securely in .env**

## Troubleshooting

**Composer not found:**
- Install Composer from [getcomposer.org](https://getcomposer.org)
- Restart terminal/command prompt
- Run `composer --version` to verify

**Class 'Dotenv\Dotenv' not found:**
- Run `composer install` in project root
- Check that `vendor/` folder exists
- Verify `composer.json` is present

**Pexels images not loading:**
- Check `.env` file exists in root directory
- Verify `PEXELS_API_KEY` is set correctly
- Check browser console for API errors
- Ensure API key is active at pexels.com

**EmailJS not working:**
- Verify all three EmailJS credentials in `.env`
- Check browser console for errors
- Test email template in EmailJS dashboard
- Ensure EmailJS CDN is loaded in header.php

**Database connection error:**
- Check XAMPP services are running
- Verify database credentials in `.env` file
- Ensure database `blog_db` exists
- Check that `vendor/` folder exists (run `composer install` if missing)

**404 Not Found:**
- Check file names match exactly
- Ensure all files are in correct directories
- Verify `.htaccess` if using Apache

**Can't edit/delete blogs:**
- Verify you're logged in
- Check if you're the blog owner

**.env file not loading:**
- Ensure `vendor/autoload.php` is included in your PHP files
- Check file is named exactly `.env` (not `.env.txt`)
- Verify file permissions (should be readable)

## API Documentation

### Pexels API
- **Documentation:** [https://www.pexels.com/api/documentation/](https://www.pexels.com/api/documentation/)
- **Free tier:** 200 requests/hour
- **Usage:** Automatic image fetching for blog posts

### EmailJS
- **Documentation:** [https://www.emailjs.com/docs/](https://www.emailjs.com/docs/)
- **Free tier:** 200 emails/month
- **Usage:** Contact form submissions

## Dependencies

- **vlucas/phpdotenv** (^5.6) - Environment variable loader
- **PHP** (^7.4 or ^8.0) - Server-side scripting
- **MySQL** - Database management

## Version Control

When using Git, ensure your `.gitignore` includes:
```
.env
vendor/

```
##  Support

For issues or questions, refer to:
- PHP Manual: [https://www.php.net/manual](https://www.php.net/manual)
- MySQL Documentation: [https://dev.mysql.com/doc](https://dev.mysql.com/doc)
- Composer Documentation: [https://getcomposer.org/doc/](https://getcomposer.org/doc/)
- Pexels API: [https://www.pexels.com/api/](https://www.pexels.com/api/)
- EmailJS: [https://www.emailjs.com/docs/](https://www.emailjs.com/docs/)

##  Learning Resources

- **PHP & MySQL:** [https://www.w3schools.com/php/](https://www.w3schools.com/php/)
- **Composer:** [https://getcomposer.org/doc/00-intro.md](https://getcomposer.org/doc/00-intro.md)
- **Environment Variables:** [https://github.com/vlucas/phpdotenv](https://github.com/vlucas/phpdotenv)

---

# TechVerse-Blog-App
