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
inc/home-build.php         three-dish home page: films, order forms
header-build.php           top bar and tabs of that page (footer-build.php closes it)
template-parts/home/       build.php is the three-dish home page, the rest is the full page
template-parts/drawers.php menu, search and cart panels, shared by both footers
templates/                 About, Contact and Seafood categories pages

No WooCommerce template is overridden. The theme has no woocommerce.php on purpose:
that file would replace the separate shop and dish templates.

== Credits ==
Cormorant, DM Sans, Gelasio, Montserrat and Inter, SIL Open Font License 1.1 (licences in assets/fonts).
Food photographs belong to KALAPU. The films and plates on the three-dish home page
(assets/video/build-*, assets/images/build-*) were made with AI from those photographs.

== Changelog ==
= 1.2.0 =
Home page: three full-screen dishes that build themselves, with ordering on the page.
The earlier home page is still there: Customize > KALAPU > Home page layout > Full page.
A dish with sizes can be ordered from a form without JavaScript.

= 1.1.1 =
Home page film: spices, fire and steam between the dishes.

= 1.1.0 =
Home page: the three-dish section plays a film that follows the scroll position.

= 1.0.0 =
First version.
