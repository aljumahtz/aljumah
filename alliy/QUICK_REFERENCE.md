# Quick Reference Guide

## 🚀 Quick Start

### Access Your Website
- **Homepage:** http://localhost/alliy/index.html
- **News Page:** http://localhost/alliy/news.php
- **Admissions:** http://localhost/alliy/admissions.php
- **Staff Directory:** http://localhost/alliy/staff.php
- **Events:** http://localhost/alliy/events.php
- **Photo Gallery:** http://localhost/alliy/gallery.php

### Access Admin Panel
- **Login URL:** http://localhost/alliy/login.php
- **Default Username:** `admin`
- **Default Password:** `admin123`
- **Dashboard:** http://localhost/alliy/admin/dashboard.php (after login)

---

## 📋 Admin Panel Pages

| Page | URL | Purpose |
|------|-----|---------|
| Dashboard | admin/dashboard.php | View statistics and recent submissions |
| News Management | admin/news-manage.php | Add, edit, delete news |
| Admissions | admin/admissions-manage.php | Review and approve/reject student apps |
| Staff | admin/staff-manage.php | Manage teacher profiles |
| Events | admin/events-manage.php | Manage school events |
| Gallery | admin/gallery-manage.php | Manage photos |

---

## 🛠️ Adding Content to Database

### Method 1: Through Admin Panel
Best for news articles
1. Login to admin panel
2. Click on the appropriate section (Matangazo, Usajili, etc.)
3. Click "Ongeza" (Add)
4. Fill in details and save

### Method 2: Through phpMyAdmin
For other data types
1. Open http://localhost/phpmyadmin
2. Select database `aljumahtz_school`
3. Choose the table
4. Click "Insert" and add data

### Method 3: Using SQL Queries
For bulk operations
1. Open phpMyAdmin
2. Go to SQL tab
3. Execute your INSERT queries

---

## 📝 Common SQL Queries

### Add a News Article
```sql
INSERT INTO news (title, content, excerpt, author, status)
VALUES ('Article Title', 'Article content here', 'Short excerpt', 'Admin', 'published');
```

### Add Staff Member
```sql
INSERT INTO staff (first_name, last_name, position, department, email, phone, status)
VALUES ('John', 'Doe', 'Mathematics Teacher', 'Science', 'john@school.com', '+255123456789', 'active');
```

### Add Event
```sql
INSERT INTO events (title, event_date, event_time, location, description, status)
VALUES ('Sports Day', '2025-12-20', '10:00:00', 'School Field', 'Annual sports competition', 'upcoming');
```

### Add Gallery Photo
```sql
INSERT INTO gallery (title, image_path, category, description)
VALUES ('Lab Tour', '/imgs/lab.jpg', 'Facilities', 'Inside our science laboratory');
```

### Approve Admission Application
```sql
UPDATE admissions SET status = 'approved' WHERE id = 1;
```

---

## 🎨 Customization

### Change Admin Account Credentials
1. Login to phpMyAdmin
2. Select `aljumahtz_school` database
3. Go to `admin_users` table
4. Edit the admin record
5. Generate new password using: https://www.bcrypt-generator.com/
6. Update password field

### Change School Name
Update in `includes/header.php` and `includes/footer.php`:
- Line with "Aljumahtz School"

### Change Contact Information
Edit `includes/footer.php`:
- Address
- Phone number
- Email
- Hours

### Change Color Scheme
Update in `includes/footer.php` and individual pages:
- Primary color: `#667eea`
- Accent color: `#764ba2`
- Highlight: `#FF6B6B`

---

## 🔒 Security Checklist

- [ ] Changed default admin password
- [ ] Backed up database
- [ ] Tested all forms
- [ ] Verified file permissions
- [ ] Updated contact information
- [ ] Tested mobile view
- [ ] Set up HTTPS (for production)
- [ ] Updated school logo in header

---

## 📊 Database Schema

### news
Stores news articles and announcements
- id (Primary Key)
- title (required)
- content (required)
- excerpt (optional)
- author
- date_posted (auto)
- status (published/draft/archived)

### admissions
Stores student application forms
- id (Primary Key)
- first_name, middle_name, last_name
- email, phone
- parent_name, parent_email, parent_phone
- date_of_birth
- grade (pre-primary/primary/secondary)
- class_level
- status (pending/approved/rejected)

### events
Stores school events
- id (Primary Key)
- title (required)
- event_date (required)
- event_time (optional)
- location
- description
- status (upcoming/ongoing/completed)

### gallery
Stores photos
- id (Primary Key)
- title (required)
- image_path (required)
- category
- description
- upload_date (auto)

### staff
Stores teacher information
- id (Primary Key)
- first_name, last_name
- position (required)
- department
- qualification
- email, phone
- status (active/inactive)

### admin_users
Stores admin accounts
- id (Primary Key)
- username (unique)
- password (hashed)
- email
- role (admin/editor/moderator)
- status (active/inactive)

---

## 🐛 Troubleshooting

### Issue: Pages show blank
**Solution:** 
- Check if MySQL is running
- Verify database connection in `config/db_config.php`
- Check if tables exist in phpMyAdmin

### Issue: Admin login fails
**Solution:**
- Verify username/password in `admin_users` table
- Try default: admin/admin123
- Check if user status is 'active'

### Issue: Forms not saving
**Solution:**
- Check database permissions
- Verify table exists
- Check for SQL errors in browser console

### Issue: Images not showing
**Solution:**
- Verify image path is correct in database
- Check if image file exists in imgs/ folder
- Use full paths (e.g., `/alliy/imgs/photo.jpg`)

### Issue: Can't access admin panel
**Solution:**
- Check if sessions are enabled in PHP
- Clear browser cookies
- Try incognito/private window
- Check PHP error logs

---

## 📞 Support Files

- **DATABASE_SETUP.md** - Detailed database setup instructions
- **COMPLETE_SETUP.md** - Complete project overview
- **database.sql** - SQL file with all table definitions

---

## 🎯 Next Steps

1. **Customize Content**
   - Add news articles
   - Upload staff profiles
   - Add school events
   - Upload photos

2. **Customize Appearance**
   - Update school name
   - Add school logo
   - Change colors
   - Update contact info

3. **Add More Features** (Optional)
   - Student results page
   - Class schedule
   - Fee structure
   - Download documents

4. **Go Live**
   - Get a domain name
   - Set up hosting
   - Configure email
   - Set up SSL certificate

---

**Created:** December 2025  
**Project:** Aljumahtz School Website
**Version:** 1.0
