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
define( 'AUTH_KEY',         'w=/GJ>X(|eRvRaS%2#}h fxCe$#F/Q{Fh1L}]L#k<?^xd(Hb-Ow[N~gj5{[xJrzI' );
define( 'SECURE_AUTH_KEY',  '6=]Llm De>34p&BuR(R$oMj?B/eZGF684*O>u]Mf)D-]Ug:J#yU|vVkmC&7x~m/Z' );
define( 'LOGGED_IN_KEY',    'W]S<l:CD0)Ai %9_|GCR~vtraMl=*fxHOyp75 Fh~T:;Fm,k2W!OSDlx3,o%9ko_' );
define( 'NONCE_KEY',        '&oaH[,F - zy^A>Cs,^|nDg+{k>WST<D>0xYS,&lvK]Zy/.e>Z!N_d^M:G4sd]Zh' );
define( 'AUTH_SALT',        'g<4AZsniI>ogHQ#t&FytHW-LW(Rf?X,D(!YEVmoP1R7]DVh~x$N/+ENP~x~erwm+' );
define( 'SECURE_AUTH_SALT', 'Tl(_jl(*/[8}`g5;`zG2YOjCJ#M2f}lOm;U_<u*!*As3V]VeT*;dV;2H[!_qf(>`' );
define( 'LOGGED_IN_SALT',   'k 0VG=tE([f<~N#DxwQ$WS0I64v}9/nm)_C>K^Tb}W0vw`_jyw:cTsD/X:sCu^A8' );
define( 'NONCE_SALT',       ',5w3X/ZxtEth+~eD,M3vFW47Zi]>=<dg8z4=g7N*]U{WalEfG |[$Bg#H%,v?5nm' );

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
