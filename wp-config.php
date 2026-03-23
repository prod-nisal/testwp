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
define( 'DB_NAME', 'testwp' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'UjSxlIBhfmSHqLeh' );

/** Database hostname */
define( 'DB_HOST', 'devkinsta_db' );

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
define( 'AUTH_KEY',          'N>R#y(G1mf9lI%$uYOgb_hT&c:HpMiO2$Mb=vKd6(#zV:#U> ]Z.:UU1OSYn:a?b' );
define( 'SECURE_AUTH_KEY',   'BzBNH9/<ZxEYu2L@bt<c^~UZ ~%#v9^.7Q=)%zNNA;Q1,gEFJC<kw2V-T489^T]g' );
define( 'LOGGED_IN_KEY',     'T,8_Go)-<bqSH]rxDH>REyH9<7yX!t|O_Z3MJIZGTb9jjRJ,:nS<,qCK`CZ;I5x4' );
define( 'NONCE_KEY',         '0!JC*Gx= 26RSf2z[adgo#]lK|Ez%Sb_fpdH+j[FfHS>Wono:(dV<k+XwMk,R/k3' );
define( 'AUTH_SALT',         'Jj<`>{DY#0ol;yh.`l<l/SzX;Ln8$5x2oUVTawQiw!}U+T=1]>*|~ubYh,X=ofcn' );
define( 'SECURE_AUTH_SALT',  '8i>CJApQwMW,1 xb+n;RNGwY w*4l3+t^}-51rst8uol]<rgVdGS4O1rwC}>.WIe' );
define( 'LOGGED_IN_SALT',    'XAOediP~7 =>y+c,WbK7Hn_cN|{?S:+r@#U &^vU+XB7 {8^$[LA)3UR7Z!WhU~f' );
define( 'NONCE_SALT',        '}Wz*)1JbAjqc)<7LpV)XLP1uq*Ef/;eT0Iad%j*Djz2~R#HUmEICbN(y(i9cy(pR' );
define( 'WP_CACHE_KEY_SALT', '=P=0NO@=_vx+^#cl9Hew8Y9joN%`i/gMXx/22Q,wYm#coB>;Sp9<A}@A+iKJJ_GH' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
