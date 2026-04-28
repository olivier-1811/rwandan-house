# Rwanda Homes - Real Estate Listing Platform

A complete modern Real Estate Listing Platform built with PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript.

## Features

### Authentication System
- User registration and login
- Password hashing with bcrypt
- Session management
- Remember me functionality
- Logout

### User Roles
- **Admin**: Full control over properties, users, and inquiries
- **Property Owner**: Can list and manage their properties
- **Visitor**: Can browse properties and save favorites

### Property Management
- Add new properties with multiple images
- Edit property details
- Delete properties
- Upload and manage property images
- Track property views
- Mark properties as featured

### Search & Filter
- Search by district
- Filter by price range
- Filter by property type
- Filter by bedrooms
- Filter by rent/sale status
- Full-text search in property titles and descriptions

### Public Features
- Home page with featured and latest listings
- Browse all properties with advanced filters
- Detailed property pages with image gallery
- Contact property owner
- Add/remove favorites
- About page
- Contact page

### Owner Dashboard
- View all their properties
- Add new properties
- Edit property details and images
- Delete properties
- Track property views

### Admin Dashboard
- View all properties
- Manage all users
- Manage inquiries and messages
- Toggle featured status
- Toggle property availability
- View activity logs
- Statistics and reports

### Database Tables
- `users` - User accounts and profiles
- `properties` - Property listings
- `property_images` - Property images
- `favorites` - User favorite properties
- `contacts` - Contact form submissions and inquiries
- `admin_logs` - Admin activity tracking

### Security Features
- Prepared statements for SQL injection prevention
- CSRF token protection
- Password hashing with bcrypt
- Input sanitization and validation
- Output escaping
- Session-based access control

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, etc.)
- XAMPP or similar local development environment

### Steps

1. **Extract the files**
   - Extract `rwanda-homes` folder to your web root directory
   - For XAMPP: `C:\xampp\htdocs\young v\rwanda-homes`

2. **Create the database**
   - Open phpMyAdmin
   - Click "Import"
   - Select `database.sql` file
   - Click "Go"

3. **Configure the application**
   - Edit `includes/config.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'rwanda_homes');
     ```
   - Update SITE_URL if needed

4. **Set up file permissions**
   - Make sure `uploads/properties/` directory is writable
   - Windows: No additional setup needed
   - Linux/Mac: Run `chmod 755 uploads/properties/`

5. **Access the application**
   - Open browser and navigate to:
   ```
   http://localhost/young%20v/rwanda-homes/
   ```

## Default Credentials

**Admin Account:**
- Username: `admin`
- Password: `admin123`

## File Structure

```
rwanda-homes/
├── includes/
│   ├── config.php              # Configuration file
│   ├── Database.php            # Database class
│   ├── functions.php           # Utility functions
│   ├── header.php              # Header template
│   └── footer.php              # Footer template
├── admin/
│   ├── dashboard.php           # Admin dashboard
│   ├── manage-properties.php    # Manage all properties
│   ├── manage-users.php        # Manage users
│   ├── manage-inquiries.php    # Manage inquiries
│   ├── activity-logs.php       # Activity logs
│   ├── view-user.php           # View user details
│   ├── delete-property.php     # Delete property
│   └── delete-inquiry.php      # Delete inquiry
├── owner/
│   ├── dashboard.php           # Owner dashboard
│   ├── add-property.php        # Add new property
│   ├── edit-property.php       # Edit property
│   ├── delete-property.php     # Delete property
│   └── delete-image.php        # Delete image
├── api/
│   └── favorite.php            # Favorite toggle endpoint
├── assets/
│   ├── css/
│   │   └── style.css           # Main stylesheet
│   ├── js/
│   │   └── main.js             # Main JavaScript
│   └── img/                    # Images directory
├── uploads/
│   └── properties/             # Property images storage
├── index.php                   # Home page
├── register.php                # Registration page
├── login.php                   # Login page
├── logout.php                  # Logout
├── properties.php              # Browse properties
├── property-detail.php         # Property details
├── favorites.php               # My favorites
├── profile.php                 # User profile
├── about.php                   # About page
├── contact.php                 # Contact page
├── database.sql                # Database schema
└── README.md                   # This file
```

## Usage

### For Visitors
1. Register for an account
2. Browse properties using search and filters
3. View detailed property information
4. Add properties to favorites
5. Contact property owners

### For Property Owners
1. Register as a "List properties" account
2. Go to "Add Property" to create new listings
3. Upload multiple images for each property
4. Manage properties from dashboard
5. Edit or delete properties as needed
6. View property views and inquiries

### For Administrators
1. Login with admin credentials
2. Access admin panel from navigation
3. Manage all properties and users
4. Mark properties as featured
5. View and respond to inquiries
6. Check activity logs

## Key Technologies

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4

## Security Notes

- Always change the default admin password immediately after installation
- Keep PHP and MySQL updated
- Use HTTPS in production
- Never expose database credentials
- Regularly backup your database
- Enable database authentication properly

## Features Explanation

### Authentication
- Uses bcrypt for secure password hashing
- Sessions maintain user login state
- CSRF tokens protect against cross-site attacks
- Prepared statements prevent SQL injection

### Property Listings
- Supports multiple property types: House, Apartment, Land, Office
- Two listing types: For Rent or For Sale
- Multiple images per property
- Property views tracking
- Featured property functionality

### Search & Filters
- District-based filtering using Rwanda regions
- Price range filtering
- Property type filtering
- Bedroom count filtering
- Full-text search for titles and descriptions
- Pagination for large result sets

### Admin Features
- Dashboard with statistics
- User management and activation/deactivation
- Property approval and featured marking
- Inquiry management with unread notifications
- Activity logging for audit trail

## Customization

### Adding New Property Types
Edit `includes/functions.php` or database field options

### Modifying Districts
Update the `getRwandaDistricts()` function in `includes/functions.php`

### Changing Colors
Modify CSS variables in `assets/css/style.css`:
```css
:root {
    --primary: #667eea;
    --primary-dark: #764ba2;
    --secondary: #f093fb;
}
```

## Troubleshooting

### Database Connection Error
- Check database credentials in `includes/config.php`
- Verify MySQL is running
- Check database name exists

### File Upload Issues
- Verify `uploads/properties/` directory exists
- Check directory permissions (must be writable)
- Verify file size limits in PHP configuration

### Login Issues
- Clear browser cookies and cache
- Check session configuration in `includes/config.php`
- Verify user account exists and is active

## Support & Maintenance

- Regularly backup your database
- Monitor admin activity logs
- Review inquiries and respond promptly
- Update property listings regularly
- Remove inactive properties

## Future Enhancements

Potential features to add:
- Property ratings and reviews
- Appointment scheduling
- Payment integration
- Email notifications
- Advanced analytics
- Property comparison tool
- Mobile app
- Dark mode toggle

## License

This project is provided as-is for educational and commercial use.

## Developer Notes

This platform is built following best practices for:
- Object-oriented PHP
- Database security
- User experience
- Responsive design
- Clean code structure
- Scalability

For questions or improvements, review the code structure and consult PHP and MySQL documentation.

---

**Created**: April 2026
**Version**: 1.0
**Status**: Complete and Production-Ready
