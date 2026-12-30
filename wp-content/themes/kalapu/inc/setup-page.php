<?php
/**
 * Appearance > KALAPU setup. Prepares a new site. Creates what is missing and never
 * overwrites a page, menu, zone or text that exists.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages to create: slug => title, starter file, template.
 *
 * @return array
 */
function kalapu_setup_pages() {
	return array(
		'home'                 => array( 'Home', '', '' ),
		'about'                => array( 'About', 'about', 'templates/about.php' ),
		'categories'           => array( 'Seafood categories', '', 'templates/categories.php' ),
		'contact'              => array( 'Contact', 'contact', 'templates/contact.php' ),
		'faq'                  => array( 'Questions and answers', 'faq', '' ),
		'terms-and-conditions' => array( 'Terms and conditions', 'terms', '' ),
		'privacy-policy'       => array( 'Privacy policy', 'privacy', '' ),
	);
}

/**
 * Text of a starter file.
 *
 * @param string $file File.
 * @return string
 */
function kalapu_starter( $file ) {
	return $file ? (string) file_get_contents( get_template_directory() . "/inc/starter/$file" ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions -- local theme file.
}

/**
 * Tasks: key => label, what it does.
 *
 * @return array
 */
function kalapu_setup_tasks() {
	$tasks = array(
		'pages'   => array( __( 'Pages', 'kalapu' ), __( 'Creates Home, About, Seafood categories, Contact, Questions and answers, Terms and Privacy when they do not exist, and sets the home page if none is chosen.', 'kalapu' ) ),
		'menus'   => array( __( 'Menus', 'kalapu' ), __( 'Creates the header and footer menus for places that have none.', 'kalapu' ) ),
		'details' => array( __( 'KALAPU contact details', 'kalapu' ), __( 'Fills empty contact fields with the address, phone, WhatsApp, hours and social links shown on kalapu.lk.', 'kalapu' ) ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$tasks += array(
			'categories' => array( __( 'Menu categories', 'kalapu' ), __( 'Creates the KALAPU menu categories that do not exist, with the same addresses as on kalapu.lk. Run this before importing the products.', 'kalapu' ) ),
			'store'      => array( __( 'Sri Lankan store settings', 'kalapu' ), __( 'Changes WooCommerce to Sri Lankan rupees, sales in Sri Lanka only, billing address used for delivery, guest checkout on, reviews off, and the Colombo time zone.', 'kalapu' ) ),
			'delivery'   => array( __( 'Delivery and pickup', 'kalapu' ), __( 'Adds a "Sri Lanka" shipping zone with the KALAPU city fees and pickup, when Sri Lanka has no zone yet.', 'kalapu' ) ),
			'checkout'   => array( __( 'Cart and checkout pages', 'kalapu' ), __( 'Replaces the cart and checkout blocks that WooCommerce adds by default with its classic cart and checkout. Needed for delivery times and dish options. Other content on those pages is kept.', 'kalapu' ) ),
			'dishes'     => array( __( 'Home page dishes', 'kalapu' ), __( 'Links the three-dish showcase to imported dishes and gives categories without a photo one from their dishes. Import the products first.', 'kalapu' ) ),
		);
	}
	return $tasks;
}

add_action( 'admin_menu', fn() => add_theme_page( __( 'KALAPU setup', 'kalapu' ), __( 'KALAPU setup', 'kalapu' ), 'manage_options', 'kalapu-setup', 'kalapu_setup_screen' ) );

/**
 * The screen.
 */
function kalapu_setup_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log = array();
	if ( isset( $_POST['kalapu_setup'] ) ) {
		check_admin_referer( 'kalapu_setup' );
		$log = kalapu_run_setup( isset( $_POST['tasks'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['tasks'] ) ) : array() );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'KALAPU setup', 'kalapu' ); ?></h1>
		<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'Install and activate WooCommerce first. It is the only plugin this theme needs.', 'kalapu' ); ?></p></div>
		<?php endif; ?>
		<?php if ( $log ) : ?>
			<div class="notice notice-success inline"><ul>
				<?php foreach ( $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Choose what to prepare. Existing pages, menus, zones and texts are left as they are. You can run this again at any time.', 'kalapu' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'kalapu_setup' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( kalapu_setup_tasks() as $key => list( $label, $text ) ) : ?>
					<tr><th scope="row"><label><input type="checkbox" name="tasks[]" value="<?php echo esc_attr( $key ); ?>" checked> <?php echo esc_html( $label ); ?></label></th><td><?php echo esc_html( $text ); ?></td></tr>
				<?php endforeach; ?>
			</table>
			<p><button class="button button-primary" name="kalapu_setup" value="1"><?php esc_html_e( 'Run setup', 'kalapu' ); ?></button></p>
		</form>
	</div>
	<?php
}

/**
 * Run tasks.
 *
 * @param string[] $tasks Keys.
 * @return string[] What happened.
 */
function kalapu_run_setup( $tasks ) {
	$log = array();
	// The order matters: menus link to pages.
	foreach ( array_keys( kalapu_setup_tasks() ) as $task ) {
		if ( in_array( $task, $tasks, true ) ) {
			$log = array_merge( $log, call_user_func( 'pages' === $task ? 'kalapu_setup_pages_task' : "kalapu_setup_$task" ) );
		}
	}
	return $log ? $log : array( __( 'Nothing was chosen.', 'kalapu' ) );
}

/**
 * Create pages.
 *
 * @return string[]
 */
function kalapu_setup_pages_task() {
	$log = array();
	foreach ( kalapu_setup_pages() as $slug => list( $title, $file, $template ) ) {
		$page = get_page_by_path( $slug );
		// WordPress and WooCommerce create an unused draft privacy page; that one may be filled.
		$draft = $page && 'draft' === $page->post_status && 'privacy-policy' === $slug && $page->post_date === $page->post_modified;
		if ( $page && ! $draft ) {
			/* translators: %s: page. */
			$log[] = sprintf( __( 'Kept the page "%s".', 'kalapu' ), $page->post_title );
			continue;
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'ID'            => $draft ? $page->ID : 0,
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_name'     => $slug,
					'post_title'    => $title,
					'post_content'  => str_replace( 'href="/', 'href="' . esc_url( home_url( '/' ) ), kalapu_starter( $file ? "$file.html" : '' ) ),
					'page_template' => $template,
				)
			)
		);
		/* translators: %s: page. */
		$log[] = sprintf( $id ? __( 'Created the page "%s".', 'kalapu' ) : __( 'Could not create the page "%s".', 'kalapu' ), $title );
	}
	$shop = class_exists( 'WooCommerce' ) ? get_post( wc_get_page_id( 'shop' ) ) : null;
	if ( $shop && 'Shop' === $shop->post_title ) {
		wp_update_post(
			array(
				'ID'         => $shop->ID,
				'post_title' => 'Menu',
			)
		);
		$log[] = __( 'Renamed the shop page to "Menu". Its address stays the same.', 'kalapu' );
	}
	$home = get_page_by_path( 'home' );
	if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
		$log[] = __( 'Set the home page.', 'kalapu' );
	}
	$privacy = get_page_by_path( 'privacy-policy' );
	if ( $privacy && ! get_option( 'wp_page_for_privacy_policy' ) ) {
		update_option( 'wp_page_for_privacy_policy', $privacy->ID );
	}
	$terms = get_page_by_path( 'terms-and-conditions' );
	if ( $terms && class_exists( 'WooCommerce' ) && ! get_option( 'woocommerce_terms_page_id' ) ) {
		update_option( 'woocommerce_terms_page_id', $terms->ID );
	}
	return $log;
}

