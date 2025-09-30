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
define( 'AUTH_KEY',         'W=hGAJ)=hT=?iwNBU^EJf-?lc#pnqqHWb^.#f,?3f2XrSBxZdvWAA:3%yP^#7E.3' );
define( 'SECURE_AUTH_KEY',  'gVoKEH!DyR/Y#T1tp+b$Doc8~%dB-L1c65v<)pu, =?TfEg_#X0G35vu{74Z/m@U' );
define( 'LOGGED_IN_KEY',    ' !O$k`b~p={TE92Lj.LoT5Pw6ZR#s83nwbV*H|y4O}9u`@D{BRfm|jR$8HPlzs,K' );
define( 'NONCE_KEY',        '(Oqq_a/_6P0=2>%@!}g-tAI*u4+#=K ;0<KdsOX-L+z, Z-EKAZhq[oK|hD3{KTW' );
define( 'AUTH_SALT',        'p#26!oE5=,aIE_ULr}~3c,/C,M{t2.M-?3g`9@l$kY+NS0N!R^Y`6-Y!/;`z?v7.' );
define( 'SECURE_AUTH_SALT', 'bc{L(%l%%1t0e$h;L5CaHs*^U0>eh+bB(%zZ4aHZbyl*b&/Flq-k<|hkNon;UrSZ' );
define( 'LOGGED_IN_SALT',   'CKarBk?Gl5:e2Co,g!nLoU5`G:qP%szy]_[dY:^1hVx,~Ejjb;CaE%22P .-k:]b' );
define( 'NONCE_SALT',       'F<Y$V]{pX)JcYx/Fd,k,ZKp-26mZJ:R?}MTm=iPS]A|S[oZ;?3n4FQh>K`2^~f I' );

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
