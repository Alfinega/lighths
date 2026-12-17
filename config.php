<?php
/**
 * Light High School Seguku — Website configuration
 * -------------------------------------------------
 * Edit the values in this file after uploading the site to cPanel.
 * Nothing else needs to be installed or configured.
 *
 * For Gmail / Google Workspace:
 *   host      = smtp.gmail.com
 *   port      = 587
 *   secure    = tls
 *   username  = your full Gmail address
 *   password  = a 16-character Google "App Password" (NOT your normal password)
 *
 * For cPanel email accounts (e.g. info@yourdomain.com):
 *   host      = mail.yourdomain.com
 *   port      = 465
 *   secure    = ssl
 *   username  = your full email address
 *   password  = that email account's password
 */

return [
    'school_name'  => 'Light High School Seguku',
    'school_email' => 'lighthighschoolseguku@gmail.com', // receives applications & enquiries

    // --- SMTP settings (fill these in) --------------------------------
    'smtp' => [
        'host'       => '',            // e.g. 'smtp.gmail.com'
        'port'       => 587,           // 587 for TLS, 465 for SSL
        'secure'     => 'tls',         // 'tls', 'ssl' or '' (no encryption)
        'username'   => '',            // SMTP username / full email address
        'password'   => '',            // SMTP password / app password
        'from_email' => '',            // usually same as username
        'from_name'  => 'Light High School Seguku Website',
    ],

    // Send an automatic confirmation email to parents who provide an email address.
    'send_auto_reply' => true,

    // --- Admin dashboard (admin.php) ----------------------------------
    // Change this before going live! Used to log in at  /admin.php
    'admin_password' => 'change-this-password',

    // Maximum form submissions allowed per IP in 10 minutes.
    'rate_limit' => 8,
];
