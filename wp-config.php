<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '%&v|VM_QrfR:QdjV|43w,/BdaPJkT!?P QZw8XxwKv}f3f}?l7~|-r+)(S~zv1hR' );
define( 'SECURE_AUTH_KEY',   'j?Sm7_qE;0@}B!z[`DQW3B3]:OZ.NK>.:Ui{ggVw|I/9vQQ:)({CX7(pcV}I},,Q' );
define( 'LOGGED_IN_KEY',     'ls-?I/vFd5z>}T#ehl!a<+;}p|!{j0u9oMZ+x4vxQ,rbaq11Lx95pvI3f3iG-P$E' );
define( 'NONCE_KEY',         '^4|So]YJu c=OiBLeI{=UA~y=m:)QS0=mb+5*J:jA}*bj[%.W?qh.&]3H.Z7<xRA' );
define( 'AUTH_SALT',         'Zm(V?k<3tHJ_Fzsn6yGk!_O<Y Yz]>%r&;={I6LJCL1h*fZ|y+kzRAe.hU]b5<P|' );
define( 'SECURE_AUTH_SALT',  'P%qpSy$?AU/TpK|O4Dygr|noUsE={OsY<liIfY^GAZu,c;A1j.Gq #^YE:N^|[>I' );
define( 'LOGGED_IN_SALT',    'oiz=U/SO H=4H^ual_[&U!YUqD5J!cvLdIykmk5QvPkdMR-#X7&f4dfpDAPXm?Y{' );
define( 'NONCE_SALT',        'Rms<Or>!8G0{tJ,qyAMuh[AY&#AoC*~BeZ8&pjW^qyweP>lxL3mnt;xF[Wy=6/I$' );
define( 'WP_CACHE_KEY_SALT', 'CX8rul{C3Uk7VO5N#:45f>6b*7=:zD%sU,-vYvL4DameYLz_D,zl(f2|$/dossQi' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