/**
 * Create menus.
 *
 * @return string[]
 */
function kalapu_setup_menus() {
	$shop  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
	$page  = fn( $slug ) => ( get_page_by_path( $slug )->ID ?? 0 );
	$menus = array(
		'main'   => array(
			'Header',
			array(
				'Menu'       => $shop,
				'Categories' => $page( 'categories' ),
				'About'      => $page( 'about' ),
				'FAQ'        => $page( 'faq' ),
				'Contact'    => $page( 'contact' ),
			),
		),
		'footer' => array(
			'Footer: explore',
			array(
				'Menu'       => $shop,
				'Categories' => $page( 'categories' ),
				'About'      => $page( 'about' ),
				'Contact'    => $page( 'contact' ),
			),
		),
		'legal'  => array(
			'Footer: information',
			array(
				'Questions and answers' => $page( 'faq' ),
				'Terms and conditions'  => $page( 'terms-and-conditions' ),
				'Privacy policy'        => $page( 'privacy-policy' ),
			),
		),
	);
	$log   = array();
	$where = (array) get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => list( $name, $items ) ) {
		if ( ! empty( $where[ $location ] ) && wp_get_nav_menu_object( $where[ $location ] ) ) {
			/* translators: %s: menu. */
			$log[] = sprintf( __( 'Kept the menu "%s".', 'kalapu' ), $name );
			continue;
		}
		$existing = wp_get_nav_menu_object( $name );
		$menu     = $existing ? $existing->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $menu ) ) {
			$log[] = $menu->get_error_message();
			continue;
		}
		foreach ( $existing ? array() : array_filter( $items ) as $title => $id ) {
			wp_update_nav_menu_item(
				$menu,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
		$where[ $location ] = $menu;
		/* translators: %s: menu. */
		$log[] = sprintf( __( 'Created the menu "%s".', 'kalapu' ), $name );
	}
	set_theme_mod( 'nav_menu_locations', $where );
	return $log;
}

