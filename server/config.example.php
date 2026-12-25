<?php
/**
 * Settings for the Light High School Seguku forms and dashboard.
 * The real file lives OUTSIDE the website and outside Git, at ~/lighths-private/config.php.
 * server/bin/setup.sh creates it. Never put real passwords or tokens in this example.
 */
return [
    'school_name' => 'Light High School Seguku',
    'site_url'    => 'https://lighths.dev.alfinega.com',

    'db' => [
        'dsn'      => 'pgsql:host=/var/run/postgresql;dbname=alfiicyt_lighths',
        'user'     => 'alfiicyt_lighths',
        'password' => '',
    ],

    // 'sendmail' uses the hosting account's own mail server and needs no password.
    // 'smtp' uses the values below.
    'mail' => [
        'transport'   => 'sendmail',
        'from_email'  => 'dev.test@alfinega.com',
        'from_name'   => 'Light High School Seguku',
        'admin_email' => 'lighths@alfinega.com',
        'smtp_host'   => '', 'smtp_port' => 465, 'smtp_secure' => 'ssl',
        'smtp_user'   => '', 'smtp_password' => '',
    ],

    // WhatsApp Business Platform (Meta Cloud API). Left empty, WhatsApp is skipped and logged.
    'whatsapp' => [
        'token'              => '',
        'phone_number_id'    => '',
        'admin_number'       => '',
        'template_applicant' => 'lhs_application_received',
        'template_admin'     => 'lhs_new_application',
        'language'           => 'en',
        'api_base'           => 'https://graph.facebook.com/v23.0',
    ],

    'rate_limit' => 8, // form submissions per visitor in 10 minutes
];
