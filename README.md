# Kamboj Digital - Digital Product Selling Website

A comprehensive digital product selling platform built with PHP, MySQL, and Bootstrap. Features a mobile-first responsive design with native app-like experience on mobile devices and professional layout on desktop.

## 🚀 Features

### User Features
- **Authentication System**: Signup, Login, Forgot Password, Profile Management
- **Responsive Design**: Mobile-first with bottom navigation, desktop with professional layout
- **Product Browsing**: Grid view on desktop, scrollable cards on mobile
- **Advanced Filtering**: Category, price, popularity filters with search functionality
- **Shopping Cart**: Add/remove items, quantity management, coupon support
- **Secure Checkout**: Multiple payment gateways (Razorpay/Stripe/PayPal)
- **Order Management**: View orders, download products, invoice generation
- **User Dashboard**: Profile management, order history, downloads

### Admin Features
- **Product Management**: CRUD operations, file uploads, category management
- **Order Management**: View orders, manage refunds, payment tracking
- **User Management**: View users, block/unblock, purchase history
- **Coupon System**: Create discount codes with expiry and usage limits
- **Analytics & Reports**: Sales reports, top products, revenue tracking
- **Support System**: Manage tickets, FAQ management
- **Settings**: Payment gateway configuration, tax settings, branding

## 🛠 Tech Stack

- **Frontend**: PHP, Bootstrap 5, JavaScript
- **Backend**: PHP 8.x
- **Database**: MySQL 8.x
- **Icons**: Bootstrap Icons
- **Payment**: Razorpay, Stripe, PayPal integration ready

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (for local development)

## 🚀 Installation

1. **Clone/Download the project** to your web server directory:
   ```
   c:\xampp\htdocs\Kamboj Digital\
   ```

2. **Start your web server** (Apache) and MySQL in XAMPP

3. **Database Setup**: The database will be created automatically when you first visit the website. The system will:
   - Create database `kamboj_digital`
   - Create all necessary tables
   - Insert default settings and categories
   - Create admin user: `admin@kambojdigital.com` / `admin123`

4. **Add Sample Data** (Optional):
   Visit: `http://localhost/Kamboj%20Digital/sample-data.php`
   This will populate the database with sample products and test data.

5. **Access the Website**:
   - Frontend: `http://localhost/Kamboj%20Digital/`
   - Admin Panel: Login with admin credentials

## 🔐 Default Login Credentials

### Admin Access
- **Email**: admin@kambojdigital.com
- **Password**: admin123

### Test User (after running sample-data.php)
- **Email**: user@example.com
- **Password**: user123

## 📱 Mobile Experience

The website provides a native app-like experience on mobile devices:

- **Bottom Navigation**: 4-tab navigation (Home, Products, Cart, Profile)
- **App Bar**: Clean header with logo and essential actions
- **Touch-Friendly**: Large buttons and touch targets
- **Scrollable Cards**: Vertical product listing optimized for mobile
- **Native Transitions**: Smooth animations and transitions

## 💻 Desktop Experience

Professional website layout for desktop users:

- **Top Navigation**: Full navigation menu with dropdowns
- **Grid Layout**: 3-4 products per row
- **Sidebar Options**: Filters and categories
- **Professional Typography**: Optimized for readability

## 🛒 E-commerce Features

### Shopping Cart
- Add/remove products
- Quantity management
- Coupon code application
- Tax calculation (18% GST)
- Secure checkout process

### Payment Integration
- **Razorpay**: Indian payment gateway
- **Stripe**: International payments
- **PayPal**: Global payment solution
- Admin configurable API keys

### Order Management
- Order tracking
- Digital product downloads
- Invoice generation
- Email notifications

## 🎨 Customization

### Branding
- Update logo in navigation
- Modify colors in `assets/css/style.css`
- Change site name in database settings

### Payment Gateways
- Configure API keys in admin settings
- Enable/disable payment methods
- Set currency and tax rates

### Products
- Upload product images to `uploads/products/`
- Manage categories and tags
- Set pricing and discounts

## 📊 Sample Coupons

After running sample-data.php, these coupons will be available:

- **WELCOME10**: 10% off on orders above ₹500
- **SAVE500**: ₹500 off on orders above ₹2000
- **NEWUSER**: 15% off on orders above ₹1000

## 🔧 Configuration

### Database Settings
Edit `config/database.php` to modify database connection:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kamboj_digital');
```

### Email Settings
Configure SMTP settings in the admin panel for:
- Order confirmations
- Password reset emails
- Welcome emails

## 📁 Project Structure

```
Kamboj Digital/
├── assets/
│   ├── css/style.css          # Custom styles
│   ├── js/main.js             # JavaScript functionality
│   └── images/                # Static images
├── auth/                      # Authentication pages
│   ├── login.php
│   ├── signup.php
│   └── logout.php
├── api/                       # API endpoints
│   ├── products.php
│   └── cart.php
├── config/
│   └── database.php           # Database configuration
├── includes/
│   └── functions.php          # Helper functions
├── uploads/                   # User uploaded files
│   └── products/              # Product images and files
├── index.php                  # Homepage
├── products.php               # Product listing
├── product.php                # Product details
├── cart.php                   # Shopping cart
└── sample-data.php            # Sample data insertion
```

## 🔒 Security Features

- Password hashing with PHP's password_hash()
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- CSRF protection for forms
- Secure file upload handling
- Session management

## 📱 Progressive Web App (PWA) Ready

The website includes PWA features:
- Service Worker registration
- Responsive design
- App-like navigation
- Offline capability (can be extended)

## 🎯 SEO Optimized

- Clean URLs with slugs
- Meta descriptions
- Structured data ready
- Image alt tags
- Semantic HTML

## 🚀 Performance Features

- Lazy loading for images
- Minified CSS and JS (production ready)
- Optimized database queries
- Caching headers
- Compressed assets

## 📞 Support

For support and customization:
- Email: support@kambojdigital.com
- Documentation: Check inline comments in code
- Issues: Review error logs in browser console

## 📄 License

This project is created for educational and commercial use. Modify as needed for your requirements.

---

**Happy Selling! 🎉**

Built with ❤️ for digital entrepreneurs and businesses looking to sell digital products online.
