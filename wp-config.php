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
define( 'AUTH_KEY',          '6,}OIus;2AH%X;x _O!nMXjEUO_KVw7A|k]@O<HzDB=ngH.h;13Pic`zeh?k2={b' );
define( 'SECURE_AUTH_KEY',   '1|JBcQ!fCT7atW|h1L~prgj``?z)qy}3cb(2?=*/)+_(//H]4<{0]+>$~rWw/{YV' );
define( 'LOGGED_IN_KEY',     '~GZVL{cZ!{pYjngdAwn!Yp.c%Zb0:=8)rhUU O-(;Cf?*Bxbj~7Oz]rz1hQiwgQe' );
define( 'NONCE_KEY',         'b$]pCOr|#,z<kejF8c9`!LC$S(Q67pJfW;iwCtZHD:>+`Fh/m[IMFY!w~I=J!7L<' );
define( 'AUTH_SALT',         'v]wNb?Ikt:h=X!ij #fM~F}<`b(e: 2Y)<n5J rb0Pj4*-/3N(hMwx(9trv{9x}W' );
define( 'SECURE_AUTH_SALT',  'Fl++8yJJZUWh>o{zie5Bc[?BH/!!u5t#!L`D})2gu=E)*S3h__M`)KK.kH-B2-VZ' );
define( 'LOGGED_IN_SALT',    'Pu^EX7}qMuD=W#o=57N[7On(hZ3IF;>!lT2#g) 5A^ T5zgv(t kb<T<*;UhaTQ8' );
define( 'NONCE_SALT',        'z/q9(8>2HvK7:ix$:A.&A_%lt$@^D-@}Ii%gd19zp>}fn47x YRWPN89;NFu+;jH' );
define( 'WP_CACHE_KEY_SALT', 'lHKBa#otsD}!F_Z^>W.*1|/M0rGp:N~tKsEFy[iFM{d|^o;c&<.]pubR7AIG|690' );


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
