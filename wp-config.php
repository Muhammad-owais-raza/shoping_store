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
define( 'DB_NAME', 'shoping_store' );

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
define( 'AUTH_KEY',         'X/8#aI9a7|(7D> [bLHF#9_m<~3i!6s4oRJLzn|6}v+PyyoC!*1S<cW&xh)(]$:r' );
define( 'SECURE_AUTH_KEY',  'dE$oYB&i!u3=jJ[%e7olT!)l,qWoJ&]Yw1hbbq+i`qDGUbc-cvsW{qh0-<mivV8f' );
define( 'LOGGED_IN_KEY',    '/W+Ck%Cbh4.}o}I~_-r78NcXN=I1U>]4H2FYAukEIPc=wf[g4fM=lZxF+SuMMUx.' );
define( 'NONCE_KEY',        'QZf(-Wv3Aan}-GU?3i]>az]d$-r8kYZiu>%&{%0|?zQ{NZz0eLQk&Vd>pl%Slfh;' );
define( 'AUTH_SALT',        'w!|2I*yR7A;`D?pf~e30TOi,>x]-B]IDv#!ehy1x2&.$XMPzEmI=uWg@.K67<}>o' );
define( 'SECURE_AUTH_SALT', 'hqIdS)ya @!fexdM|.|&J`-z){f#Cj-NLaZBzgX~b5>$!oaB}*+JX(<6}lWlGQ^5' );
define( 'LOGGED_IN_SALT',   '!]#Gb:wLM%QHQ_9(eEBRzwMmQ]MsCT|g?M,zVosQ:P_~8{m` R+PA(qkMAjw0t,y' );
define( 'NONCE_SALT',       '@zIuqS3jA{LsN]n:V(VFDc~qI#Yq&3Y2: Kr F#ndyfXhyV-RQxEym.lLCCug;oY' );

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
