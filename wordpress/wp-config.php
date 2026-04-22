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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'Hamza' );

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
define( 'AUTH_KEY',         '`5|R-MC=&R68T n<OR:(q;gp ~[1 5b RaQ]+.dw?7Ia?H;C29&aYB3S93zay1Cs' );
define( 'SECURE_AUTH_KEY',  'jJO>A|Kr-*W_0LJ0ZN@^e3J~N@Ftl%7)`QGa@HosW/g>e)aK/RMfMXl(i0?qIUaI' );
define( 'LOGGED_IN_KEY',    '0bnQ.r_k #<C,MtEnM3:=l<Fm9 wqcoyn[<g~^8&~JE#:[5Ir6ftvF8)=f`ZVI^=' );
define( 'NONCE_KEY',        'Tk]4,nh(I3f4uf:=KD&yM1Zj=dT;m4F-bP6 ip*Sm}waq|O[Be5Af3}Y#5$|56aE' );
define( 'AUTH_SALT',        'mn@I{]NvR]d+aUg@3{eXQY<lH}l`BIw:q=hO(}`h``Wf3n1<_d?5)@<.[ihc}431' );
define( 'SECURE_AUTH_SALT', '}AR-wdhHUlIm2#PbFv8+PHnD*>m %Hfu .n;?B!39Hzu2m9$nzHg;!~-E!,o:?[M' );
define( 'LOGGED_IN_SALT',   '_+jPvs;DmgbRN8eb0Cj|-a^Rr{?KYw,eQ}{mc)wWoN:Gc<SbV`~C@&(bd&U7cK@z' );
define( 'NONCE_SALT',       'U]1: 65AgevE6tF%r-fG*JEapu&Sy_uD~=eJY|4.<H%VS+fc`@a.T^<;l~6?)Q8u' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
