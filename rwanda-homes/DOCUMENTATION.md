# Rwanda Homes - Project Documentation

## Overview

Rwanda Homes is a complete, production-ready Real Estate Listing Platform designed specifically for the Rwanda market. It enables property owners to list houses for rent or sale, while visitors can search and filter properties by location, price, and other criteria.

## Project Structure

### Core Files

```
includes/
├── config.php          # Configuration & constants
├── Database.php        # Database connection class
├── functions.php       # Utility functions
├── header.php          # Navigation template
└── footer.php          # Footer template

admin/
├── dashboard.php       # Admin statistics & overview
├── manage-properties.php # Control all properties
├── manage-users.php    # User management
├── manage-inquiries.php # Contact message management
├── activity-logs.php   # Admin action logs
├── view-user.php       # User profile details
└── delete-*.php        # Delete operations

owner/
├── dashboard.php       # Owner's properties list
├── add-property.php    # Create new listing
├── edit-property.php   # Update property details
├── view-property.php   # View property details
└── delete-*.php        # Delete operations

assets/
├── css/style.css       # Main stylesheet (650+ lines)
└── js/main.js          # JavaScript functionality

api/
└── favorite.php        # AJAX favorite toggle

uploads/
└── properties/         # Property images storage
```

### Public Pages

- `index.php` - Homepage with featured listings
- `properties.php` - Search & browse all properties
- `property-detail.php` - Individual property page
- `register.php` - User registration
- `login.php` - User login
- `logout.php` - Session termination
- `favorites.php` - Saved properties
- `profile.php` - User profile management
- `about.php` - About page
- `contact.php` - Contact form

### Database Tables

```sql
users              # User accounts (id, username, email, password, role)
properties         # Property listings
property_images    # Images per property
favorites          # User favorite properties
contacts           # Contact form submissions
admin_logs         # Admin action tracking
```

## Core Features

### 1. Authentication & Authorization

**Features**:
- Bcrypt password hashing
- Session-based authentication
- Remember me functionality
- CSRF token protection
- Three user roles: Admin, Owner, Visitor

**Security**:
- Prepared statements prevent SQL injection
- Output escaping prevents XSS
- Password verification with `password_verify()`

### 2. Property Management

**CRUD Operations**:
- **Create**: Add new properties via owner dashboard
- **Read**: Browse and filter properties
- **Update**: Edit property details and images
- **Delete**: Remove properties (owner/admin only)

**Features**:
- Multiple image uploads per property
- Featured property marking
- Property view tracking
- Image deletion and replacement

### 3. Search & Filtering

**Available Filters**:
- District (Rwanda locations)
- Property type (House, Apartment, Land, Office)
- Price range (minimum/maximum)
- Bedrooms count
- Rent vs Sale status
- Full-text search

**Implementation**:
- Dynamic SQL query building
- Pagination (12 items per page default)
- FULLTEXT search indexes for performance

### 4. User Roles

#### Visitor
- Browse properties
- Search and filter
- View property details
- Add/remove favorites
- Contact property owners
- Manage profile

#### Property Owner
- List properties for rent or sale
- Upload property images
- Edit property details
- Delete own properties
- View property statistics
- Track inquiries

#### Admin
- View dashboard with statistics
- Manage all properties (feature/delete)
- Manage all users (activate/deactivate)
- View and respond to inquiries
- Track admin activities
- Generate reports

### 5. Admin Features

**Dashboard**:
- Total properties count
- Properties for rent vs sale
- Featured properties count
- Total users and owners
- Total inquiries

**Management**:
- Toggle property featured status
- Toggle property availability
- Mark inquiries as read
- Deactivate/activate users
- View user property listings
- Track all admin actions

### 6. Public Pages

**Home Page**:
- Hero section with search
- Featured properties carousel
- Latest properties grid
- Statistics overview
- Call-to-action sections

**Property Details**:
- Image gallery with carousel
- Property information
- Owner contact details
- Contact form
- Add to favorites button

**Browse Properties**:
- Advanced search filters
- Property cards grid
- Pagination
- Filter combinations

## Database Schema

### users table
```sql
id, username, email, password, full_name, phone, address, 
role, is_active, profile_image, bio, created_at, updated_at
```

### properties table
```sql
id, owner_id, title, description, property_type, status, 
price, bedrooms, bathrooms, district, sector, full_address, 
featured, is_available, featured_image, views, created_at, updated_at
```

### property_images table
```sql
id, property_id, image_path, is_featured, uploaded_at
```

### favorites table
```sql
id, user_id, property_id, added_at
```

### contacts table
```sql
id, user_id, property_id, visitor_name, visitor_email, 
visitor_phone, message, is_read, created_at
```

### admin_logs table
```sql
id, admin_id, action, target_type, target_id, details, created_at
```

## Key Functions

### Authentication
- `isLoggedIn()` - Check if user logged in
- `isAdmin()` - Check if admin role
- `isOwner()` - Check if owner role
- `getCurrentUser()` - Get current user data
- `hashPassword()` - Hash password with bcrypt
- `verifyPassword()` - Verify password hash

### Database Operations
- `Database::getInstance()` - Singleton database connection
- `getRow()` - Fetch single record
- `getRows()` - Fetch multiple records
- `insert()` - Insert new record
- `update()` - Update existing record
- `delete()` - Delete record
- `count()` - Count records

