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
define( 'DB_NAME', 'WP_ADMIN' );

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
define( 'AUTH_KEY',         'h|G3d=.vNYO&+^/Voz5T^Tkm)E$I~OjN7Y^n[qyt61((/mwUW{LGKCXD=U+2Unx%' );
define( 'SECURE_AUTH_KEY',  'S^Vj.3V{I_<*E`!^TPbc|t2}Rg.oq<NO3=gj@iVEhZ]13e?]gyv9F4(*ZzIag4.l' );
define( 'LOGGED_IN_KEY',    'g?px|D;6Pmvayw&QR,JsV)8L{C@*L{jycuaWl&b-O;,sT5X:?Lur&0?%c[J nJBK' );
define( 'NONCE_KEY',        'E`E^hw%y:sTmxA0[tc^?PW@cw+{N-]MXx R_AS pnIp9FZQ+QKQjCR4p;{89<u3-' );
define( 'AUTH_SALT',        'm*/&kNb5|^pha5S]ci5)lql9UC|CZ)!1siV QiF&y2?hi1 ?qQ-J_0!{hi^2%-MM' );
define( 'SECURE_AUTH_SALT', '`-B Wk}~G-&.56n(MTZd./L_!$0S.Pv(;U+tHag}Sh;P=OV:QzME=0nWk4Ya]$nt' );
define( 'LOGGED_IN_SALT',   'm5).n=805TL`uC:A;j1rx5*)Rw7XHj=)SONE5|9%W&@Ovm5^PFCDua([hrmqLF*|' );
define( 'NONCE_SALT',       'O2uEc~GNmj!>z!Dlj#}}?b`U19mM_[R`,fcC{Fq9A-[1-5g88@,/<pM6K@<Qc<}o' );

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
// define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
define('FS_METHOD', 'direct');

define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);