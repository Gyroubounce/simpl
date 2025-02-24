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
define( 'AUTH_KEY',          '[~l+V$(yXdf&}6U8Xb7PNsbvp4y$Q<E1~^U:m&AWtB=t<0S7KDOe3h`>.[_YbFy3' );
define( 'SECURE_AUTH_KEY',   '@u5dzFx/|MW&alNsN5`h@m~?>+NF[KwFz2K!-tcwkv<nJg@wN^%iLUYW^mXqB-*j' );
define( 'LOGGED_IN_KEY',     'N]j6olev{AQAGp{~7>Dh[ o?o] `bQ[RiF/_PCGYbhrn:%=NAJEcA8wf>n[@S4Ny' );
define( 'NONCE_KEY',         'pfUB0MT-g3n{Yr>cmCa,ji`)etb}7:i%<=P1;WciEo`ft9i[9bs6Wqpc8tuP{}4)' );
define( 'AUTH_SALT',         '{{&4c .DOtP@U2)I9:##kM^Gx>L 9;Cm!..7 TSpa 2!SEK]SViQ`AY]Ru`><LO_' );
define( 'SECURE_AUTH_SALT',  '#lUJ9/w>EXrf`&MybMBq7N}-VNy7$x`w,AcgFx.$30?bxu-]aYS!U%Su.<&l5/t.' );
define( 'LOGGED_IN_SALT',    'xYdc%},2&V#<Uq;@V3T<ga0uj0+c:%3o?#q9^#xOU#xp{C-%GDOO9^DgeO+M_ l}' );
define( 'NONCE_SALT',        '%dh7dt; v:?wK[*|NrN>obEx3*-8T4-dwOm)rm9=ISE5vUQR=P}#Y~=#pV+:9x +' );
define( 'WP_CACHE_KEY_SALT', 'h8<(DY)^:5/Umn&J=-bQN!CxV;F9#^gv,T7fGna_h%OUZ4#5GdC_#i+:6iAWlyI]' );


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
