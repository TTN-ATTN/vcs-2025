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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'REDACTED' );

/** Database hostname */
define( 'DB_HOST', 'wp_service_1_db' );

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
define( 'AUTH_KEY',          '?7D_hZRaU7#qc!bO++sF+:l!r.:bw{ztx@Em.MGNG1%I|j]rG3oxo7gZ*ShvyI<9' );
define( 'SECURE_AUTH_KEY',   'o;Pz`#u-i2zmb_`?Srq`kdw;5lE(0RZ3ajbhmO|lhhnCec]e&!hp`8F`T2k7(tc[' );
define( 'LOGGED_IN_KEY',     'WYt5z:ukFBM~zniZ<DIeYk-uqQ.4 `6Zn>`0,bOD[n=)O^E/q`ugBeNbysi;opr!' );
define( 'NONCE_KEY',         'f 2,,tsYlP@.z37hA=Y-8J|N%_{uvD*@=]Fd,<[gG^Gng( P5.X[lpQE#1EHD_[t' );
define( 'AUTH_SALT',         'M!#}i1L*{aS1}e_`VgsryUdD<sm2FH`{!ciOE~cE1p}R8l]a)x[.kJ5(VPp =5P(' );
define( 'SECURE_AUTH_SALT',  'e.Z#jdRl!f9n[ZxhxW=L[/jgi`3spR=t4G~l5T8:=x/6p3|-Xlv!TK1?B)Y}SA_5' );
define( 'LOGGED_IN_SALT',    'xWDFCxrJb%45]cf>2@HVOD<ZZWbMij%.aL2GkM{Do4c:0yD!,{!NbcL+)cE{U5(;' );
define( 'NONCE_SALT',        '|Zd!3i$AdS4{TAF93f+@:jm hizG;etK|;]k:&.=./kT}7y21vK4|@Pia<aw+WpG' );
define( 'WP_CACHE_KEY_SALT', '>JJx;N$U?/AbP8Wb]Uct= W%pQ#bOo}f|cCcQ>vX,Q[{C!R,Ev=O<L=1X[(lcPkw' );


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
