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
define( 'DB_NAME', 'kalapu_revamp' );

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
define( 'AUTH_KEY',         '<OH8p>0N4ZT8JQ@`|m%uIX^:ILOQjD4,jZO6xl_4qn=m_h*2R-/%vR&VPM@ssaZ&' );
define( 'SECURE_AUTH_KEY',  'whBeAm(aPU-i(=GB<>{LLH]u56bN(K<:;Uz|/nk]WEX^tQ(> %bT4y^D`F}ymB@V' );
define( 'LOGGED_IN_KEY',    'G_2<(^PD;<.ZgFah/>N^Iw^-oQ0>_:1!0{}+gB5QBy_ZNn,+KJ*I@}//^q[u+L;M' );
define( 'NONCE_KEY',        'gHdU=D$7+|:yE_c*D*/?nV!?&qB/G@t%2mQ9kLO3TFz~}Q= x4vj}9x3t$*WW4Hu' );
define( 'AUTH_SALT',        ',($P4?+zIr5BUKT:X`bPj$CS$`l%VmqSqf}cJ-8>Ms91M,g@RT00}p1(J$iTI>=m' );
define( 'SECURE_AUTH_SALT', '4##{~qr]z~6zTguB:9=jos6PlLaG~@nc!&E<xA<`E:jX}^J?wSp4rNf-3HR<X 0c' );
define( 'LOGGED_IN_SALT',   '|V/Ep6k_NRNTiBg^SIj?IT5G%HcTEKg2;DJ|qPC<xiDanoMCdiVoO[G!s!~uG<r`' );
define( 'NONCE_SALT',       '|?ZivGf{e-G;sumu/]bc2jL*k1b?b5(-zg?WTA|O}o{S{e*Q{4!qfQSl;eFkAVj+' );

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
