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
define( 'DB_NAME', 'cpidiario' );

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
define( 'AUTH_KEY',         '9KKX,zwSkIqZ/)D8[e|y*AN 39:^@Xvd*da,8nfF#>Qzs@A~I3|uQ!x7sZ(=_)cz' );
define( 'SECURE_AUTH_KEY',  'MF,Pyvkw3[C]{fX9s.X IcK.[O1`5X0umwVLX|?LuWN-|prcD_O}95RfohbV(i!m' );
define( 'LOGGED_IN_KEY',    's4/mmIONo]k^1|_SK>$rFzD5LFhpQ~FSHw5|F`kZ,%5H/e9eSU3)a_yA,R<,>asV' );
define( 'NONCE_KEY',        'Q3E@_!8RXt,KNIphq;8 |oFtlKvkgrn!)TX:9{8`ENL+54XfdOMYt{cQqm?)T ZZ' );
define( 'AUTH_SALT',        '.:g1/KRIMV&;,v]K0C=q!~J)f?3yTbJ8e0a;K%hnuH.,,2[>gSdax;+}+~x$ 2x7' );
define( 'SECURE_AUTH_SALT', 'j=z.a rEt%?p`%]blN6 uVB3!C+>D3e=*%#;dVyPS<3JY^VGZrrU@m[RLcopH_KK' );
define( 'LOGGED_IN_SALT',   'k}YCBxs+=,M[{Ux+u%3S4zCb2t[{U3U8M)o[6vNlw<Eepv89g:.)];;WWM((~5yl' );
define( 'NONCE_SALT',       'n`=5u*;[?dkeG4&&/Xct~{8ySX)ICMR5L6ij|`z<:]Wd!F<aAjb?&>zO6ui_9uW.' );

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
$table_prefix = 'cpi_';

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
