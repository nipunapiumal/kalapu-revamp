<?php
/**
 * Every editable setting, described once. The Customizer builds its controls from this
 * list, and kalapu_opt() reads defaults from it.
 *
 * Field: key => array( type, label, default ). A select has its choices as a fourth item.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings by Customizer section.
 *
 * Contact details have no defaults: the theme never shows a number or address nobody entered.
 *
 * @return array
 */
function kalapu_settings() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$settings = array(
		'build'    => array(
			__( 'Home: layout and three dishes', 'kalapu' ),
			array(
				'home_layout'   => array(
					'select',
					__( 'Home page layout', 'kalapu' ),
					'build',
					array(
						'build' => __( 'Three dishes', 'kalapu' ),
						'full'  => __( 'Full page', 'kalapu' ),
					),
				),
				'show1_product' => array( 'product', __( 'First: dish (used by both layouts)', 'kalapu' ), 0 ),
				'build1_tab'    => array( 'text', __( 'First: tab', 'kalapu' ), 'Crab' ),
				'build1_title'  => array( 'textarea', __( 'First: title, on two lines', 'kalapu' ), "Crab, the\nKalpitiya way" ),
				'build1_text'   => array( 'textarea', __( 'First: text', 'kalapu' ), 'Crab curry. Pol sambol. Thati paan.' ),
				'build1_end'    => array( 'image', __( 'First: your own picture of the finished dish (optional). Wide, dark, with the food on the right. The supplied film stops when you change it.', 'kalapu' ), 0 ),
				'build1_start'  => array( 'image', __( 'First: your own picture of the empty plate (optional)', 'kalapu' ), 0 ),
				'build1_video'  => array( 'video', __( 'First: your own film (optional), from the empty plate to the finished dish', 'kalapu' ), 0 ),
				'build1_phone'  => array( 'video', __( 'First: a smaller copy of your film for phones (optional)', 'kalapu' ), 0 ),
				'show2_product' => array( 'product', __( 'Second: dish (used by both layouts)', 'kalapu' ), 0 ),
				'build2_tab'    => array( 'text', __( 'Second: tab', 'kalapu' ), 'Prawns' ),
				'build2_title'  => array( 'textarea', __( 'Second: title, on two lines', 'kalapu' ), "King prawns\noff the coals" ),
				'build2_text'   => array( 'textarea', __( 'Second: text', 'kalapu' ), 'Char-grilled. Garlic sauce. Your choice of side.' ),
				'build2_end'    => array( 'image', __( 'Second: your own picture of the finished dish (optional). Wide, dark, with the food on the right. The supplied film stops when you change it.', 'kalapu' ), 0 ),
				'build2_start'  => array( 'image', __( 'Second: your own picture of the empty plate (optional)', 'kalapu' ), 0 ),
				'build2_video'  => array( 'video', __( 'Second: your own film (optional), from the empty plate to the finished dish', 'kalapu' ), 0 ),
				'build2_phone'  => array( 'video', __( 'Second: a smaller copy of your film for phones (optional)', 'kalapu' ), 0 ),
				'show3_product' => array( 'product', __( 'Third: dish (used by both layouts)', 'kalapu' ), 0 ),
				'build3_tab'    => array( 'text', __( 'Third: tab', 'kalapu' ), 'Sawan' ),
				'build3_title'  => array( 'textarea', __( 'Third: title, on two lines', 'kalapu' ), "A sawan for\nthe whole table" ),
				'build3_text'   => array( 'textarea', __( 'Third: text', 'kalapu' ), 'Basmati rice. Prawn satay. Fried eggs.' ),
				'build3_end'    => array( 'image', __( 'Third: your own picture of the finished dish (optional). Wide, dark, with the food on the right. The supplied film stops when you change it.', 'kalapu' ), 0 ),
				'build3_start'  => array( 'image', __( 'Third: your own picture of the empty plate (optional)', 'kalapu' ), 0 ),
				'build3_video'  => array( 'video', __( 'Third: your own film (optional), from the empty plate to the finished dish', 'kalapu' ), 0 ),
				'build3_phone'  => array( 'video', __( 'Third: a smaller copy of your film for phones (optional)', 'kalapu' ), 0 ),
			),
		),
		'hero'     => array(
			__( 'Full page: opening', 'kalapu' ),
			array(
				'hero_title'  => array( 'textarea', __( 'Title', 'kalapu' ), "From the lagoon\nto your table" ),
				'hero_text'   => array( 'textarea', __( 'Text', 'kalapu' ), 'Crab, prawns and reef fish from the Kalpitiya fishing community, cooked in Colombo and delivered to your door.' ),
				'hero_image'  => array( 'image', __( 'Photo', 'kalapu' ), 0 ),
				'hero_video'  => array( 'video', __( 'Video (optional, not loaded on phones)', 'kalapu' ), 0 ),
				'hero_button' => array( 'text', __( 'Button label', 'kalapu' ), 'Order now' ),
				'hero_url'    => array( 'url', __( 'Button link (empty = menu)', 'kalapu' ), '' ),
			),
		),
		'showcase' => array(
			__( 'Full page: three-dish showcase', 'kalapu' ),
			array(
				'show1_title' => array( 'text', __( 'First: title', 'kalapu' ), 'Crab, the Kalpitiya way' ),
				'show1_text'  => array( 'textarea', __( 'First: text', 'kalapu' ), 'Crab curry with pol sambol and thati paan, the local bread baked in a wood-fired oven.' ),
				'show1_image' => array( 'image', __( 'First: photo', 'kalapu' ), 0 ),
				'show2_title' => array( 'text', __( 'Second: title', 'kalapu' ), 'King prawns off the coals' ),
				'show2_text'  => array( 'textarea', __( 'Second: text', 'kalapu' ), 'Char-grilled in the shell with garlic sauce and a side of your choice.' ),
				'show2_image' => array( 'image', __( 'Second: photo', 'kalapu' ), 0 ),
				'show3_title' => array( 'text', __( 'Third: title', 'kalapu' ), 'A sawan for the whole table' ),
				'show3_text'  => array( 'textarea', __( 'Third: text', 'kalapu' ), 'One platter of basmati rice, prawn satay and fried eggs, for four, six or eight.' ),
				'show3_image' => array( 'image', __( 'Third: photo', 'kalapu' ), 0 ),
				'film_on'     => array( 'checkbox', __( 'Play a film while visitors scroll. The supplied film shows the three original photos, so it switches off when you change one of them.', 'kalapu' ), true ),
				'film_wide'   => array( 'video', __( 'Your own film (optional): three equal parts, one per dish, with the food on the right', 'kalapu' ), 0 ),
				'film_phone'  => array( 'video', __( 'Your own film for phones (optional): almost square', 'kalapu' ), 0 ),
			),
		),
		'menus'    => array(
			__( 'Full page: menu sections', 'kalapu' ),
			array(
				'cats_title'      => array( 'text', __( 'Categories: title', 'kalapu' ), 'What are you hungry for?' ),
				'signature_title' => array( 'text', __( 'Signature dishes: title', 'kalapu' ), 'Signature dishes' ),
				'signature_text'  => array( 'textarea', __( 'Signature dishes: text', 'kalapu' ), 'The plates we are known for.' ),
				'signature_count' => array( 'number', __( 'Signature dishes: how many', 'kalapu' ), 6 ),
				'best_title'      => array( 'text', __( 'Best sellers: title', 'kalapu' ), 'Ordered most often' ),
				'best_count'      => array( 'number', __( 'Best sellers: how many (0 hides the section)', 'kalapu' ), 4 ),
			),
		),
		'story'    => array(
			__( 'Full page: story', 'kalapu' ),
			array(
				'story_title' => array( 'text', __( 'Title', 'kalapu' ), 'It started in a camp kitchen by the lagoon' ),
				'story_text'  => array( 'textarea', __( 'Text', 'kalapu' ), 'KALAPU began in the kitchen at Kodev Kalpitiya, a tented camp among the mangroves of Dutch Bay. Today we cook in the heart of Colombo, for delivery and pickup. The seafood still comes straight from the nets of the Kalpitiya fishing community.' ),
				'story_image' => array( 'image', __( 'Photo', 'kalapu' ), 0 ),
				'story_link'  => array( 'text', __( 'Link label', 'kalapu' ), 'Read our story' ),
				'story_url'   => array( 'url', __( 'Link (empty = About page)', 'kalapu' ), '' ),
			),
		),
		'promo'    => array(
			__( 'Full page: promotion banner', 'kalapu' ),
			array(
				'promo_show'   => array( 'checkbox', __( 'Show the banner', 'kalapu' ), true ),
				'promo_title'  => array( 'text', __( 'Title', 'kalapu' ), 'Feeding a crowd?' ),
				'promo_text'   => array( 'textarea', __( 'Text', 'kalapu' ), 'Our sawans arrive on one platter, ready to share.' ),
				'promo_image'  => array( 'image', __( 'Photo', 'kalapu' ), 0 ),
				'promo_button' => array( 'text', __( 'Button label', 'kalapu' ), 'See the sawans' ),
				'promo_url'    => array( 'url', __( 'Button link (empty = Sawan category)', 'kalapu' ), '' ),
			),
		),
		'steps'    => array(
			__( 'Full page: how ordering works', 'kalapu' ),
			array(
				'steps_title' => array( 'text', __( 'Title', 'kalapu' ), 'How ordering works' ),
				'step1_title' => array( 'text', __( 'Step 1: title', 'kalapu' ), 'Choose your dishes' ),
				'step1_text'  => array( 'textarea', __( 'Step 1: text', 'kalapu' ), 'Pick your sides, sauces and sizes as you go.' ),
				'step2_title' => array( 'text', __( 'Step 2: title', 'kalapu' ), 'Pick a time' ),
				'step2_text'  => array( 'textarea', __( 'Step 2: text', 'kalapu' ), 'Have it delivered or collect it, today or on a later date.' ),
				'step3_title' => array( 'text', __( 'Step 3: title', 'kalapu' ), 'We cook it fresh' ),
				'step3_text'  => array( 'textarea', __( 'Step 3: text', 'kalapu' ), 'Your order is prepared for the time you chose.' ),
			),
		),
		'gallery'  => array(
			__( 'Full page: Instagram gallery', 'kalapu' ),
			array(
				'insta_title'  => array( 'text', __( 'Title', 'kalapu' ), 'Follow our journey' ),
				'insta_handle' => array( 'text', __( 'Handle', 'kalapu' ), '@kalapu.srilanka' ),
				'insta_images' => array( 'gallery', __( 'Photos (section is hidden while empty)', 'kalapu' ), '' ),
			),
		),
		'contact'  => array(
			__( 'Contact details', 'kalapu' ),
			array(
				'phone'     => array( 'text', __( 'Phone', 'kalapu' ), '' ),
				'email'     => array( 'email', __( 'Email shown to visitors, and where the contact form sends messages', 'kalapu' ), '' ),
				'address'   => array( 'textarea', __( 'Address', 'kalapu' ), '' ),
				'hours'     => array( 'textarea', __( 'Opening hours', 'kalapu' ), '' ),
				'instagram' => array( 'url', __( 'Instagram link', 'kalapu' ), '' ),
				'facebook'  => array( 'url', __( 'Facebook link', 'kalapu' ), '' ),
				'whatsapp'  => array( 'text', __( 'WhatsApp number, with country code', 'kalapu' ), '' ),
				'wa_text'   => array( 'text', __( 'WhatsApp opening message (optional)', 'kalapu' ), '' ),
				'wa_float'  => array( 'checkbox', __( 'Show a floating WhatsApp button', 'kalapu' ), true ),
			),
		),
		'footer'   => array(
			__( 'Footer', 'kalapu' ),
			array(
				'footer_text'      => array( 'textarea', __( 'Short description', 'kalapu' ), 'Seafood from Kalpitiya, cooked in Colombo. Delivery and pickup only.' ),
				'footer_copyright' => array( 'text', __( 'Copyright holder', 'kalapu' ), 'KALAPU' ),
			),
		),
		'shop'     => array(
			__( 'Shop and checkout', 'kalapu' ),
			array(
				'notice'       => array( 'text', __( 'Message above the header (empty = hidden)', 'kalapu' ), '' ),
				'currency_rs'  => array( 'checkbox', __( 'Show rupee prices as "Rs."', 'kalapu' ), true ),
				'ask_district' => array( 'checkbox', __( 'Ask for province and district at checkout (optional for the customer)', 'kalapu' ), true ),
			),
		),
	);
	// Labels are translated, so only keep the list once translations may load.
	if ( did_action( 'init' ) ) {
		$cache = $settings;
	}
	return $settings;
}

/**
 * Read a setting.
 *
 * @param string $key Key from kalapu_settings().
 * @return mixed
 */
function kalapu_opt( $key ) {
	$default = null;
	foreach ( kalapu_settings() as $section ) {
		if ( isset( $section[1][ $key ] ) ) {
			$default = $section[1][ $key ][2];
			break;
		}
	}
	return get_theme_mod( "kalapu_$key", $default );
}
