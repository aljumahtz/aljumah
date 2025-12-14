# 🔧 Fix: PHP Code Showing Instead of Pages Loading

## ❌ Problem
When you click on links in the user panel (register, login, dashboard, etc.), the PHP source code displays in the browser instead of the page loading.

## ✅ Solution

### **Reason 1: Apache is NOT Running** (Most Common)

**Fix:**
1. Open **XAMPP Control Panel**
2. Look for the **"Apache"** module
3. If it shows as **red/stopped**, click the **"Start"** button
4. Wait for it to turn **green** and show "Running"
5. Now try accessing your pages

---

### **Reason 2: Opening PHP Files Directly** (Second Most Common)

**❌ Wrong Way (Shows PHP code instead of executing):**

1. **File system path:** `C:\xampp\htdocs\alliy\register.php`
   - This shows raw PHP code in your editor
   - NOT interpreted by the web server
   - NOT executed by PHP

2. **File URI:** `file:///C:/xampp/htdocs/alliy/register.php`
   - Browser loads file directly from disk
   - PHP code NOT executed
   - Database connections will fail

3. **Direct double-click:** Double-clicking register.php
   - Opens in text editor or browser as plain text
   - No PHP processing

**✅ Correct Way (Executes PHP through web server):**

1. **Type in browser address bar:** `http://localhost/alliy/register.php`
2. **Click links on pages:** All navigation links use relative paths
3. **Always use `http://localhost/`** prefix

**Why this matters:**
- `http://localhost/` = Requests go to Apache web server → PHP executes → database works
- File paths or file:// = Direct file access → PHP ignored → nothing works

---

### **Reason 3: Browser Cache Issue**

**Fix:**
1. Press **Ctrl + Shift + Delete**
2. Select "All time" or "Last 24 hours"
3. Check "Cached images and files"
4. Click "Clear data"
5. Refresh the page (Ctrl + F5)

---

### **Reason 4: PHP Not Enabled in Apache**

**Check:**
1. Open XAMPP Control Panel
2. Click "Apache" → "Config" → "Apache (httpd.conf)"
3. Search for: `php_module`
4. Make sure line is NOT commented out (no `#` at start)

**If commented, uncomment it:**
```
LoadModule php_module modules/php_apache2_4.so
```

5. Save the file
6. Restart Apache

---

## 📋 Quick Verification Checklist

- [ ] XAMPP Apache is running (green status)
- [ ] Accessing through `http://localhost/` not `file:///`
- [ ] Browser cache cleared
- [ ] Links in HTML use relative paths correctly
- [ ] All PHP files are in correct folders
- [ ] No special characters in file names

---

## 🌐 Correct URLs for Your System

| Page | Correct URL |
|---|---|
| Home | http://localhost/alliy/index.html |
| Register | http://localhost/alliy/register.php |
| User Login | http://localhost/alliy/user/login.php |
| User Dashboard | http://localhost/alliy/user/dashboard.php |
| User Profile | http://localhost/alliy/user/profile.php |
| User Settings | http://localhost/alliy/user/settings.php |
| Admin Users | http://localhost/alliy/admin/users-manage.php |
| Admin Dashboard | http://localhost/alliy/admin/dashboard.php |
| Test PHP | http://localhost/alliy/php-test.php |
| Test System | http://localhost/alliy/test-system.php |

---

## 🔗 Links Inside Pages Should Be

**User Dashboard to Profile:**
```html
<a href="profile.php">Profile</a>
<!-- Correct - relative link works because profile.php is in same folder -->
```

**Register to User Login:**
```html
<a href="user/login.php">Login</a>
<!-- Correct - relative link from root folder to user folder -->
```

**User to Admin:**
```html
<a href="admin/users-manage.php">Admin Users</a>
<!-- Correct - relative link from root folder to admin folder -->
```

---

## 🚀 Step-by-Step Fix

1. **Stop Apache** (if running)
2. **Close all browsers**
3. **Open XAMPP Control Panel**
4. **Start Apache**
5. **Wait 5 seconds** for it to fully start
6. **Open browser** and go to: `http://localhost/alliy/`
7. **Try clicking links** - they should now work

---

## ✅ Test It Works

Visit: **http://localhost/alliy/php-test.php**

This page will:
- Show "✅ PHP is Working!" if configured correctly
- Display your PHP version and server info
- Provide test links to verify pages load

---

## 📞 Still Not Working?

Try this:
1. Visit: `http://localhost/` - Should show XAMPP home page
2. If you see "Connection refused" - **Apache is not running**
3. If you see XAMPP page - **Apache is running**, problem is elsewhere
4. Check browser developer console (F12) for errors
5. Clear cookies for localhost (F12 → Application → Cookies)

---

## 🎯 Most Common Fixes

**99% of the time, it's one of these:**
1. ✅ Start Apache in XAMPP Control Panel
2. ✅ Clear browser cache (Ctrl+Shift+Delete)
3. ✅ Use http://localhost/ not file paths
4. ✅ Restart browser after starting Apache

---

**Aljumahtz School System**
Version: 1.0
Last Updated: December 14, 2025
