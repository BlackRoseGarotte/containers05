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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'BqRD1x3Y.[xTq5Lg!;B`AN,|S<r6/ys<[X.Kmg}db0}^H8MxP~bGoTxNom}p8BnM' );
define( 'SECURE_AUTH_KEY',  'b2_^Sva)Cd~TZ  /1j|(.1o_^]EW;NW]Cu{8oa#.[M#G;i|)CJ^g68U0UcuEJ,%R' );
define( 'LOGGED_IN_KEY',    'kH+G#:j`Msm8qDwzf#nfljOgaP?-7s~1HH-uL)2^L;HZ{3g@b#t>b%$|VjcBI9uw' );
define( 'NONCE_KEY',        'HqTER6eX6Moo0ZdjB:IFnUc[P>J5o{G$i]PBf-U~YHw19!J@<Z|#o[C=y5Kt:EFm' );
define( 'AUTH_SALT',        '?btu-FTg%3Ey`18bYiM65?g`oC[8}>vK>hQVB(~-0Ru$M~epHq[D4$uDUBU}LRl9' );
define( 'SECURE_AUTH_SALT', 'tsQCk5z1*k$OXNFLtkFJ?iVMV4SC5ombg,mODQU:WkGmWwJ1nMmz6!o(WCpT(Q0U' );
define( 'LOGGED_IN_SALT',   'VxtJh6wFXPsahCE0LewZ>@OkXX]j82g7z+OH+baLN*t?s<5.r^:u8 mfX4#D9)dT' );
define( 'NONCE_SALT',       '!,I{;tZ8Lw7+-x)23$([@,4d4e!Ml,v!4_, Vd!,5){naOT4e<fVZHYh<Y6:/6Zw' );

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