# QUICK REFERENCE - RWANDA HOMES

## 🚀 GETTING STARTED IN 5 MINUTES

### Step 1: Install Database
```
1. Open phpMyAdmin: http://localhost/phpmyadmin/
2. Create new database named "rwanda_homes"
3. Click Import
4. Select database.sql file from project folder
5. Click Go
```

### Step 2: Start Application
```
1. Visit: http://localhost/young%20v/rwanda-homes/
2. You should see the homepage
```

### Step 3: Login as Admin
```
Username: admin
Password: admin123
Go to: Admin Panel -> Dashboard
```

### Step 4: Add Test Property
```
1. Click Admin Panel
2. Go to Manage Properties or Login as Owner
3. Add new property with images
4. Property appears on home page
```

### Step 5: Test Features
```
- Browse properties
- Use search filters
- Add to favorites
- View admin dashboard
- Manage users
```

---

## 🔗 IMPORTANT LINKS

| Page | URL |
|------|-----|
| Home | `/` |
| Register | `/register.php` |
| Login | `/login.php` |
| Browse Properties | `/properties.php` |
| Property Detail | `/property-detail.php?id=1` |
| My Favorites | `/favorites.php` |
| About | `/about.php` |
| Contact | `/contact.php` |
| Admin Dashboard | `/admin/dashboard.php` |
| Owner Dashboard | `/owner/dashboard.php` |
| Quick Start | `/quickstart.php` |

---

## 👥 USER ACCOUNTS

### Administrator
- **Username**: admin
- **Password**: admin123
- **Access**: Full system control

### Create New Accounts
1. Go to `/register.php`
2. Choose role: Visitor or Owner
3. Fill in details
4. Click Register
5. Login with new credentials

---

## 📝 COMMON TASKS

### Add a Property (as Owner)
```
1. Login as Owner
2. Click "My Listings" 
3. Click "Add Property"
4. Fill all required fields
5. Upload images
6. Click "Add Property"
```

### Edit a Property
```
1. Login as Owner
2. Go to Dashboard
3. Click Edit (pencil icon)
4. Update details
5. Click "Save Changes"
```

### Delete a Property
```
1. Login as Owner
2. Go to Dashboard
3. Click Delete (trash icon)
4. Confirm deletion
```

### Add to Favorites
```
1. Browse properties
2. Click on property
3. Click "Add to Favorites"
4. View at `/favorites.php`
```

### Contact Property Owner
```
1. Click on property detail
2. Fill contact form
3. Click "Send Message"
4. Owner receives inquiry
```

### Manage Admin Functions
```
1. Login as Admin
2. Click "Admin Panel"
3. Options available:
   - Manage Properties
   - Manage Users
   - Manage Inquiries
   - View Activity Logs
```

---

## 🔐 SECURITY CHECKLIST

- [ ] Changed admin password
- [ ] Updated database credentials
- [ ] Set file permissions (uploads folder)
- [ ] Enabled HTTPS (production)
- [ ] Created backup of database
- [ ] Removed sample data (optional)
- [ ] Reviewed user accounts
- [ ] Checked activity logs

---

## 🛠️ CONFIGURATION

### File: `includes/config.php`
```php
// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'rwanda_homes');

// Site
define('SITE_URL', 'http://localhost/young%20v/rwanda-homes/');

// Files
define('UPLOAD_DIR', __DIR__ . '/../uploads/properties/');
define('MAX_FILE_SIZE', 5000000); // 5MB
```

---

## 📁 KEY FILES TO KNOW

| File | Purpose |
|------|---------|
| `includes/config.php` | Configuration settings |
| `includes/Database.php` | Database connection |
| `includes/functions.php` | Utility functions |
| `assets/css/style.css` | Main stylesheet |
| `assets/js/main.js` | JavaScript functions |
| `database.sql` | Database schema |

---

## 🐛 TROUBLESHOOTING

### Problem: Cannot connect to database
**Solution**: Check `includes/config.php` database settings

### Problem: Images not uploading
**Solution**: Check `uploads/properties/` has write permissions

### Problem: Login not working
**Solution**: Clear browser cookies and try again

### Problem: Page not found
**Solution**: Make sure URL is correct and files exist

### Problem: Admin features not visible
**Solution**: Check user role in database is 'admin'

---

## 📊 DATABASE TABLES

### users
Stores user accounts and profiles

### properties
Stores property listings

### property_images
Stores images for each property

### favorites
Stores user favorite properties

### contacts
Stores inquiry messages

### admin_logs
Stores admin activity history

---

## 🎨 CUSTOMIZATION

### Change Colors
Edit `assets/css/style.css` variables:
```css
:root {
    --primary: #667eea;
    --primary-dark: #764ba2;
    --secondary: #f093fb;
}
```

### Add New Districts
Edit `includes/functions.php`:
```php
function getRwandaDistricts() {
    return ['Kigali', 'Gasabo', 'Your New District', ...];
}
```

### Change Upload Limit
Edit `includes/config.php`:
```php
define('MAX_FILE_SIZE', 10000000); // 10MB
```

---

## 📞 SUPPORT

### Documentation Files
- `README.md` - Overview
- `INSTALLATION.md` - Setup guide
- `DOCUMENTATION.md` - Technical reference
- `VERIFICATION.md` - Verification checklist

### Common Issues
Check `INSTALLATION.md` for troubleshooting section

### Code Quality
All code includes comments explaining functionality

---

## ✅ VERIFICATION

To verify installation is working:
1. Visit `/quickstart.php`
2. Should show system information
3. Check all systems are ✓
4. Follow quick start guide

---

## 🚀 READY TO GO!

Your Rwanda Homes platform is ready to use.

**Next Steps**:
1. Change admin password
2. Add property listings
3. Create test accounts
4. Test all features
5. Deploy to production

---

## 📝 QUICK NOTES

- Default timezone: Africa/Kigali
- Currency symbol: ₨
- Price format: Rwandan Francs
- Property types: House, Apartment, Land, Office
- Listing types: For Rent, For Sale

---

**Rwanda Homes v1.0**  
**Ready to use**  
**Production quality**  

Enjoy! 🎉
