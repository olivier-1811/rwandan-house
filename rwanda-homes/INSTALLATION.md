# Installation and Setup Guide for Rwanda Homes

## Prerequisites

Before installing Rwanda Homes, ensure you have:

1. **XAMPP/WAMP/LAMP Installed**
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache web server

2. **Browser**
   - Modern web browser (Chrome, Firefox, Edge, Safari)

3. **Text Editor** (optional)
   - VS Code, Sublime Text, or any code editor

## Installation Steps

### Step 1: Extract Project Files

1. Download the Rwanda Homes project
2. Extract to your web root:
   - **XAMPP Windows**: `C:\xampp\htdocs\young v\rwanda-homes\`
   - **XAMPP Linux**: `/opt/lampp/htdocs/young v/rwanda-homes/`
   - **XAMPP Mac**: `/Applications/XAMPP/htdocs/young v/rwanda-homes/`

### Step 2: Start Services

#### Windows (XAMPP):
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL

#### Linux:
```bash
sudo /opt/lampp/./xampp start
```

#### Mac:
```bash
sudo /Applications/XAMPP/xamppfiles/./xampp start
```

### Step 3: Create Database

1. Open phpMyAdmin:
   - Navigate to `http://localhost/phpmyadmin/`

2. Create new database:
   - Click "New" on the left sidebar
   - Database name: `rwanda_homes`
   - Click "Create"

3. Import database schema:
   - Select the `rwanda_homes` database
   - Click "Import" tab
   - Click "Choose File" and select `database.sql`
   - Click "Go" to import

### Step 4: Configure Application

1. Open `includes/config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASSWORD', '');  // Add password if needed
   define('DB_NAME', 'rwanda_homes');
   define('SITE_URL', 'http://localhost/young%20v/rwanda-homes/');
   ```

3. Save the file

### Step 5: Set Up File Permissions

**Windows**: No additional setup needed

**Linux/Mac**:
```bash
chmod -R 755 /path/to/rwanda-homes
chmod -R 777 /path/to/rwanda-homes/uploads
chmod -R 777 /path/to/rwanda-homes/uploads/properties
```

### Step 6: Access the Application

1. Open your browser
2. Navigate to: `http://localhost/young%20v/rwanda-homes/`
3. You should see the Rwanda Homes home page

## First Login

### Admin Account:
- **Username**: admin
- **Password**: admin123

### First Steps:
1. Login with admin credentials
2. Go to Admin Dashboard
3. Change admin password (recommended)
4. Add some sample properties
5. Create test user accounts

## Directory Verification

Ensure these directories exist and are writable:
```
rwanda-homes/
├── uploads/
│   └── properties/  ← Must be writable (chmod 777 on Linux/Mac)
├── includes/
├── admin/
├── owner/
├── api/
├── assets/
│   ├── css/
│   └── js/
```

## Testing the Installation

### Home Page
- [ ] Visit `http://localhost/young%20v/rwanda-homes/`
- [ ] Should display homepage with search

### Registration
- [ ] Click "Register"
- [ ] Fill form with test data
- [ ] Submit and verify redirect to login

### Login
- [ ] Click "Login"
- [ ] Use admin credentials
- [ ] Should redirect to admin dashboard

### Add Property (as Owner)
- [ ] Register as property owner
- [ ] Go to "Add Property"
- [ ] Fill all required fields
- [ ] Upload images
- [ ] Submit
- [ ] Should appear in properties list

### Admin Functions
- [ ] Login as admin
- [ ] Check "Manage Properties"
- [ ] Check "Manage Users"
- [ ] Check "Manage Inquiries"
- [ ] Check "Activity Logs"

## Troubleshooting

### Error: "Connection failed: (00000/0): no error"

**Solution**:
1. Ensure MySQL is running
2. Check database credentials in `config.php`
3. Verify database exists: `CREATE DATABASE rwanda_homes;`

### Error: "File upload failed"

**Solution**:
1. Check `uploads/properties/` directory exists
2. Verify directory permissions (should be 777)
3. Check PHP file upload limits in `php.ini`:
   ```ini
   upload_max_filesize = 20M
   post_max_size = 20M
   ```

### Error: "Session not starting"

**Solution**:
1. Ensure PHP sessions are enabled
2. Check `php.ini` for `session.save_path`
3. Ensure temp directory is writable

### Error: "Cannot connect to database"

**Solution**:
1. Verify MySQL is running
2. Check username/password in config.php
3. Create the database manually if needed:
   ```sql
   CREATE DATABASE rwanda_homes;
   USE rwanda_homes;
   ```
4. Import database.sql file

### Images Not Uploading

**Solution**:
1. Check `uploads/properties/` is writable:
   ```bash
   chmod 777 uploads/properties/
   ```
2. Verify image format (jpg, png, gif)
3. Check file size (max 5MB default)
4. Check PHP configuration limits

### Login Issues

**Solution**:
1. Clear browser cookies
2. Check user is active in admin panel
3. Verify password is correct
4. Check if user role allows access to that section

### Admin Dashboard Not Loading

**Solution**:
1. Verify logged-in user has 'admin' role
2. Check session variables
3. Clear browser cache
4. Login again

## Production Deployment

### Before Going Live:

1. **Change Default Admin Password**
   ```php
   // Generate new hash:
   echo password_hash('newpassword', PASSWORD_BCRYPT);
   ```

2. **Update Configuration**
   ```php
   define('SITE_URL', 'https://yourdomain.com/rwanda-homes/');
   error_reporting(E_ALL);
   ini_set('display_errors', 0);  // Hide errors from users
   ```

3. **Set Proper Permissions**
   ```bash
   chmod 644 includes/config.php
   chmod 755 uploads/
   chmod 755 uploads/properties/
   ```

4. **Enable HTTPS**
   - Get SSL certificate
   - Update SITE_URL to https://

5. **Regular Backups**
   - Backup database daily
   - Backup files weekly

6. **Monitor Logs**
   - Check error logs regularly
   - Monitor activity logs
   - Review admin actions

## Maintenance Tasks

### Daily:
- Check new inquiries
- Respond to property owner questions

### Weekly:
- Review reported properties
- Check system performance
- Backup database

### Monthly:
- Update admin password
- Review user activity
- Clean up old logs

## Support Resources

- **PHP Documentation**: https://www.php.net/manual/
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **Bootstrap Documentation**: https://getbootstrap.com/docs/
- **Font Awesome Icons**: https://fontawesome.com/icons/

## Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Images not displaying | Check upload directory permissions |
| Login not working | Clear cookies, verify user is active |
| Database connection error | Check credentials in config.php |
| Properties not showing | Verify is_available is set to 1 |
| Admin features not visible | Check user role in database |

## Getting Help

If you encounter issues:

1. Check error logs in browser console (F12)
2. Review `includes/config.php` settings
3. Verify database using phpMyAdmin
4. Check server error logs
5. Test with sample data first

## Next Steps

After successful installation:

1. Customize site information
2. Add initial property listings
3. Create admin accounts
4. Configure email notifications (optional)
5. Promote to property owners
6. Monitor user feedback

Enjoy using Rwanda Homes!
