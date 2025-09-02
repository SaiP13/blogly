# Blogly - Modern Blogging Platform

![Blogly Logo](https://img.shields.io/badge/Blogly-Modern%20Blogging-blue?style=for-the-badge&logo=laravel)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)

## 📝 About the Project

**Blogly** is a modern, feature-rich blogging platform built with Laravel that allows users to write, share, and inspire others with their stories. It provides a clean, responsive interface for both writers and readers to connect and engage with content.

### 🖼️ Application Screenshots

<div align="center">
  <img src="public/sample/home.png" alt="Blogly Home Page" width="800" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>🏠 Home Page - Browse all active blog posts</em></p>
</div>

### ✨ Key Features

- 🚀 **Modern UI/UX**: Beautiful, responsive design with gradient themes
- 📝 **Rich Blog Creation**: Create and manage blog posts with featured images
- 🔐 **User Authentication**: Secure registration and login system
- 👤 **User Profiles**: Customizable user profiles with avatar uploads
- 💬 **Comments System**: Engage with readers through comments
- ❤️ **Like System**: Show appreciation for posts
- 🔍 **SEO-Friendly URLs**: Clean, readable URLs with post slugs
- 📱 **Mobile Responsive**: Works perfectly on all devices
- 🎨 **Fixed Navigation**: Always-accessible header navigation
- 📊 **Post Status Management**: Control post visibility (Active/Inactive)
- 🖼️ **Image Management**: Upload and manage blog images
- 🔒 **Privacy Controls**: Manage post visibility and access

### 🔐 User Authentication

<div align="center">
  <img src="public/sample/signup.png" alt="Blogly Sign Up Page" width="400" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <img src="public/sample/login.png" alt="Blogly Login Page" width="400" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>🔐 User Registration & Login - Secure authentication system</em></p>
</div>

## 👨‍💻 Author

**Sai Praveen**  
*Full Stack Developer & Laravel Enthusiast*

- 🌐 **GitHub**: [@SaiP13](https://github.com/SaiP13)
- 📧 **Email**: [Contact via GitHub](https://github.com/SaiP13)
- 💼 **Portfolio**: [View Projects](https://github.com/SaiP13)

### About the Developer

Sai Praveen is a passionate full-stack developer with expertise in Laravel, PHP, and modern web technologies. This project showcases his skills in building robust, scalable web applications with clean code architecture and user-focused design.

## 🛠️ Technology Stack

- **Backend**: Laravel 10.x
- **Frontend**: Blade Templates, Bootstrap 5, Font Awesome
- **Database**: MySQL 8.0+
- **Server**: Apache/Nginx with PHP 8.2+
- **Styling**: Custom CSS with gradient themes
- **Icons**: Font Awesome 6.0
- **Authentication**: Laravel Breeze

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **MySQL**: 8.0 or higher
- **Node.js**: 16.x or higher (for asset compilation)
- **Web Server**: Apache or Nginx
- **Git**: For version control

## 🚀 Installation Guide

### Step 1: Clone the Repository

```bash
git clone https://github.com/SaiP13/blogly.git
cd blogly
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

1. **Create Database**:
   ```sql
   CREATE DATABASE blogly;
   ```

2. **Configure Database** in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blogly
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

3. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

### Step 5: Storage Setup

```bash
# Create storage link for file uploads
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### Step 6: Asset Compilation

```bash
# Compile assets for development
npm run dev

# Or for production
npm run build
```

### Step 7: Start the Application

```bash
# Start Laravel development server
php artisan serve

# Or configure your web server to point to the public directory
```

## 🌐 Access the Application

- **Local Development**: http://127.0.0.1:8000
- **Production**: Configure your domain to point to the `public` directory

## 📖 How to Use Blogly

### For Readers

1. **Browse Posts**: Visit the home page to see all active blog posts
2. **Read Content**: Click on any post to read the full content
3. **Engage**: Like posts and leave comments (requires registration)
4. **Share**: Use social sharing buttons to share interesting posts

### For Writers

1. **Register/Login**: Create an account or log in to existing account
2. **Create Posts**: 
   - Click "Write Blog" or navigate to `/posts/create`
   - Add title, content, and optional featured image
   - Posts are automatically set to "Active" status
3. **Manage Profile**: 
   - Upload avatar image
   - Update personal information
   - Manage account settings
4. **Post Management**:
   - Edit existing posts
   - Toggle post status (Active/Inactive)
   - Delete posts if needed

### 📝 Blog Creation & Management

<div align="center">
  <img src="public/sample/add-blog.png" alt="Blogly Add Blog Page" width="800" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>✍️ Create New Blog Post - Rich text editor with image upload</em></p>
</div>

### 👤 User Profile Management

<div align="center">
  <img src="public/sample/myprofile.png" alt="Blogly Profile Page" width="400" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>👤 User Profile - Manage personal information and avatar</em></p>
</div>

### 💬 Comments & Engagement

<div align="center">
  <img src="public/sample/comments.png" alt="Blogly Comments System" width="800" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>💬 Comments System - Engage with readers and build community</em></p>
</div>

### 📄 Additional Pages

<div align="center">
  <img src="public/sample/contact-us.png" alt="Blogly Contact Page" width="400" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <img src="public/sample/privacy.png" alt="Blogly Privacy Policy" width="400" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 10px;">
  <p><em>📄 Contact Us & Privacy Policy - Professional pages for user trust</em></p>
</div>

### For Administrators

1. **User Management**: Monitor user registrations and activity
2. **Content Moderation**: Review and manage all posts
3. **System Maintenance**: Monitor logs and system health

## 🗂️ Project Structure

```
blogly/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── ...
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   ├── views/              # Blade templates
│   ├── css/               # Stylesheets
│   └── js/                # JavaScript files
├── routes/
│   └── web.php            # Web routes
├── storage/
│   └── app/public/        # File uploads
└── public/
    └── storage/           # Symlinked storage
```

## 🔧 Configuration

### File Upload Settings

- **Max File Size**: 2MB for images
- **Supported Formats**: JPG, PNG, GIF
- **Storage Location**: `storage/app/public/posts/` and `storage/app/public/avatars/`

### Post Status System

- **Active (1)**: Posts visible to public
- **Inactive (0)**: Posts hidden from public (return 404)

### URL Structure

- **Home**: `/`
- **Blog Posts**: `/blog/{slug}`
- **Create Post**: `/posts/create` (authenticated)
- **Edit Post**: `/posts/{id}/edit` (authenticated)
- **Profile**: `/profile/edit` (authenticated)

## 🚨 Troubleshooting

### Common Issues

1. **Storage Link Issues**:
   ```bash
   # Remove and recreate storage link
   rm -rf public/storage
   php artisan storage:link
   ```

2. **Permission Issues**:
   ```bash
   # Set proper permissions
   chmod -R 755 storage/
   chmod -R 755 bootstrap/cache/
   ```

3. **Database Connection**:
   - Verify database credentials in `.env`
   - Ensure MySQL service is running
   - Check database exists

4. **Image Upload Issues**:
   - Verify storage link is working
   - Check file permissions
   - Ensure upload directory exists

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- **Laravel Framework** for providing an excellent foundation
- **Bootstrap** for responsive UI components
- **Font Awesome** for beautiful icons
- **Open Source Community** for inspiration and support

## 📞 Support

If you encounter any issues or have questions:

1. Check the [Issues](https://github.com/SaiP13/blogly/issues) page
2. Create a new issue with detailed description
3. Contact the author via GitHub

---

**Made with ❤️ by Sai Praveen**

*Happy Blogging! 🚀*
