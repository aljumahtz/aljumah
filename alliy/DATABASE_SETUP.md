# Database Setup Guide - Aljumahtz School Website

## Quick Start Instructions

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

### Step 2: Create the Database

**Option A: Using phpMyAdmin (GUI)**
1. Open your browser and go to `http://localhost/phpmyadmin`
2. Click on "Import" tab
3. Choose the file: `database.sql`
4. Click "Go" to import

**Option B: Using MySQL Command Line**
1. Open Command Prompt and navigate to: `C:\xampp\mysql\bin`
2. Run: `mysql -u root -p` (press Enter when prompted for password)
3. Copy the entire contents of `database.sql`
4. Paste it into the MySQL command prompt
5. Press Enter to execute

**Option C: Using MySQL Workbench**
1. Open MySQL Workbench
2. Create new connection to localhost
3. Open `database.sql` file
4. Execute the script

### Step 3: Verify Database Creation
```sql
-- Run this to verify
USE aljumahtz_school;
SHOW TABLES;
```

You should see these tables:
- news
- admissions
- staff
- students
- subjects
- gallery
- contact_messages
- events
- admin_users

## Database Structure Overview

### Tables Created

#### 1. **news** - For announcements and news posts
- Stores news articles with dates, authors, and publish status
- Supports drafts and archiving

#### 2. **admissions** - For student applications
- Captures admission form data
- Tracks application status (pending, approved, rejected)

#### 3. **staff** - For teacher/staff information
- Stores staff profiles, qualifications, and positions
- Supports staff status tracking

#### 4. **students** - For enrolled students
- Links to admissions table
- Tracks student status and enrollment numbers

#### 5. **subjects** - For course information
- Lists all subjects offered
- Organized by grade level

#### 6. **gallery** - For photo management
- Stores image paths and metadata
- Organized by categories and events

#### 7. **contact_messages** - For contact form submissions
- Stores visitor messages from contact form
- Tracks message status

#### 8. **events** - For school events
- Calendar of upcoming school events
- Tracks event status (upcoming, ongoing, completed)

#### 9. **admin_users** - For admin panel access
- User accounts for content management
- Different roles: admin, editor, moderator

## Default Admin Credentials

**Username:** admin  
**Password:** admin123

⚠️ **IMPORTANT:** Change these credentials immediately after first login for security!

## To Update Admin Password

1. Use phpMyAdmin or a password hashing tool
2. Generate a bcrypt hash of your new password
3. Update the password field in the `admin_users` table

**Bcrypt Password Generator:** https://www.bcrypt-generator.com/

## Sample Data

The script includes 3 sample news articles that you can delete after setup.

## Next Steps

1. Create PHP files to display data from these tables
2. Create an admin panel to manage content
3. Update your HTML forms to submit data to the database
4. Create PHP pages for:
   - News/Announcements display
   - Admission form processing
   - Staff directory
   - Event calendar
   - Photo gallery

## Example PHP Code

### Connect to Database
```php
<?php
include 'config/db_config.php';

// Fetch news
$sql = "SELECT * FROM news WHERE status = 'published' ORDER BY date_posted DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "Title: " . $row['title'] . "<br>";
    echo "Date: " . $row['date_posted'] . "<br>";
}
?>
```

### Insert Admission Data
```php
<?php
include 'config/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO admissions (first_name, last_name, email, phone, grade, class_level, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $grade, $class_level);
    
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $grade = $_POST['grade'];
    $class_level = $_POST['class_level'];
    
    if ($stmt->execute()) {
        echo "Application submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
```

## Support Notes

- Database uses UTF-8 encoding to support Swahili characters
- All timestamps are automatically managed
- Foreign keys are set to cascade for data integrity
- Indexes are created for better performance on large datasets

## Troubleshooting

**Error: "Access denied for user 'root'@'localhost'**
- Check if MySQL is running
- Verify username and password in `db_config.php`
- XAMPP default has empty password for root

**Error: "Database doesn't exist"**
- Make sure you imported the database.sql file
- Check phpMyAdmin to see if tables were created

**Error: "Table doesn't exist"**
- The database.sql file may not have been fully executed
- Try importing the SQL file again through phpMyAdmin

---

**Created:** December 2025  
**For:** Aljumahtz English Medium Pre-Primary and Secondary School
