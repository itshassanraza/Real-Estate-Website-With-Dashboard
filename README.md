# 🏡 Homelixt - Real Estate Website

A modern and fully-featured real estate website built with PHP and MySQL. This platform allows users to browse properties, view detailed listings, and contact agents. It includes a comprehensive admin panel for managing properties, agents, testimonials, and more.

## ✨ Features

### User Features
- 🏠 **Property Listings** - Browse available properties with advanced search and filtering
- 🔍 **Property Details** - View detailed information, images, and specifications
- 👤 **Agent Profiles** - Connect with real estate agents
- 💬 **Testimonials** - Read client reviews and experiences
- 📧 **Contact Form** - Get in touch with property owners or agents
- 📰 **Newsletter Subscription** - Stay updated with latest properties
- 🧮 **Mortgage Calculator** - Calculate monthly payments
- 📱 **Responsive Design** - Mobile-friendly interface using Tailwind CSS

### Admin Features
- 📊 **Dashboard** - Overview of properties, inquiries, and statistics
- 🏢 **Property Management** - Add, edit, and delete properties
- 👥 **Agent Management** - Manage real estate agents
- ⭐ **Testimonials Management** - Control customer reviews
- 📬 **Inquiry Management** - View and respond to user inquiries
- 👤 **User Management** - Manage registered users
- 📝 **Content Management** - Update homepage and about page content
- ⚙️ **Contact Settings** - Configure contact information
- 📧 **Newsletter Management** - View subscribers

## 🛠️ Technology Stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Styling:** Tailwind CSS
- **Server:** Apache/Nginx (XAMPP, WAMP, or LAMP)

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (for local development)

## 🚀 Installation

### 1. Clone or Download the Project

```bash
git clone <repository-url>
cd Real-Estate-Website
```

### 2. Database Setup

1. Start your MySQL server (via XAMPP/WAMP/LAMP)
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `garmnbhv_realestatenext`
4. Import the SQL file:
   - Click on the database
   - Go to "Import" tab
   - Select the SQL file from the `Database/` folder
   - Click "Go"

### 3. Configure Database Connection

Edit the `config.php` file and update the database credentials:

```php
$con = mysqli_connect("localhost", "root", "", "garmnbhv_realestatenext");
```

Update the parameters if needed:
- **Host:** localhost (usually)
- **Username:** root (default for XAMPP)
- **Password:** "" (empty for XAMPP, set if you have a password)
- **Database:** garmnbhv_realestatenext

### 4. Start the Application

1. Move the project folder to your web server directory:
   - XAMPP: `C:\xampp\htdocs\`
   - WAMP: `C:\wamp64\www\`
   - LAMP: `/var/www/html/`

2. Start Apache and MySQL services

3. Access the website:
   - **Frontend:** http://localhost/Real-Estate-Website/
   - **Admin Panel:** http://localhost/Real-Estate-Website/admin/

## 👤 Default Admin Credentials

After importing the database, use these credentials to log in:

```
Username: admin
Password: admin123
```

⚠️ **Important:** Change the default password after first login for security!

## 📁 Project Structure

```
Real-Estate-Website/
├── admin/              # Admin panel files
│   ├── dashboard.php   # Admin dashboard
│   ├── propertyview.php # Manage properties
│   ├── useragent.php   # Manage agents
│   └── ...
├── css/                # Stylesheets
├── js/                 # JavaScript files
├── images/             # Static images
├── property_images/    # Property photos
├── uploads/            # User uploaded files
├── Database/           # SQL dump files
├── include/            # Reusable components (header, footer, etc.)
├── index.php           # Homepage
├── property.php        # Property listings page
├── propertydetail.php  # Property details page
├── about.php           # About page
├── contact.php         # Contact page
├── config.php          # Database configuration
└── README.md           # This file
```

## 🔧 Configuration

### Email Configuration

To enable contact form and newsletter functionality, configure the email settings in:
- `admin/contactsettings.php` - Set SMTP details
- `admin/send_mail.php` - Configure PHP Mailer

### Upload Settings

Adjust upload limits in `php.ini` if needed:
```ini
upload_max_filesize = 10M
post_max_size = 10M
```

## 📱 Pages Overview

| Page | Description |
|------|-------------|
| `index.php` | Homepage with featured properties and testimonials |
| `about.php` | About the company/service |
| `property.php` | All property listings with search/filter |
| `propertydetail.php` | Detailed view of a specific property |
| `contact.php` | Contact form and information |
| `calc.php` | Mortgage calculator |
| `subscribe.php` | Newsletter subscription handler |

## 🔐 Security Recommendations

1. **Change default admin credentials** immediately
2. **Update database credentials** and use strong passwords
3. **Enable HTTPS** in production
4. **Validate and sanitize** all user inputs
5. **Keep PHP and MySQL** updated
6. **Restrict admin folder** access using `.htaccess`
7. **Remove or secure** `config.php` from public access

## 🐛 Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `config.php`
- Ensure database exists and is properly imported

### Images Not Displaying
- Check folder permissions (755 for directories, 644 for files)
- Verify image paths in the database
- Ensure `property_images/` and `uploads/` folders are writable

### Admin Login Issues
- Clear browser cache and cookies
- Check session configuration in `php.ini`
- Verify admin credentials in the database

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-source and available under the MIT License.

## 📧 Contact

For questions or support, please use the contact form on the website or reach out to the development team.

---

**Built with ❤️ for the Real Estate Industry**
