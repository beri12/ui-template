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
define( 'DB_NAME', 'shegergebeya' );

/** Database username */
define( 'DB_USER', 'beriso' );

/** Database password */
define( 'DB_PASSWORD', 'Hadji@beker12345' );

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
define( 'AUTH_KEY',         'YFbUHY-D~>xxk82#Jsgq$!;Piq|d=^^dY;Gts9RMI3!+g;mDcKqO;!ytZo(drm`/' );
define( 'SECURE_AUTH_KEY',  ' p66p?($?CvV>9*2}SdR5h_^aIdeB U^+&p:*uuPbd,C[[nx)2q$~$w+Ii#e$7d|' );
define( 'LOGGED_IN_KEY',    'dN_Jo[3bREiPzX=`Gzp9Up>)DDLWy+IqIxL=KD2HCR9!Buz/s?dZ^oossP*xpT5t' );
define( 'NONCE_KEY',        '<b;FK+N5=Q[N@d8Xa9)wLZGHS47%H|D(q&<;KU(Sobq 0~M%=+momXuPBvhac{I^' );
define( 'AUTH_SALT',        '/3pJu70Bg `C9^]3DG41Y|n%W4n}s+Tn^~xXwdbPI%@!%;Jdzrb`WUZ|KLU,BDH#' );
define( 'SECURE_AUTH_SALT', '-]lf*kB:GMDP+[c<wMq{%<}T(+=f:hFXNPhx&h .`AR?FMdC&2yQ5+!m_fNd^}fU' );
define( 'LOGGED_IN_SALT',   'B]9s}.=r}r M BpY$zxpTJT0qWTNngtd!qK%Qv]}j<uF1>A4FDQ5J=NTkKANS]:&' );
define( 'NONCE_SALT',       'iE$:s<U-f UnZn#%}f6E^DuDH8s9JxfG.1j^Er$.HT5G=0OUxV^2lClOQ{E-DNEe' );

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
$table_prefix = 'ab_';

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
