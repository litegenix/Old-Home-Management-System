# Quick Start Guide - Old Home Management System

## 🚀 Getting Started in 15 Minutes

This guide will help you get your project up and running quickly.

---

## Step 1: Install XAMPP (5 minutes)

1. **Download XAMPP**
   - Visit: https://www.apachefriends.org/
   - Download version for your OS (Windows/Mac/Linux)
   - Choose version with PHP 7.4 or higher

2. **Install XAMPP**
   - Run the installer
   - Select: Apache, MySQL, PHP, phpMyAdmin
   - Install to default location: `C:\xampp`

3. **Start Services**
   - Open XAMPP Control Panel
   - Click "Start" for Apache
   - Click "Start" for MySQL
   - Both should show green "Running" status

---

## Step 2: Setup Project Files (3 minutes)

1. **Copy Files**
   - Navigate to: `C:\xampp\htdocs\`
   - Create folder: `old_home_management`
   - Copy all project files into this folder

2. **Project Structure Should Look Like:**
```
C:\xampp\htdocs\old_home_management\
├── admin/
├── staff/
├── family/
├── donor/
├── assets/
├── config.php
├── login.php
└── old_home_management_schema.sql
```

---

## Step 3: Create Database (5 minutes)

1. **Open phpMyAdmin**
   - Open browser
   - Go to: http://localhost/phpmyadmin

2. **Create Database**
   - Click "New" in left sidebar
   - Database name: `old_home_management`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

3. **Import Schema**
   - Select your database from left sidebar
   - Click "Import" tab
   - Click "Choose File"
   - Select: `old_home_management_schema.sql`
   - Scroll down and click "Go"
   - Wait for success message

4. **Verify Tables**
   - Click on your database in left sidebar
   - You should see 18+ tables listed

---

## Step 4: Configure Connection (2 minutes)

1. **Edit config.php**
   - Open: `C:\xampp\htdocs\old_home_management\config.php`
   - Check these lines:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Usually empty for XAMPP
   define('DB_NAME', 'old_home_management');
   ```

2. **Save the file**

---

## Step 5: Test Your Project! ✅

1. **Open Your Browser**
   - Go to: http://localhost/old_home_management/login.php

2. **Login with Default Admin**
   - Email: `admin@oldhome.com`
   - Password: `admin123`

3. **Success!**
   - You should see the admin dashboard
   - Congratulations! Your project is running! 🎉

---

## 🔥 Common Issues & Quick Fixes

### Issue 1: "Unable to connect to database"
**Fix:**
- Ensure MySQL is running in XAMPP (green status)
- Check database name is exactly: `old_home_management`
- Verify config.php credentials

### Issue 2: "404 Not Found"
**Fix:**
- Check URL is: http://localhost/old_home_management/login.php
- Verify files are in: `C:\xampp\htdocs\old_home_management\`
- Ensure Apache is running

### Issue 3: Blank White Page
**Fix:**
- Check for PHP errors
- Add to top of login.php temporarily:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
```

### Issue 4: "Cannot Start Apache"
**Fix:**
- Port 80 might be in use
- Close Skype or other programs using port 80
- Or change Apache port in XAMPP config

---

## 📝 Next Steps

### Phase 1: Explore the System
1. Login as admin
2. Browse the dashboard
3. Check database in phpMyAdmin
4. View table structures

### Phase 2: Start Development
1. Choose a feature to implement first
2. Read the main documentation
3. Study the elderly_manager_class.php for examples
4. Start coding!

### Phase 3: Test Everything
1. Create test data
2. Test all CRUD operations
3. Try different user roles
4. Check error handling

---

## 💡 Development Tips

### 1. Always Test in Browser
After making changes, refresh browser to see results.

### 2. Check PHP Errors
Enable error display during development:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 3. Use phpMyAdmin
- View your data
- Test SQL queries
- Check relationships

### 4. Keep Backups
- Export database regularly from phpMyAdmin
- Keep copies of your code

### 5. Use Browser Developer Tools
- Press F12 in browser
- Check Console for JavaScript errors
- Inspect Network tab for AJAX issues

---

## 🎯 Feature Implementation Order

**Week 1-2: Basic Setup** ✅
- [x] Database created
- [x] Login working
- [x] Config file setup

**Week 3-4: Admin Panel**
- [ ] Elderly CRUD operations
- [ ] Staff management
- [ ] View all data

**Week 5-6: Staff Features**
- [ ] Health records entry
- [ ] Activity logging
- [ ] Vital signs

