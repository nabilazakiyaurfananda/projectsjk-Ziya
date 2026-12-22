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
define( 'DB_NAME', 'appdb' );

/** Database username */
define( 'DB_USER', 'appuser' );

/** Database password */
define( 'DB_PASSWORD', 'secret123' );

/** Database hostname */
define( 'DB_HOST', 'dbserver' );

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
define( 'AUTH_KEY',         ' 3)+i1+~5YJ>1@jY}(=A+1am+1i#Moe7C/cm 9ZCwP^~&!5;@>Ud?n95Sr=8c9dB' );
define( 'SECURE_AUTH_KEY',  '}Q)tmKXFy2Ifpd:9pq3>C6w-md|,e,wp.FML>BxrbJ/*nH$]sM.ET<,wh3~jtIs4' );
define( 'LOGGED_IN_KEY',    'wn|G}!.r5Uo{jie]z86/cHs{jq5Z_ox!x~F:Y(&@~hsM@q>5R-v]#5l@$u+bv[:X' );
define( 'NONCE_KEY',        'ah`b6_m.7;W$wt4Btz}UM[,:L%1WHv]>|ZEnk+4s&|7(P.71 cJ|mVKbH88#g zj' );
define( 'AUTH_SALT',        'kUaQ>/I.lDY&W+[#hhRM^17f+b{:-GJ*j{aJw{Yl^1DU`vrh2qMRiz=vk}/Z@svy' );
define( 'SECURE_AUTH_SALT', ';`EmjgXge_4h4M4EwtUv!`upQ3><k}R[7$>]MDs- 8Q j:XAmR%4_)f!86dDo7O5' );
define( 'LOGGED_IN_SALT',   '^SzV AA*Fo=L|XMip9W#yw.VEeM^s3W>_/M^9l28Xxz}n~6@l>lmMd?78[I,3]C_' );
define( 'NONCE_SALT',       'Lq^b %1OFxrl_7z`(Iq$6r/}T@pdbH1{hZ,}<FSpD.d?gg./<mv[ TMf3=eH!/LT' );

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
