# Aljumahtz School Website - Complete Dynamic Pages Setup

## Created Files Summary

### 1. **Dynamic Frontend Pages**

#### News Management
- **news.php** - Display all published news with pagination
- **news-detail.php** - Display single news article with related articles

#### Admissions
- **admissions.php** - Admission form for student applications (saves to database)

#### Staff Directory
- **staff.php** - Display all active staff members with profiles

#### Events Calendar
- **events.php** - Display school events with date, time, location, and status

#### Photo Gallery
- **gallery.php** - Display photos with filtering by category and modal viewer

### 2. **Admin Panel Authentication**
- **login.php** - Admin login page with secure authentication
- **logout.php** - Logout functionality

### 3. **Admin Dashboard & Management Pages**
- **admin/dashboard.php** - Main admin dashboard with statistics and recent applications
- **admin/news-manage.php** - View, edit, delete news articles
- **admin/news-add.php** - Add/edit news articles
- **admin/admissions-manage.php** - View and approve/reject admission applications
- **admin/staff-manage.php** - Manage staff profiles
- **admin/events-manage.php** - Manage school events
- **admin/gallery-manage.php** - Manage photo gallery

### 4. **Include Files (Reusable Components)**
- **includes/header.php** - Navigation header (used on all pages)
- **includes/footer.php** - Footer with social links and contact info

### 5. **Configuration**
- **config/db_config.php** - Database connection file

---

## Database Tables

All tables are already created. Here's what each manages:

| Table | Purpose |
|-------|---------|
| `news` | Store announcements and articles |
| `admissions` | Student application submissions |
| `staff` | Teacher and staff profiles |
| `students` | Enrolled students information |
| `subjects` | Courses offered |
| `events` | School calendar events |
| `gallery` | Photo storage and management |
| `contact_messages` | Contact form submissions |
| `admin_users` | Admin user accounts |

---

## How to Use

### 1. **View News Articles**
Navigate to: `http://localhost/alliy/news.php`

### 2. **Apply for Admission**
Navigate to: `http://localhost/alliy/admissions.php`

### 3. **View Staff Directory**
Navigate to: `http://localhost/alliy/staff.php`

### 4. **View Events**
Navigate to: `http://localhost/alliy/events.php`

### 5. **View Photo Gallery**
Navigate to: `http://localhost/alliy/gallery.php`

### 6. **Access Admin Panel**
- Navigate to: `http://localhost/alliy/login.php`
- Username: `admin`
- Password: `admin123`

**⚠️ IMPORTANT:** Change the default admin password immediately after first login!

---

## Next Steps to Populate Content

### 1. Add News Articles
1. Login to admin panel
2. Go to "Matangazo" → "Ongeza Matangazo"
3. Fill in title, content, and optionally add image URL
4. Click "Hifadhi" to save

### 2. Add Staff Members
Add staff through phpMyAdmin:
```sql
INSERT INTO staff (first_name, last_name, position, department, email, phone, qualification)
VALUES ('John', 'Doe', 'Mathematics Teacher', 'Science', 'john@school.com', '+255123456', 'B.Ed');
```

### 3. Add Events
Add events through phpMyAdmin:
```sql
INSERT INTO events (title, event_date, event_time, location, description, status)
VALUES ('Sports Day', '2025-12-20', '10:00:00', 'School Field', 'Annual sports day', 'upcoming');
```

### 4. Upload Photos to Gallery
Add photos through phpMyAdmin:
```sql
INSERT INTO gallery (title, image_path, category, description)
VALUES ('Science Lab', 'imgs/lab.jpg', 'Facilities', 'Our state-of-the-art science lab');
```

---

## Features Included

✅ **Dynamic News** - Add, edit, delete news articles  
✅ **Admission Forms** - Automatically saves to database  
✅ **Staff Profiles** - Display all teachers with their details  
✅ **Event Calendar** - Track school events and activities  
✅ **Photo Gallery** - Organize and display photos by category  
✅ **Admin Panel** - Full content management system  
✅ **Responsive Design** - Works on mobile and desktop  
✅ **Swahili Language** - Complete Swahili translation  
✅ **Secure Authentication** - Password-protected admin area  

---

## Customization Tips

### Change Color Scheme
Edit colors in `includes/header.php` and `includes/footer.php`:
- Primary color: `#667eea` → change to your preferred color
- Accent color: `#FF6B6B` → change as needed

### Update Contact Information
Edit `includes/footer.php` with your school's actual:
- Address
- Phone numbers
- Email
- Operating hours

### Add More Admin Features
Follow the same pattern as existing pages to add:
- Student management page
- Subject management
- Settings page
- Analytics

---

## File Structure
```
alliy/
├── config/
│   └── db_config.php
├── includes/
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── dashboard.php
│   ├── news-manage.php
│   ├── news-add.php
│   ├── admissions-manage.php
│   ├── staff-manage.php
│   ├── events-manage.php
│   └── gallery-manage.php
├── css/
│   └── style.css
├── imgs/
├── js/
│   └── main.js
├── news.php
├── news-detail.php
├── admissions.php
├── staff.php
├── events.php
├── gallery.php
├── login.php
├── logout.php
├── index.html
└── database.sql
```

---

## Security Notes

1. **Change Admin Password** - Do this immediately after setup
2. **Backup Database** - Regularly export your database
3. **Use HTTPS** - When going live, use SSL certificate
4. **Validate Input** - All forms validate user input
5. **SQL Injection Protection** - All queries use prepared statements

---

## Troubleshooting

### News page shows nothing?
- Make sure you've added news articles through the admin panel
- Check if articles have status "published"

### Admission form not saving?
- Check if database connection is working
- Make sure admissions table exists
- Check MySQL is running

### Admin login not working?
- Verify the admin user exists in `admin_users` table
- Default username: `admin`, password: `admin123`
- Check session is enabled in PHP

---

**Setup Complete!** Your Aljumahtz School website is now fully functional with dynamic content management.

For any questions or customizations, refer to the included comments in each PHP file.
