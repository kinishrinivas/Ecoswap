# 🌱 EcoSwap - Sustainable Item Exchange Platform

EcoSwap is a web-based platform that enables users to exchange items they no longer need, promoting sustainability and reducing waste. Built with PHP and SQLite, it's easy to deploy and requires no complex database setup.

## 📋 Table of Contents
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### User Management
- **User Registration & Login**: Secure authentication with password hashing
- **User Profiles**: View and manage personal information
- **Session Management**: Secure session handling

### Item Management
- **Add Items**: List items with descriptions, categories, conditions, and images
- **Browse Items**: View all available items from other users
- **Item Categories**: Organize items (Electronics, Books, Clothing, etc.)
- **Condition Status**: Track item condition (New, Like New, Good, Fair, Poor)
- **Image Upload**: Upload item photos for better presentation
- **Delete Items**: Remove your listed items

### Swap System
- **Request Swaps**: Propose item exchanges with other users
- **Swap Status Tracking**: Monitor pending, accepted, and rejected requests
- **Message System**: Include messages with swap requests
- **Received Requests**: View and respond to incoming swap proposals
- **Sent Requests**: Track outgoing swap requests

### Design
- **Responsive Layout**: Works on desktop, tablet, and mobile devices
- **Modern UI**: Clean and intuitive interface
- **Status Badges**: Visual indicators for item and swap statuses

## 🔧 Requirements

