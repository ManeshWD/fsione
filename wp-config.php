<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'fsione-test' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'iv%2|K $_nHHFOn~zY^A: ?<gRaI3+),6h-A.GSqiO8vo)r6>.||~#m.vIF6wTGu' );
define( 'SECURE_AUTH_KEY',  'HU2Gw!7U#/d91)myc]qB9:3V(;v7k<p;}~W<$4WA&iNVu{>6c2!SGv~|7|L6tc07' );
define( 'LOGGED_IN_KEY',    'c{tEY=V(>imtC%mFN{6|z%7R&f] 1m5;OlRT$5e,+2@#/O=_Rx_Cmg1=wLr5=22d' );
define( 'NONCE_KEY',        'g~,X6E__45 ^#B,dKw`B7evCVNumbS Oe`W)1(7[FH:Eg?`aD<`b+Z|N:Z1l>Sfh' );
define( 'AUTH_SALT',        'q0>Fb53i^.xbFF)0aR}4>u(jy3[%$-^(P2((ibVN{WvL/$RSx|ljp!H#Z:Q=U>yT' );
define( 'SECURE_AUTH_SALT', '?nvPiYd~jYgY)9x$pk4)B?(A6eOWwTv+5c,)j(%lAsS/{*vcx5j}Z6kkT{{(1z$c' );
define( 'LOGGED_IN_SALT',   'ePJLa !KsDaUt;E*^-P8OsZ&|Z`k!FznEBVkrq?_tfx1%%|qNHku]HOv9#QsQ:u0' );
define( 'NONCE_SALT',       'qA R]G|;3%q#B/uU(Wt3fGUz~S/1-07):`+JLEp5Pw2~#aDi3pT=t%K+gjE/V)nx' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
