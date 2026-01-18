# Cuzzi Poultry Farm - PHP E-commerce Website

A comprehensive poultry farm e-commerce website built with PHP, MySQL, HTML, CSS, and JavaScript. Features include product catalog, shopping cart, order management, and admin dashboard.

## 🚀 Features

### Customer Features
- **Product Catalog**: Browse chickens, eggs, feeds, and equipment
- **Shopping Cart**: Add/remove items, update quantities
- **Order Management**: Place orders, track order status
- **User Dashboard**: View order history and account details
- **Responsive Design**: Works on desktop and mobile devices
- **Secure Authentication**: Login/registration system

### Admin Features
- **Dashboard**: Overview of sales, orders, and customers
- **Product Management**: Add, edit, delete products
- **Order Management**: View and update order statuses
- **Customer Management**: View customer information
- **Low Stock Alerts**: Get notified when products run low
- **Sales Analytics**: Track revenue and popular products

## 🔐 Admin Access

### Default Admin Account
- **Email**: `admin@cuzzi.com`
- **Password**: `password`

### Admin Registration Codes
For security purposes, admin registration requires special codes:

```
ADMIN2024
CUZZIADMIN
POULTRY2024
```

**⚠️ Security Note**: These codes should be changed in production and kept secure.

### Creating New Admin Accounts
1. Visit `admin_register.php`
2. Fill in admin details
3. Enter one of the admin registration codes above
4. Submit form to create admin account

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+**
- **MySQL/MariaDB** - Database
- **Bootstrap 5** - CSS Framework
- **Font Awesome** - Icons

### Frontend
- **HTML5** - Markup
- **CSS3** - Styling
- **JavaScript (ES6+)** - Frontend logic
- **Bootstrap 5** - UI Components

## 📋 Requirements

- PHP 7.4 or higher
- MySQL/MariaDB
- Web server (Apache, Nginx, or XAMPP/WAMP)
- Modern web browser

## 🚀 Installation

### 1. Database Setup

1. **Create Database**:
   ```sql
   CREATE DATABASE cuzzi_poultry;
   ```

2. **Import Database Schema**:
   - Open `database.sql` in your MySQL client
   - Execute the SQL file to create tables and sample data

### 2. Configuration

1. **Update Database Credentials**:
   Edit `config.php` and update these values:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_username');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'cuzzi_poultry');
   ```

2. **Update Site URL** (if needed):
   ```php
   define('SITE_URL', 'http://localhost/cuzzi_poultry');
   ```

### 3. File Structure

Ensure your files are organized as follows:
```
cuzzi-poultry/
├── admin/
│   └── dashboard.php
├── api/
│   ├── cart.php
│   └── orders.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── customer/
│   └── dashboard.php
├── config.php
├── functions.php
├── database.sql
├── index.php
├── login.php
├── logout.php
├── products.php
├── register.php
└── README_PHP.md
```

### 4. Web Server Setup

#### For XAMPP/WAMP:
1. Place the `cuzzi-poultry` folder in `htdocs` (XAMPP) or `www` (WAMP)
2. Access via: `http://localhost/cuzzi-poultry`

#### For Apache/Nginx:
1. Place files in your web root directory
2. Configure virtual host if needed
3. Ensure `mod_rewrite` is enabled for Apache

## 🎯 Quick Start

### Demo Accounts

The system comes with pre-configured demo accounts:

**Customer Account:**
- Email: `customer@example.com`
- Password: `password`

**Admin Account:**
- Email: `admin@cuzzipoultry.co.ke`
- Password: `admin123`

### First Steps

1. **Visit the Website**: Open your browser and navigate to your installation URL
2. **Register/Login**: Use the demo accounts or create a new account
3. **Browse Products**: Explore the product catalog
4. **Add to Cart**: Select products and add them to your cart
5. **Checkout**: Complete your order with shipping information
6. **Admin Dashboard**: Login as admin to manage products and orders

## 📱 Usage Guide

### For Customers

1. **Registration**: Create an account with your details
2. **Shopping**: Browse products by category (Chicken, Eggs, Feeds, Equipment)
3. **Cart Management**: Add items, update quantities, remove items
4. **Checkout**: Enter shipping details and place order
5. **Order Tracking**: View order status in your dashboard

### For Admins

1. **Dashboard Overview**: Monitor sales, orders, and inventory
2. **Product Management**: Add new products, update prices, manage stock
3. **Order Processing**: Update order statuses, view order details
4. **Inventory Alerts**: Monitor low stock items and restock
5. **Customer Management**: View customer information and order history

## 🗄️ Database Schema

### Main Tables

- **users**: Customer and admin accounts
- **products**: Product catalog with categories
- **orders**: Customer orders with status tracking
- **order_items**: Individual items within orders
- **cart**: Shopping cart for each user
- **cart_items**: Items in shopping carts

### Categories

- **Chicken**: Live and dressed chickens
- **Eggs**: Various types of eggs (white, brown, kienyeji, quail)
- **Feeds**: Animal feed for different growth stages
- **Feeders**: Equipment and accessories

## 🔧 Customization

### Adding New Products

1. Login as admin
2. Go to Admin Dashboard → Manage Products
3. Click "Add New Product"
4. Fill in product details
5. Set price, stock, and category
6. Save product

### Modifying Categories

Edit the `category` ENUM in the `products` table:
```sql
ALTER TABLE products MODIFY COLUMN category ENUM('chicken', 'eggs', 'feeds', 'feeders', 'new_category');
```

### Customizing Design

- **CSS**: Edit `assets/css/style.css`
- **Layout**: Modify HTML templates
- **Colors**: Update CSS variables in `style.css`

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**:
   - Check database credentials in `config.php`
   - Ensure MySQL server is running
   - Verify database exists

2. **404 Errors**:
   - Check file permissions
   - Ensure `.htaccess` is present (if using Apache)
   - Verify URL configuration in `config.php`

3. **Session Issues**:
   - Ensure `session_start()` is called in `config.php`
   - Check PHP session settings
   - Verify cookie settings

4. **Cart Not Working**:
   - Check JavaScript console for errors
   - Verify API endpoints are accessible
   - Ensure user is logged in

### Debug Mode

To enable error reporting, check `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🔒 Security Considerations

- Change default admin password
- Use HTTPS in production
- Implement input validation
- Regular database backups
- Update PHP and dependencies
- Restrict file permissions

## 📈 Performance Optimization

- Enable database indexing
- Use caching for frequently accessed data
- Optimize images and assets
- Implement pagination for large datasets
- Consider CDN for static assets

## 🤝 Support

For support and questions:
- Email: info@cuzzipoultry.co.ke
- Phone: +254 7XX XXX XXX

## 📄 License

This project is licensed under the MIT License.

## 🔄 Updates

Version 1.0.0 - Initial Release
- Basic e-commerce functionality
- Admin and customer dashboards
- Product catalog with categories
- Shopping cart and order management
- Responsive design

---

**Happy Selling! 🐔🥚**