### Utilities
- `sanitize()` - Input sanitization
- `escape()` - Output escaping
- `redirect()` - Redirect user
- `formatPrice()` - Format currency
- `formatDate()` - Format dates
- `generateToken()` - Generate CSRF token
- `verifyToken()` - Verify CSRF token
- `uploadPropertyImage()` - Handle image upload
- `paginate()` - Paginate results

### Admin Utilities
- `logAdminAction()` - Log admin actions
- `canEditProperty()` - Check edit permission
- `getUserProperties()` - Get user's properties
- `getPropertyStats()` - Get statistics

## Styling & Design

### Bootstrap Integration
- Bootstrap 5.3 CDN
- Responsive grid system
- Pre-built components
- 12-column layout

### Custom CSS Features
- CSS variables for theming
- Gradient backgrounds
- Card hover effects
- Image zoom on hover
- Responsive breakpoints
- Smooth transitions

### Color Scheme
```css
Primary: #667eea (Purple-Blue)
Dark Primary: #764ba2 (Purple)
Secondary: #f093fb (Pink)
Light: #f5f7fa (Pale)
Dark: #2d3561 (Navy)
```

## JavaScript Features

### Interactivity
- Favorite toggle with AJAX
- Form validation
- Tooltip initialization
- Smooth scrolling
- Notification system
- Modal dialogs

### Utilities
- `toggleFavorite()` - Add/remove favorites
- `showNotification()` - Display alerts
- `formatCurrency()` - Format numbers
- `lazyLoadImages()` - Lazy load images
- `copyToClipboard()` - Copy text to clipboard

## Security Implementation

### Input Protection
1. **Sanitization**: `sanitize()` removes tags and escapes
2. **Validation**: Type checking and format validation
3. **Prepared Statements**: All queries use parameterized SQL

### Output Protection
1. **Escaping**: `escape()` uses `htmlspecialchars()`
2. **Context-aware**: Different escaping for different contexts
3. **Prevention**: XSS and injection attacks mitigated

### Session Protection
1. **CSRF Tokens**: Generated per session
2. **Token Validation**: Verified on POST requests
3. **Session Config**: Secure timeout settings

### Password Security
1. **Bcrypt Hashing**: `PASSWORD_BCRYPT` with cost 10
2. **Verification**: `password_verify()` for comparison
3. **No Plaintext**: Passwords never stored plaintext

## Performance Optimizations

### Database
- Indexes on frequently searched columns
- FULLTEXT search for text queries
- Pagination to limit query results
- Connection pooling via singleton

### Frontend
- Lazy loading for images
- CSS minification ready
- JavaScript debouncing for search
- Bootstrap CDN for caching

### Code
- Singleton pattern for database
- Function reuse and modularity
- Early returns to reduce nesting
- Efficient query building

## Deployment Considerations

### Pre-Production
1. Change default admin password
2. Update SITE_URL configuration
3. Set proper file permissions
4. Enable HTTPS
5. Configure error logging
6. Backup database

### Production
1. Disable error display to users
2. Set up automated backups
3. Configure logging to file
4. Monitor admin activities
5. Regular security updates
6. SSL certificate installed

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Edge 90+
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

## File Upload Specifications

- **Location**: `/uploads/properties/`
- **Max Size**: 5MB per file
- **Allowed Types**: JPG, JPEG, PNG, GIF
- **Multiple**: Support for batch uploads
- **Storage**: Unique filename with timestamp

## API Endpoints

### /api/favorite.php
- **Method**: POST
- **Parameters**: `property_id`
- **Response**: JSON with success/action
- **Authentication**: Required

## Testing Checklist

- [ ] User registration works
- [ ] Login/logout functionality
- [ ] Admin can manage properties
- [ ] Owner can add properties
- [ ] Images upload correctly
- [ ] Search filters work
- [ ] Pagination displays correctly
- [ ] Favorites can be added/removed
- [ ] Contact form submits
- [ ] Admin dashboard displays stats
- [ ] Activity logs record actions

## Future Enhancement Ideas

1. **Email Notifications**
   - Send email on new inquiry
   - Notification preferences

2. **Advanced Features**
   - Property comparison
   - Virtual tours
   - 360° images
   - Video tours

3. **User Enhancements**
   - User reviews/ratings
   - Agent profiles
   - Saved searches
   - Alerts for new properties

4. **Payment Integration**
   - Featured property payment
   - Premium listings
   - Commission tracking

5. **Analytics**
   - View statistics
   - Search analytics
   - Conversion tracking

6. **Mobile App**
   - Native iOS app
   - Native Android app
   - Push notifications

7. **Map Integration**
   - Property location map
   - Distance calculation
   - Area overview

8. **SEO**
   - Meta tags
   - Sitemap
   - Schema markup
   - SEO optimization

## Maintenance Guide

### Daily Tasks
- Monitor new inquiries
- Respond to property owner questions
- Check system health

### Weekly Tasks
- Review reported properties
- Check server logs
- Backup database

### Monthly Tasks
- Update admin password
- Review user activity
- Performance optimization
- Security updates

### Quarterly Tasks
- Full backup verification
- Code review
- Security audit
- Feature planning

---

**Version**: 1.0  
**Last Updated**: April 2026  
**Status**: Production Ready  
**Support**: See README.md and INSTALLATION.md
