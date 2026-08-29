<?php
/**
 * Plugin Name: Ceylora LK — Site Tweaks
 * Description: Two site-specific presentation rules for Ceylora LK. Not a third-party plugin: one file, authored for this project, kept as a must-use plugin so it cannot be deactivated by accident.
 * Author:      Ceylora LK
 * Version:     1.0.0
 */

defined('ABSPATH') || exit;

/**
 * Render the Sri Lankan rupee as "Rs" rather than WooCommerce's default
 * Sinhala glyph, which does not render in every font on the marker's machine.
 */
add_filter('woocommerce_currency_symbol', function ($symbol, $currency) {
    return $currency === 'LKR' ? 'Rs' : $symbol;
}, 10, 2);

/**
 * Sri Lanka ships as a single national market with no province-level rates,
 * so the checkout state field is redundant and only adds friction.
 */
add_filter('woocommerce_get_country_locale', function ($locale) {
    $locale['LK']['state']['required'] = false;
    $locale['LK']['state']['hidden']   = true;
    return $locale;
});

/**
 * 5.6 - the 404 page. Kadence exposes no Customizer field for this copy, so the
 * apology line is filtered and the route back to the shop is added on the
 * theme's own hook rather than by editing the parent template.
 */
add_filter('gettext', function ($translated, $original, $domain) {
    if ($domain === 'kadence' && $original === 'It looks like nothing was found at this location. Maybe try a search?') {
        return 'Sorry — that page is not here. It may have moved, or the link may be a little out of date. Everything we make is still one click away.';
    }
    return $translated;
}, 10, 3);

add_action('kadence_404_after_inner_content', function () {
    printf(
        '<p style="margin-top:1.75rem"><a class="button" href="%s">Back to the shop</a></p>',
        esc_url(home_url('/shop/'))
    );
});

/**
 * 8.x XML-RPC is unused by this store and is a standing brute-force surface,
 * so it is turned off. Nothing here depends on it: the Jetpack and mobile-app
 * integrations that need it are not installed.
 */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_headers', function ($headers) {
    unset($headers['X-Pingback']);
    return $headers;
});
remove_action('wp_head', 'rsd_link');