/**
 * Fill empty contact fields.
 *
 * @return string[]
 */
function kalapu_setup_details() {
	$details = array(
		'phone'            => '0776 74 71 79',
		'whatsapp'         => '+94776747179',
		'address'          => "290/8B, Sri Sangaraja Mawatha,\nColombo 10",
		'hours'            => 'Every day, 9 am to 11 pm',
		'instagram'        => 'https://www.instagram.com/kalapu.srilanka',
		'facebook'         => 'https://www.facebook.com/kalapu.srilanka',
		'footer_copyright' => 'Wild Ceylon Luxury (Pvt) Ltd',
	);
	$count   = 0;
	foreach ( $details as $key => $value ) {
		if ( '' === (string) get_theme_mod( "kalapu_$key", '' ) ) {
			set_theme_mod( "kalapu_$key", $value );
			++$count;
		}
	}
	/* translators: %d: number of fields. */
	return array( sprintf( __( 'Filled %d empty contact fields. Check them under Appearance > Customize > KALAPU.', 'kalapu' ), $count ) );
}

/**
 * Create menu categories.
 *
 * @return string[]
 */
function kalapu_setup_categories() {
	$list  = array(
		'seafood-platters'         => 'Seafood Platters',
		'crab'                     => 'Crab',
		'prawns'                   => 'Prawns',
		'calamari'                 => 'Calamari',
		'fish'                     => 'Fish',
		'clams'                    => 'Clams',
		'sawan'                    => 'Sawan',
		'asian-cuisine'            => 'Asian',
		'kalapu-daily-traditional' => 'Rice & Curry - Traditional',
		'pasta'                    => 'Pasta',
		'salads-bowls'             => 'Salads Bowls',
		'toasties'                 => 'Toasties',
		'chicken'                  => 'Chicken',
		'dry-fish'                 => 'Dry Fish',
		'soups'                    => 'Soups',
		'side-dishes'              => 'Side Dishes',
		'fresh-juices'             => 'Fresh Juices',
	);
	$count = 0;
	$order = 0;
	foreach ( $list as $slug => $name ) {
		++$order;
		if ( get_term_by( 'slug', $slug, 'product_cat' ) || get_term_by( 'name', $name, 'product_cat' ) ) {
			continue;
		}
		$term = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		if ( ! is_wp_error( $term ) ) {
			update_term_meta( $term['term_id'], 'order', $order );
			++$count;
		}
	}
	/* translators: %d: number of categories. */
	return array( sprintf( __( 'Created %d menu categories.', 'kalapu' ), $count ) );
}

add_filter( 'woocommerce_product_import_pre_insert_product_object', 'kalapu_import_slug' );
/**
 * Keep dish addresses when importing kalapu-products.csv. WooCommerce's importer has no
 * column for the address, so the file carries it as product data.
 *
 * @param WC_Product $product Product.
 * @return WC_Product
 */
function kalapu_import_slug( $product ) {
	$slug = $product->get_meta( '_kalapu_slug' );
	if ( $slug ) {
		$product->set_slug( sanitize_title( $slug ) );
		$product->delete_meta_data( '_kalapu_slug' );
	}
	return $product;
}

/**
 * Store settings.
 *
 * @return string[]
 */
