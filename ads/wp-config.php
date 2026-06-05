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
define( 'DB_NAME', 'ads' );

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
define( 'AUTH_KEY',         '0zC0I4CG{VYDwnq`Q2b9:c(v$9c58j->=@-zS<WfEu$R[8!?mIt+JP;KeA<5#rK?' );
define( 'SECURE_AUTH_KEY',  'qn`Hi14=!-gEUYm!0)B?Nt-}p:5eFjYh;<e+ ry*I4_,$0U]_`hG#~[265UT}M,h' );
define( 'LOGGED_IN_KEY',    ']I3-~.a=kIgQhhCa-g&zE*(_rM1<,XIn=,#5`nFoVD|Au.n&aAMYFmshE#irq)66' );
define( 'NONCE_KEY',        'C!/m}ZI#960!Bm=|z[B7-3IZG.?z^p%Gxm+crAag|zAsd#1ES Ne%6R[x4ui/@EH' );
define( 'AUTH_SALT',        '4mAbYLhky;8TurpX$@dM0YM2d*[&(Q6q13ca^sTFw_USg XXN}F1{K*_L&;H(DuI' );
define( 'SECURE_AUTH_SALT', 'c/{<~0VO6q5G([^]6dahTnBGivORkl?0w~T<{qVb ,`1.3Fg3k+Vk::OM8)fsJBD' );
define( 'LOGGED_IN_SALT',   'G1?kk7;R%Go[LOZKxfPSrA`yyG(>G3u9R$*;5p,8;9#rFmOXQRv+B7I _lqy5&8j' );
define( 'NONCE_SALT',       'HK` B`iN,oTw(m<8Jnx`mN.-7k?& )z]O!O%;1*4)Q4?JaGirW#U<|CHw0{g_PqE' );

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
