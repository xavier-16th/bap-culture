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
define( 'AUTH_KEY',          '`rnhxu*^hu+}SW}(9KtC,XEF6^7/Q9wzS NDsX2[c<uh.AgZ*gR^-A#.J[6$mc3t' );
define( 'SECURE_AUTH_KEY',   ':piaofchnnoKxZTh?.T1HR`ZMYzL=OB =%>$qP=BM|^L+9C@)+OE]E<6(RvQw*g=' );
define( 'LOGGED_IN_KEY',     ']J8/|{?h&_Lj9<0E+W,w~Aq.r-qP8!*pM*7q;cHHm Sx%}/s4}q%YJd 3xFg{<36' );
define( 'NONCE_KEY',         '= u,*IaZnWO #(N?:(vvM]+4TrhwMRd)!z q2da9hB9Q>|k)@JkNYt)<j[Hd s!8' );
define( 'AUTH_SALT',         'JhOE;K>0bhViVqgTzu&A}zA;B)Xv9s}>VOjpog6DT0EA|898X0iXw _@>;B6tV&p' );
define( 'SECURE_AUTH_SALT',  '.b(X/+m;<0qqH$o.WA~)c&A69N{+<.L*l;_7s>W2_Y8g0d637-nF;n 7}M%b!0!s' );
define( 'LOGGED_IN_SALT',    'xY ?9x$MOfwzuCtU,^RuEy]W /`<, !G>T1e)f*5,_e:$/Es:KdrV_aP_KOA&)~u' );
define( 'NONCE_SALT',        '%NZv_R :(d3g};!)<%[u7<kLsOxBJ6fZdc0eG L:zpy`7fv>;biVpx1(!eyy}rvv' );
define( 'WP_CACHE_KEY_SALT', 'nGwFxU3449.;4hkeO+H-UTI )NJJj4sNOA3OG|.Sfu@OOEAhu>5ce2iq)3mFa0|W' );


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
