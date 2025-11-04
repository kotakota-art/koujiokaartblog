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
define( 'AUTH_KEY',          '`tX7n0r5m*+Y13WFX@N9E&I&rtffXNe_<gl?xXm]E+pM82,Op[es{U.EU@>[$I6`' );
define( 'SECURE_AUTH_KEY',   '/!.)F?4ismLF0aLp*,l,GSTK`uwc)afx-_>#jz~E0yIEy{#a1Dgp})6;&+O2_`^H' );
define( 'LOGGED_IN_KEY',     'LiX[k-iy4%LwT:+d,Np3Y/lj6bcWzQVKxhw}:O.WnXFs;Y2dY#]}>RQnhA[1j]jI' );
define( 'NONCE_KEY',         'eV1k~h4/~/~M};]-dZcjL75OT8AzpCA$VGB&t%V95qr)UWff`!1qJ3()sZcj2{S;' );
define( 'AUTH_SALT',         'ye0}5+>hfI%ve?g#O6AF%%sh:1Vl>Kdz8i]xzGxkr*=WHS8K|7I?[%gr6&dL9/]o' );
define( 'SECURE_AUTH_SALT',  ']@1+!0zKU&J@$p7$JqGe(]huIcUA~<H8VitvQ0GhBzt$Q=n98rmhyMb*ZA!NAD[W' );
define( 'LOGGED_IN_SALT',    'RQ~A_,@ae(c*}-ggEL5 Y=|,@)t/`uAp$jBR+0%gy,qW2>wJ+5{kfO4[AO|@ub8D' );
define( 'NONCE_SALT',        'ft 0e18, T( wg!|1d)3Bb5[M~YMhCWpNxW26G|W{IE{W*zs3^LG_`]:f[BLLd~/' );
define( 'WP_CACHE_KEY_SALT', 'm^ J.Tk(8yv|$)ML~[~5%D+>91Z*OI0(fUervXaTMAeRRm!hs,qjXA+b<IUJ^: ,' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */

// 開発環境用の設定 - キャッシュを無効化
define('WP_CACHE', false);
define('DISABLE_WP_CRON', false);

// デバッグ情報を有効化
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);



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
