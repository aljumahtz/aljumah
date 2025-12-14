<?php
/**
 * NETWORK & MULTI-DEVICE CONFIGURATION
 * 
 * This file allows your system to run on:
 * ✓ Same machine (localhost)
 * ✓ Other machines on same network
 * ✓ Cloud servers
 * ✓ Different locations
 */

// ============================================
// 1. FOR SAME MACHINE (Default)
// ============================================
// Just visit: http://localhost/alliy
// Everything works automatically!

// ============================================
// 2. FOR OTHER DEVICES ON SAME NETWORK
// ============================================
/*
Example: You have XAMPP running on PC with IP: 192.168.1.100

On another device (phone, tablet, another PC):
- Visit: http://192.168.1.100/alliy
- Everything works automatically!

Find your IP:
Windows: Open CMD → Type: ipconfig → Look for "IPv4 Address"
Mac/Linux: Open Terminal → Type: ifconfig → Look for "inet"
*/

// ============================================
// 3. FOR CLOUD/REMOTE SERVER
// ============================================
/*
If hosting on a server (like AWS, Heroku, DigitalOcean):

Environment variables to set on your server:
- DB_HOST=your-database-server-ip
- DB_USER=your-db-user
- DB_PASSWORD=your-db-password
- DB_NAME=your-db-name

These are read automatically in config/environment.php
*/

// ============================================
// 4. CONNECTING FROM DIFFERENT DEVICES
// ============================================

$instructions = array(
    'local' => array(
        'name' => 'Same Machine',
        'url' => 'http://localhost/alliy',
        'description' => 'When using the same computer'
    ),
    'network' => array(
        'name' => 'Local Network',
        'url' => 'http://[YOUR_IP]/alliy',
        'description' => 'When on same WiFi/Network',
        'example' => 'http://192.168.1.100/alliy'
    ),
    'cloud' => array(
        'name' => 'Cloud Server',
        'url' => 'http://your-domain.com/alliy',
        'description' => 'When hosted on cloud',
        'setup' => 'Set environment variables on server'
    )
);

// ============================================
// 5. FIREWALL & ROUTER SETUP
// ============================================
/*
For devices on different networks to access:

1. Configure your router:
   - Port forward port 80 (HTTP) to your server IP
   - Port forward port 443 (HTTPS) if using SSL

2. Get your external IP:
   - Visit: https://www.whatismyipaddress.com/
   - Use format: http://[YOUR_EXTERNAL_IP]/alliy

3. Security note:
   - This is NOT recommended for production
   - Use HTTPS and proper authentication
   - Consider using a VPN for secure access
*/

// ============================================
// 6. TROUBLESHOOTING MULTI-DEVICE ACCESS
// ============================================

$troubleshooting = array(
    'Cannot access from other device' => array(
        'Check 1' => 'Make sure both devices on same network',
        'Check 2' => 'Firewall not blocking port 80',
        'Check 3' => 'Your PC has Apache running (XAMPP Control Panel → Start Apache)',
        'Solution' => 'From CMD: ipconfig → Use IPv4 Address as your IP'
    ),
    'Database connection fails from network' => array(
        'Issue' => 'MySQL might not accept remote connections',
        'Solution' => 'Edit MySQL config or use localhost bridge',
        'Note' => 'Default XAMPP setup: DB must be on same machine'
    ),
    'Pages load but database is empty' => array(
        'Check' => 'Database exists on the main server',
        'Run' => 'setup-database.php on the main server first'
    )
);

?>