function kalapu_setup_store() {
	$options = array(
		'woocommerce_default_country'            => 'LK',
		'woocommerce_currency'                   => 'LKR',
		'woocommerce_currency_pos'               => 'left_space',
		'woocommerce_price_thousand_sep'         => ',',
		'woocommerce_price_decimal_sep'          => '.',
		'woocommerce_price_num_decimals'         => '2',
		'woocommerce_allowed_countries'          => 'specific',
		'woocommerce_specific_allowed_countries' => array( 'LK' ),
		'woocommerce_ship_to_countries'          => '',
		'woocommerce_ship_to_destination'        => 'billing_only',
		'woocommerce_enable_guest_checkout'      => 'yes',
		'woocommerce_enable_reviews'             => 'no',
		'woocommerce_enable_ajax_add_to_cart'    => 'yes',
		'timezone_string'                        => 'Asia/Colombo',
	);
	foreach ( $options as $key => $value ) {
		update_option( $key, $value );
	}
	return array( __( 'Updated the store settings for Sri Lanka.', 'kalapu' ) );
}

/**
 * Shipping zone with city fees and pickup.
 *
 * @return string[]
 */
function kalapu_setup_delivery() {
	foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
		foreach ( $zone['zone_locations'] as $place ) {
			if ( str_starts_with( $place->code, 'LK' ) ) {
				/* translators: %s: zone. */
				return array( sprintf( __( 'Kept the shipping zone "%s".', 'kalapu' ), $zone['zone_name'] ) );
			}
		}
	}
	WC()->shipping();
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Sri Lanka' );
	$zone->set_locations(
		array(
			array(
				'code' => 'LK',
				'type' => 'country',
			),
		)
	);
	$zone->save();
	$city   = $zone->add_shipping_method( 'kalapu_city' );
	$pickup = $zone->add_shipping_method( 'local_pickup' );
	update_option(
		"woocommerce_kalapu_city_{$city}_settings",
		array(
			'title'     => __( 'Delivery', 'kalapu' ),
			'cities'    => trim( kalapu_starter( 'cities.txt' ) ),
			'free_over' => '',
		)
	);
	update_option(
		"woocommerce_local_pickup_{$pickup}_settings",
		array(
			'title'      => __( 'Pickup', 'kalapu' ),
			'tax_status' => 'none',
			'cost'       => '',
		)
	);
	WC_Cache_Helper::get_transient_version( 'shipping', true );
	return array( __( 'Added the shipping zone "Sri Lanka" with city fees and pickup.', 'kalapu' ) );
}

/**
 * Use the classic cart and checkout.
 *
 * @return string[]
 */
function kalapu_setup_checkout() {
	$log = array();
	foreach ( array(
		'cart'     => '[woocommerce_cart]',
		'checkout' => '[woocommerce_checkout]',
	) as $name => $shortcode ) {
		$page = get_post( wc_get_page_id( $name ) );
		if ( ! $page || ! has_block( "woocommerce/$name", $page ) ) {
			/* translators: %s: page. */
			$log[] = sprintf( __( 'The %s page needs no change.', 'kalapu' ), $name );
			continue;
		}
		$out = '';
		foreach ( parse_blocks( $page->post_content ) as $block ) {
			$out .= "woocommerce/$name" === $block['blockName'] ? "<!-- wp:shortcode -->\n$shortcode\n<!-- /wp:shortcode -->" : serialize_block( $block );
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $page->ID,
					'post_content' => $out,
				)
			)
		);
		/* translators: %s: page. */
		$log[] = sprintf( __( 'Changed the %s page to the classic version.', 'kalapu' ), $name );
	}
	return $log;
}

/**
 * Connect the home page to imported dishes.
 *
 * @return string[]
 */
function kalapu_setup_dishes() {
	$count = 0;
	foreach ( array( 'sea-crab-curry-with-thati-pann', 'char-grilled-king-prawns-in-garlic-sauce', 'seafood-nasi-goreng-sawan' ) as $i => $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		$key  = 'kalapu_show' . ( $i + 1 ) . '_product';
		if ( $post && ! get_theme_mod( $key ) ) {
			set_theme_mod( $key, $post->ID );
			++$count;
		}
	}
	$photos = 0;
	$terms  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
		)
	);
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		if ( get_term_meta( $term->term_id, 'thumbnail_id', true ) ) {
			continue;
		}
		foreach ( wc_get_products(
			array(
				'category' => array( $term->slug ),
				'status'   => 'publish',
				'limit'    => 30,
			)
		) as $product ) {
			if ( $product->get_image_id() ) {
				update_term_meta( $term->term_id, 'thumbnail_id', $product->get_image_id() );
				++$photos;
				break;
			}
		}
	}
	/* translators: 1: dishes, 2: categories. */
	return array( sprintf( __( 'Linked %1$d showcase dishes and gave %2$d categories a photo.', 'kalapu' ), $count, $photos ) );
}
