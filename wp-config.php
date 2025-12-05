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
define( 'DB_NAME', 'woocommerce_custom' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',          '4h@0y36!#N]3gf~joouG*XCLBRtGR~gsT!Ex2Hn,WxG#5^0;P+=EP<-_}THf+WL;' );
define( 'SECURE_AUTH_KEY',   '$&x;c@ v5vbg5KG#v(7P*/6$A$5-P`}dpj%+K70 sIRaeC{9)2F}Q5|blbr7-.@C' );
define( 'LOGGED_IN_KEY',     'UNu7%+^~!zEnnf7F9~AYx: y[:e<XH1->s6<Zm-a^mK[~CEb<HaW>fwyhC}&/D_;' );
define( 'NONCE_KEY',         'dUUmgWM)^;-OCp|WSX/$};.J7{.h%Ns#@+F&{+Kel}(0wzW;o11ar^v54&FPFAKr' );
define( 'AUTH_SALT',         ')L#M7iW+?(t.J.~6Sjg(YYY<VY2qz&A6#|=q)Mzd77>|aGO| ms8_LYOVL n`-+t' );
define( 'SECURE_AUTH_SALT',  'Xk^nn}Uih?Q;^{@zpAF*LCQglXGs2?{>Eq+7i.5&5ft{Da^Fo e|,vqu0L7e XmA' );
define( 'LOGGED_IN_SALT',    '/Nn!-T=wXXT4g;(6/l5V5EM6jGE[%bcOffzEAZ6 Kax/;w[#?:IQ6h7EqISIJ]jc' );
define( 'NONCE_SALT',        ';@j?3AB:nSv)TBfCs~mfYP0:M:O&nUjRBj~Fu$od$0tw @:7-$S9>*~2g7@_:bFR' );
define( 'WP_CACHE_KEY_SALT', ']d_-rxSe@yfL5QdnIE&vcPmSlfF%%^wmejd3q,{?JaE*`:;x/llG#Rw([As5w@q@' );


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