**Week 7-8: Family Portal**
- [ ] Family registration
- [ ] View elderly data
- [ ] Notifications

**Week 9: Donor System**
- [ ] Donor registration
- [ ] Donation forms
- [ ] History

**Week 10-11: Polish**
- [ ] Reports
- [ ] Validation
- [ ] Error handling

**Week 12: Testing & Demo**
- [ ] Full testing
- [ ] Bug fixes
- [ ] Presentation ready

---

## 🔗 Quick Reference Links

**Local URLs:**
- Project: http://localhost/old_home_management/
- phpMyAdmin: http://localhost/phpmyadmin
- XAMPP Dashboard: http://localhost/dashboard

**File Locations:**
- Project Root: `C:\xampp\htdocs\old_home_management\`
- Apache Config: `C:\xampp\apache\conf\httpd.conf`
- PHP Config: `C:\xampp\php\php.ini`
- Error Logs: `C:\xampp\apache\logs\error.log`

---

## 📚 Code Snippets for Quick Copy-Paste

### Connect to Database
```php
<?php
require_once 'config.php';
$db = Database::getInstance()->getConnection();
?>
```

### Check User is Logged In
```php
<?php
require_once 'config.php';
if (!is_logged_in()) {
    redirect('login.php');
}
?>
```

### Simple Query
```php
<?php
$result = $db->query("SELECT * FROM elderly_members");
while ($row = $result->fetch_assoc()) {
    echo $row['full_name'] . "<br>";
}
?>
```

### Prepared Statement
```php
<?php
$stmt = $db->prepare("SELECT * FROM elderly_members WHERE elderly_id = ?");
$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();
$elderly = $result->fetch_assoc();
?>
```

### Insert Data
```php
<?php
$stmt = $db->prepare("INSERT INTO elderly_members (full_name, date_of_birth, gender) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $dob, $gender);
if ($stmt->execute()) {
    echo "Success! ID: " . $stmt->insert_id;
}
?>
```

---

## ⚡ Super Quick Checklist

Before starting work each day:
- [ ] XAMPP Apache is running (green)
- [ ] XAMPP MySQL is running (green)
- [ ] Can access http://localhost/phpmyadmin
- [ ] Can login to your project

When you finish work:
- [ ] Export database backup from phpMyAdmin
- [ ] Save/commit your code changes
- [ ] Test major functionality still works
- [ ] Document any changes made

---

## 🆘 Emergency Help

**If everything breaks:**

1. **Stop and restart XAMPP services**
   - Stop Apache
   - Stop MySQL
   - Wait 5 seconds
   - Start MySQL
   - Start Apache

2. **Restore database**
   - Go to phpMyAdmin
   - Drop old database
   - Create new database
   - Import your backup .sql file

3. **Check file permissions**
   - Ensure all files are readable
   - Check config.php is not read-only

4. **Clear browser cache**
   - Press Ctrl+Shift+Delete
   - Clear cache and cookies
   - Refresh page

---

## 🎓 Learning Resources

**PHP Basics:**
- https://www.w3schools.com/php/
- https://www.php.net/manual/en/

**MySQL:**
- https://www.w3schools.com/mysql/
- https://dev.mysql.com/doc/

**HTML/CSS:**
- https://www.w3schools.com/html/
- https://www.w3schools.com/css/

**JavaScript:**
- https://www.w3schools.com/js/

---

## ✨ Pro Tips

1. **Keep It Simple First**
   - Get basic functionality working
   - Add fancy features later
   - One feature at a time

2. **Test Constantly**
   - Don't write 500 lines then test
   - Test every 10-20 lines of code
   - Fix errors immediately

3. **Use Comments**
   ```php
   // This gets elderly member by ID
   function getElderly($id) {
       // ...
   }
   ```

4. **Copy From Examples**
   - Look at elderly_manager_class.php
   - Copy patterns that work
   - Adapt for your needs

5. **Ask for Help**
   - Stack Overflow
   - PHP.net documentation
   - YouTube tutorials
   - Your instructor!

---

## 🎉 You're Ready!

You now have:
- ✅ XAMPP installed and running
- ✅ Database created and imported
- ✅ Project files in place
- ✅ Config file setup
- ✅ Test login working

**Time to start building! Good luck! 🚀**

---

**Remember:** Every expert was once a beginner. Take it one step at a time, test frequently, and don't be afraid to make mistakes – that's how you learn!

**Need help?** Refer to the main PROJECT_DOCUMENTATION.md for detailed information on any topic.
