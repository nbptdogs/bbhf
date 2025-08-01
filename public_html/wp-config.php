<?php
/**
 * The base configurations of the WordPress.
 *
 * This file has the following configurations: MySQL settings, Table Prefix,
 * Secret Keys, WordPress Language, and ABSPATH. You can find more information
 * by visiting {@link http://codex.wordpress.org/Editing_wp-config.php Editing
 * wp-config.php} Codex page. You can get the MySQL settings from your web host.
 *
 * This file is used by the wp-config.php creation script during the
 * installation. You don't have to use the web site, you can just copy this file
 * to "wp-config.php" and fill in the values.
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'wrd_lmca5cmd51');

/** MySQL database username */
define('DB_USER', 'wrdmgUD3p7l');

/** MySQL database password */
define('DB_PASSWORD', 'UVdBMs3z8m');

/** MySQL hostname */
define('DB_HOST', 'austinfarm.ipowermysql.com');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'ZbiRlmLf4EwCFnfQGW7wUefE2RngNH7gP0NjHjl0LNpGFCGXVRDI5LjfwMjuzmNY');
define('SECURE_AUTH_KEY',  'YTe3txvJo95pj5E9dAgYf7JJdppms5cwV1sx7NIfvYO3QFtEKjD1B1YODGZn4EJ8');
define('LOGGED_IN_KEY',    'K4fUcSCC4H3LWZ3jPqjAcLuFCWUL2TURQ7hcphAcghhdCdOYHPKefXkVAbjbZ3B4');
define('NONCE_KEY',        'K2gqymke90u9AxanmLXBFEo6G4TPd2CgSln937IbhSDb8jdPbRIisM1sLqbZu24P');
define('AUTH_SALT',        'HMfRzDBBqPZdADPzR1xEyOSoSt0rnCrgxUR4iI3npYk3F6E0mhxjVTsYYTatYH52');
define('SECURE_AUTH_SALT', 'PWZbGSprzS5m8Eayy4YQibJV1FYfaoXgly5vuVykhLBIUCecHGW1pSmBxNW7ekAI');
define('LOGGED_IN_SALT',   'yLbjy8N8YeAYk8Ta0wCJTkNzxwY7KITFFr5wByP1I6yEzR7xZLMTncwG7hdDFEZG');
define('NONCE_SALT',       'vt0JNAEMuAFp1wpfbcX5bjSqudpY5wdlu8uySnhPXFmwuEdTuKklprbcRWAw5ibZ');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * WordPress Localized Language, defaults to English.
 *
 * Change this to localize WordPress. A corresponding MO file for the chosen
 * language must be installed to wp-content/languages. For example, install
 * de_DE.mo to wp-content/languages and set WPLANG to 'de_DE' to enable German
 * language support.
 */
define('WPLANG', '');

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
