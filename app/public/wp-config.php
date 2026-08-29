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
define( 'AUTH_KEY',          '^iFObdn@O4}>B=PamtOm.Q*J2y[WS-_56cF=13`abEauc5)e#?zBKRL~G*,oHgLg' );
define( 'SECURE_AUTH_KEY',   'L@rM(FIzO#A$!r?R:;I91EvAGD`]ZZBXI@zjqExN,K+6K:<HqJi;4tb=ZZl,(&s4' );
define( 'LOGGED_IN_KEY',     'DO6&4If|?8#bs,^j/tcvG6B+* ,U~JGrf$jvrK/ e,q_Wx?A|@T*(qDR _Pd~F7w' );
define( 'NONCE_KEY',         '_S[-vc<@7mn-`;cxr821{.u8!@w^ L3kf779poE^1yNb(P,aJ#<0MR$v0-Z,WHkD' );
define( 'AUTH_SALT',         '2=t]Q^O>Gy_W`,<8nT{BFc(@y7*^yXD&8|qe9!QhkASqlK+d68}Vf+zbVug$. >@' );
define( 'SECURE_AUTH_SALT',  'ywGw%)8ao9XB*VLoXIK$6GG+t(5~ic`x|n#>X[sYpJV9F,1:}6nZvMAutRkRG=&B' );
define( 'LOGGED_IN_SALT',    'qc^A;OYM$gr^b@i:jnP95slM+y^*|Iz`,&[N@+[pFtwkk/> L54H`0^ZzYhw?hTj' );
define( 'NONCE_SALT',        '3MM:YHNZFR0WAF{D]lNh(,wHUIvIb#f16kX5[{|FVg_9WV*{)19uI</kD+!1?o}b' );
define( 'WP_CACHE_KEY_SALT', 'dMD6]{P2NISF3#ndoyN513gUToh(2fBpl8WbXW=#^o l+1}C&syU7S82MKQx:W(1' );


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
/* --- Ceylora LK hardening (Phase 8) ------------------------------------- */

/**
 * 8.2 Disable the dashboard theme and plugin code editors. Removes the single
 * easiest way for a compromised admin session to write PHP to the server.
 */
define( 'DISALLOW_FILE_EDIT', true );

/**
 * 8.3 Apply core security and maintenance releases automatically; leave major
 * version upgrades as a deliberate, tested decision.
 */
define( 'WP_AUTO_UPDATE_CORE', 'minor' );

/* ------------------------------------------------------------------------ */

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
