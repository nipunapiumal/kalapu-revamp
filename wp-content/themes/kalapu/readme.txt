=== KALAPU ===
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
License: GPLv2 or later

Seafood ordering theme for KALAPU. Needs WooCommerce and no other plugin.

== Structure ==
inc/options.php            every editable setting, listed once
inc/dish-options.php       sides, sauces and extras with prices
inc/delivery-cities.php    delivery fee by city (WooCommerce shipping method)
inc/delivery-slots.php     delivery or pickup date and time
inc/checkout.php           fields and phone rules for Sri Lanka
inc/cart-ajax.php          cart drawer
inc/woocommerce.php        shop, dish and cart screens, by hooks only
inc/setup-page.php         Appearance > KALAPU setup
template-parts/home/       sections of the home page
templates/                 About, Contact and Seafood categories pages

No WooCommerce template is overridden. The theme has no woocommerce.php on purpose:
that file would replace the separate shop and dish templates.

== Credits ==
Cormorant and DM Sans, SIL Open Font License 1.1 (licences in assets/fonts).
Food photographs belong to KALAPU.

== Changelog ==
= 1.0.0 =
First version.
