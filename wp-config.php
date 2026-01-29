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
define( 'DB_NAME', 'Paglu' );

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
define( 'AUTH_KEY',         'f&j2EFZs`4,B3c8U{J$KaRJup)Ct0*_lz8vM8qok@?Ug*WwbJR?xSsy/rDHno?X3' );
define( 'SECURE_AUTH_KEY',  'fZtZ$7@B$ar#]+3<SUN|^9w*0$s{xQ)dWk)JcnUuiT5dvI$-%ZPJbt9GW0LDjsOY' );
define( 'LOGGED_IN_KEY',    '6;Uw~TtYVh>BX4N2sd>1_vWJtr`EwX |^7p7<UNn{~>R#<E9T#I^|Y|=6Ge]SU!j' );
define( 'NONCE_KEY',        'x@gPDQ_0V+,{y5<l#Cs(d1{%iksoQON=s&-ovzNaKD(YH9d226l./huF}NX$1JGC' );
define( 'AUTH_SALT',        '1j/fIV>ZW7HM;({sB23Y9qUw{T#hmTCH`r-YPx/t~M*1+@[6XlH2&dO]>Z5xm*??' );
define( 'SECURE_AUTH_SALT', 'iYBJ2m+@gd>94w/:YKW!U}Ah#T13Dp0,U4lr_3oB4z:wrICAy]4*qyq5O.3E~olo' );
define( 'LOGGED_IN_SALT',   'GwF}1.UFrH1rpb.f{VN&JAmGwT{V3TT`.eW+kbNea1]61%nCgUPZ@g.}dtGn0;uA' );
define( 'NONCE_SALT',       'w{Zjlv#QlsPCt|ZrApH-I63s0RA%JG%_=,js7b}kXLoy1s8Jv2+vhTz`hNy>/S|w' );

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
