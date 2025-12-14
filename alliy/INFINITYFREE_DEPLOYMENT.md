# 🚀 InfinityFree Deployment Guide
# Aljumahtz School System

## Step-by-Step Deployment to InfinityFree

### Prerequisites
- InfinityFree account (free hosting)
- FTP client (FileZilla, WinSCP, or similar)
- Database backup

### Step 1: Create InfinityFree Account

1. Visit: https://www.infinityfree.com/
2. Sign up for a FREE account
3. Activate your account via email
4. Access control panel

### Step 2: Database Setup

**In InfinityFree Control Panel:**

1. Navigate to: **MySQL Databases**
2. Create new database:
   - Database name: `if12345_aljumahtz` (replace 12345 with your ID)
   - Username: `if12345_user` (will be auto-created)
   - Password: Set a strong password
   - Confirm

3. Note down:
   ```
   Host: localhost
   Database: if12345_aljumahtz
   Username: if12345_user
   Password: [your password]
   ```

### Step 3: Import Database

1. In Control Panel, go to: **phpMyAdmin**
2. Select your database: `if12345_aljumahtz`
3. Click: **Import** tab
4. Upload: `setup-database.sql` (export from localhost MySQL)
5. Click: **Go**

**To export from localhost:**
```
1. Open localhost phpMyAdmin
2. Select: aljumahtz_school database
3. Click: Export → SQL → Go
4. Save as: setup-database.sql
```

### Step 4: Upload Files via FTP

**FTP Credentials (from InfinityFree Control Panel):**
```
FTP Hostname: ftpXX.infinityfree.com (shown in panel)
FTP Username: if12345_user (shown in panel)
FTP Password: (shown in panel)
FTP Port: 21
```

**Using FileZilla (Recommended):**

1. Download FileZilla: https://filezilla-project.org/
2. Enter FTP credentials in top bar:
   - Host: ftpXX.infinityfree.com
   - Username: if12345_user
   - Password: [from panel]
   - Port: 21
3. Click: **Quickconnect**
4. Navigate to: `/htdocs/` folder
5. Upload all files from `/alliy/` folder to `/htdocs/`
   - Keep the folder structure exactly
   - Include all directories: admin, user, config, css, js, imgs, includes, form

### Step 5: Update Configuration

**Edit via FTP or File Manager:**

Open: `/config/environment.php`

Update line to use InfinityFree database:
```php
$db_config = array(
    'host' => 'localhost',
    'user' => 'if12345_user',           // YOUR InfinityFree DB user
    'password' => 'your_password',       // YOUR InfinityFree DB password
    'database' => 'if12345_aljumahtz',  // YOUR InfinityFree database name
    'charset' => 'utf8mb4'
);
```

### Step 6: Verify Deployment

1. Get your domain: `yourusername.infinityfree.net`
2. Visit in browser: `https://yourusername.infinityfree.net/`
3. Should see: Aljumahtz School homepage
4. Test pages:
   - ✓ Register: `/register.php`
   - ✓ Login: `/user/login.php`
   - ✓ Admin: `/login.php`

### Step 7: Update Base URLs

The system auto-detects URLs, but if needed:

Edit: `/config/environment.php`

Add after line 5:
```php
// For InfinityFree, override domain if auto-detect fails
define('INFINITYFREE_DOMAIN', 'yourusername.infinityfree.net');
```

### Common InfinityFree Limits

- Storage: 5 GB
- Bandwidth: Unlimited
- MySQL databases: 1
- Email accounts: 1
- FTP accounts: 1
- File upload limit: 100 MB

### Troubleshooting

**❌ "Error connecting to database"**
- Verify credentials in `config/environment.php`
- Check database name format: `if12345_name` (not `aljumahtz_school`)
- Ensure MySQL database created in panel

**❌ "404 Page not found"**
- Verify files uploaded to `/htdocs/`
- Check folder structure preserved
- Try accessing: `index.html` directly

**❌ "Upload timeout"**
- Use small batches of files (50 files max)
- Or compress and extract on server

**❌ "Database not imported"**
- Check phpMyAdmin shows tables
- If empty, re-import SQL file
- Verify correct database selected

### File Structure on InfinityFree

```
/htdocs/
├── index.html
├── register.php
├── login.php
├── admissions.php
├── news.php
├── staff.php
├── events.php
├── gallery.php
├── contact.php
├── config/
│   ├── db_config.php (UPDATED)
│   └── environment.php
├── user/
│   ├── login.php
│   ├── dashboard.php
│   ├── profile.php
│   ├── settings.php
│   └── logout.php
├── admin/
│   ├── dashboard.php
│   ├── users-manage.php
│   ├── news-manage.php
│   ├── news-add.php
│   ├── news-edit.php
│   ├── admissions-manage.php
│   ├── staff-manage.php
│   └── [other admin files]
├── css/
│   └── style.css
├── js/
│   └── main.js
├── imgs/
│   └── [images]
├── includes/
│   └── [shared files]
└── form/
    └── [form files]
```

### Creating Admin Account

After deployment:

1. Connect via phpMyAdmin
2. In `admin_users` table, add:
   ```
   id: (auto)
   username: admin
   password: [bcrypt hash of your password]
   first_name: Administrator
   status: active
   ```

Or run setup script:
1. Visit: `https://yourusername.infinityfree.net/setup-test-users.php`
2. Creates test admin: admin/admin123

### Backup & Recovery

**Regular Backups:**

1. Database: phpMyAdmin → Export monthly
2. Files: Download via FTP monthly
3. Store securely

### Upgrade to Premium

If you need more resources:
- InfinityFree has no premium tier
- Consider: Hostinger, Bluehost, or SiteGround

### Next Steps

1. ✅ Set up FTP
2. ✅ Create database
3. ✅ Import SQL
4. ✅ Upload files
5. ✅ Update config
6. ✅ Test pages
7. ✅ Create admin account
8. ✅ Invite users!

### Support

InfinityFree: https://infinityfree.net/support
