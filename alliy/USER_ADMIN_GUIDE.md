# Aljumahtz School - User & Admin System Guide

## System Overview

The Aljumahtz School system consists of two separate account types:
1. **User Accounts** - For parents/students to register, submit applications, and manage their profiles
2. **Admin Accounts** - For school staff to manage content, applications, and user accounts

---

## User System (New Feature)

### User Registration
Users can create an account at: **`http://localhost/alliy/register.php`**

**Required Information:**
- First Name
- Last Name
- Email (must be unique)
- Username (must be unique)
- Phone (optional)
- Password (minimum 6 characters)

### User Login
Users can log in at: **`http://localhost/alliy/user/login.php`**

### User Dashboard (`http://localhost/alliy/user/dashboard.php`)
After login, users access their personal dashboard which shows:
- **Statistics:** Total applications, approved, pending
- **Application History:** All submitted admission applications with status
- **Quick Actions:** Link to submit new applications

### User Profile (`http://localhost/alliy/user/profile.php`)
Users can update their personal information:
- First Name
- Last Name
- Email
- Phone Number
- Username (read-only)
- Account creation date (read-only)

### User Settings (`http://localhost/alliy/user/settings.php`)
Users can:
- **Change Password** - Update their account password with current password verification
- **View Account Information** - Username, email, role, creation date, status
- **Security Information** - Details about password encryption and data protection
- **Support Links** - Access to help and contact pages

### User Logout (`http://localhost/alliy/user/logout.php`)
Destroys session and redirects to login page

---

## Admin System (Extended)

### Admin Login
Admin users log in at: **`http://localhost/alliy/admin/dashboard.php`**

Default credentials (if not changed):
- **Username:** `admin`
- **Password:** `admin123`

### Admin Dashboard
Shows system statistics:
- Total news articles
- Total admission applications
- Total staff members
- Total events
- New contact messages

### Admin Navigation

The admin sidebar includes:
1. **Dashboard** - Overview and statistics
2. **Watumiaji (Users)** - Manage user accounts ✨ NEW
3. **Matangazo (News)** - Manage news articles
4. **Usajili (Admissions)** - Review applications
5. **Walimu (Staff)** - Manage staff profiles
6. **Matukio (Events)** - Manage events
7. **Picha (Gallery)** - Manage photos
8. **Ujumbe (Messages)** - View contact submissions
9. **Mipango (Settings)** - Change admin password

---

## Admin - User Management (`admin/users-manage.php`)

### Features:
✓ View all registered users in a table
✓ Display user information:
  - Full name
  - Username
  - Email
  - Phone
  - Registration date
  - Account status

✓ User Statistics:
  - Total users
  - Active users
  - Inactive users

✓ User Actions:
  - **Toggle Status** - Activate/deactivate accounts (blue button)
  - **Delete User** - Permanently remove user account (red button with confirmation)

### User Status:
- **Active** - User can log in and use dashboard
- **Inactive** - User account is disabled, cannot log in

---

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL (bcrypt hashed),
    phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## Home Page Updates

The main home page (`index.html`) now includes:
- Navigation links to User Login and Registration
- Admin Dashboard link in navigation
- Quick access buttons for user actions
- Links to all main pages (news, events, staff, gallery, etc.)

---

## Security Features

1. **Password Hashing** - All passwords use bcrypt (PASSWORD_BCRYPT)
2. **Session Management** - Session-based authentication for both users and admins
3. **Prepared Statements** - SQL injection prevention
4. **Input Validation** - All user inputs are trimmed and validated
5. **Password Requirements** - Minimum 6 characters
6. **Account Status Control** - Admins can disable user accounts
7. **Access Control** - Session checks on all protected pages

---

## Access Control Flow

### User Access:
1. User visits `register.php` → Creates account
2. User logs in at `user/login.php` → Session created
3. Redirected to `user/dashboard.php` (protected)
4. Can access profile, settings, and logout
5. Logout destroys session

### Admin Access:
1. Admin logs in at `admin/dashboard.php` → Session created
2. Access to all admin pages
3. Can manage users, content, and settings
4. Settings page allows password change

### Protected Pages:
- `/user/dashboard.php` - Requires user session
- `/user/profile.php` - Requires user session
- `/user/settings.php` - Requires user session
- `/admin/*` - Requires admin session

---

## Navigation Links

### For Users:
- **Home:** `index.html`
- **Register:** `register.php`
- **Login:** `user/login.php`
- **Dashboard:** `user/dashboard.php`
- **Profile:** `user/profile.php`
- **Settings:** `user/settings.php`

### For Admins:
- **Admin Login:** `admin/dashboard.php`
- **Manage Users:** `admin/users-manage.php`
- **Other Admin Pages:** `admin/*/`

---

## Language

All pages are in **Swahili** with translations for:
- Form labels and buttons
- Navigation items
- Error and success messages
- Dashboard content
- User interface text

---

## Troubleshooting

### User Can't Register
- Check email is unique (not already registered)
- Check username is unique (not already taken)
- Verify password is at least 6 characters
- Check database connection in `config/db_config.php`

### User Can't Log In
- Verify account is active (not disabled by admin)
- Check username and password are correct
- Ensure `users` table exists in database (run `database/add_users_table.sql`)

### Admin Can't See Users
- Ensure `users` table is created in database
- Check that user accounts have been registered
- Verify admin is logged in

### Admin Can't Manage Users
- Check session is active
- Verify admin has permission to access admin panel
- Review error messages for specific issues

---

## Next Steps

1. **Create test user account** at `register.php`
2. **Log in with new account** at `user/login.php`
3. **Explore user dashboard** to see features
4. **Log in as admin** to manage users
5. **Test user management** page to activate/deactivate accounts

---

## Support

For issues or questions:
- Contact page: `contact.php`
- Admin settings: `admin/settings.php`
- User settings: `user/settings.php`

---

**Aljumahtz School System**
Version: 1.0 (with User & Admin Integration)
Language: Swahili/English
Updated: December 14, 2025