- **PHP** 7.4 or higher (with PDO and SQLite extensions enabled)
- **Web Server** (Apache, Nginx, or PHP's built-in server)
- **SQLite** 3.x (usually bundled with PHP)

### PHP Extensions Required
- `pdo_sqlite` - For database connectivity
- `gd` or `imagick` - For image processing (optional, for future enhancements)

## 📦 Installation

### Option 1: Using XAMPP (Recommended for Beginners)

1. **Download and Install XAMPP**
   - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install and start Apache

2. **Clone or Download the Project**
   ```bash
   cd C:\xampp\htdocs
   git clone <your-repo-url> ecoswap
   # OR extract the ZIP file to C:\xampp\htdocs\ecoswap
   ```

3. **Set Permissions** (Windows usually handles this automatically)
   - Ensure the `database` and `uploads` folders can be written to

4. **Access the Application**
   - Open your browser and navigate to: `http://localhost/ecoswap`

### Option 2: Using PHP Built-in Server

1. **Navigate to Project Directory**
   ```bash
   cd path/to/ecoswap
   ```

2. **Start PHP Server**
   ```bash
   php -S localhost:8000
   ```

3. **Access the Application**
   - Open your browser and navigate to: `http://localhost:8000`

### Option 3: Using Another Web Server

1. **Configure Document Root**
   - Point your web server's document root to the project folder
   - Ensure PHP is configured to handle `.php` files

2. **Set Permissions**
   ```bash
   chmod -R 755 .
   chmod -R 777 database uploads
   ```

3. **Access the Application**
   - Navigate to your configured domain/localhost

## 🚀 Usage

### First Time Setup

1. **Access the Application**
   - Navigate to `http://localhost/ecoswap` (or your configured URL)

2. **Register an Account**
   - Click "Register here" on the login page
   - Fill in your details:
     - Full Name
     - Username (unique)
     - Email (unique)
     - Phone (optional)
     - Password (minimum 6 characters)
   - Click "Register"

3. **Login**
   - Use your username or email and password to log in

### Adding Items

1. **Navigate to "Add Item"**
   - Click "Add Item" in the navigation menu or profile page

2. **Fill Item Details**
   - **Item Name**: Give your item a descriptive name
   - **Description**: Provide details about the item
   - **Category**: Specify the category (e.g., Electronics, Books, Clothing)
   - **Condition**: Select the item's condition
   - **Image**: Upload a photo of the item (optional)

3. **Submit**
   - Click "Add Item" to list your item

### Requesting a Swap

1. **Browse Available Items**
   - Go to "Home" to see items from other users

2. **Select an Item**
   - Click "Request Swap" on an item you're interested in

3. **Choose Your Item to Offer**
   - Select one of your available items to exchange
   - Add an optional message to the owner
   - Click "Send Swap Request"

### Managing Swap Requests

1. **View Requests**
   - Navigate to "My Swaps" in the menu

2. **Received Requests**
   - See swap requests from other users
   - Click "Accept" to approve or "Reject" to decline

3. **Sent Requests**
   - Track the status of your outgoing swap proposals
   - Monitor if they're pending, accepted, or rejected

## 📁 Project Structure

```
ecoswap/
├── css/
│   └── style.css           # All styling for the application
├── database/
│   └── ecoswap.db         # SQLite database (auto-created)
├── includes/
│   └── navbar.php         # Navigation bar component
├── uploads/
│   └── items/             # Uploaded item images
├── add_item.php           # Add new item page
├── config.php             # Database configuration and initialization
├── db.sql                 # Database schema reference
├── home.php               # Main browsing page
├── login.php              # User login page
├── logout.php             # Logout handler
├── my_swaps.php           # Swap request management
├── profile.php            # User profile and items
├── register.php           # User registration page
├── swap_request.php       # Create swap request page
└── README.md              # This file
```

## 🗄️ Database Schema

### Tables

#### **users**
Stores user account information
- `user_id` - Primary key (auto-increment)
- `username` - Unique username
- `email` - Unique email address
- `password` - Hashed password
- `full_name` - User's full name
- `phone` - Contact number (optional)
- `address` - User address (optional)
- `created_at` - Account creation timestamp
- `updated_at` - Last update timestamp

#### **items**
Stores item listings
- `item_id` - Primary key (auto-increment)
- `user_id` - Foreign key to users table
- `item_name` - Name of the item
- `description` - Item description
- `category` - Item category
- `condition_status` - Condition (new, like_new, good, fair, poor)
- `image_path` - Path to uploaded image
- `status` - Item status (available, swapped, pending)
- `created_at` - Item listing timestamp
- `updated_at` - Last update timestamp

#### **swap_requests**
Manages swap transactions
- `swap_id` - Primary key (auto-increment)
- `requester_id` - Foreign key to users (person requesting)
- `requester_item_id` - Foreign key to items (offered item)
- `owner_id` - Foreign key to users (item owner)
- `owner_item_id` - Foreign key to items (requested item)
- `status` - Request status (pending, accepted, rejected, completed)
- `message` - Optional message from requester
- `created_at` - Request timestamp
- `updated_at` - Last update timestamp

### Database Features
- **Foreign Keys**: Enabled with CASCADE delete
- **Constraints**: Check constraints for valid enum values
- **Automatic Timestamps**: Created and updated timestamps
- **Auto-initialization**: Database and tables created automatically on first run

## 🎨 Customization

### Changing the Base URL

Edit `config.php`:
```php
define('BASE_URL', 'http://your-domain.com/ecoswap/');
```

### Changing Upload Directory

Edit `config.php`:
```php
define('UPLOAD_DIR', 'uploads/items/');
```

### Styling

All styles are in `css/style.css`. Modify this file to customize:
- Colors and themes
- Layout and spacing
- Responsive breakpoints
- Component styles

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **Prepared Statements**: All database queries use PDO prepared statements
- **Session Management**: Secure session handling
- **SQL Injection Protection**: PDO with parameter binding
- **XSS Protection**: HTML special characters escaped in output

## 🐛 Troubleshooting

### Database Not Created
- Ensure the `database` folder has write permissions
- Check PHP PDO SQLite extension is enabled: `php -m | grep pdo_sqlite`

### Images Not Uploading
- Verify `uploads/items/` folder exists and has write permissions
- Check PHP `upload_max_filesize` and `post_max_size` settings in `php.ini`

### Session Issues
- Ensure sessions are enabled in PHP configuration
- Check session save path has write permissions

### Page Not Loading
- Verify Apache/web server is running
- Check `.htaccess` rules if using Apache
- Ensure all PHP files have correct permissions (644 or 755)

## 🚧 Known Limitations

1. No email verification for user registration
2. No password reset functionality
3. No pagination for item listings
4. No search/filter functionality
5. No user-to-user messaging system
6. Images are not resized/optimized automatically

## 🔮 Future Enhancements

- [ ] Email verification system
- [ ] Password reset via email
- [ ] Advanced search and filtering
- [ ] User ratings and reviews
- [ ] In-app messaging system
- [ ] Notification system
- [ ] Item image gallery (multiple images)
- [ ] Wishlist functionality
- [ ] Swap history tracking
- [ ] Admin dashboard
- [ ] Image optimization and thumbnails
- [ ] Category management system
- [ ] User location-based filtering

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👥 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📧 Support

For questions or support, please open an issue in the repository.

## 🙏 Acknowledgments

- Built with PHP and SQLite
- Icons from Unicode emoji set
- Styled with custom CSS

---

**Made with ♻️ for a sustainable future**
