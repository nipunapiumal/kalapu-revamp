<?php
/**
 * Home: opening.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_video = wp_get_attachment_url( (int) kalapu_opt( 'hero_video' ) );
?>
<section class="hero">
	<div class="hero__media">
		<?php
		kalapu_photo(
			'hero_image',
			'hero',
			array(
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		if ( $kalapu_video ) :
			// The script sets the source on wide screens only, so phones never download it.
			?>
			<video muted loop playsinline preload="none" aria-hidden="true" tabindex="-1" data-src="<?php echo esc_url( $kalapu_video ); ?>"></video>
		<?php endif; ?>
	</div>
	<div class="hero__text wrap">
		<h1 class="reveal"><?php kalapu_text( 'hero_title' ); ?></h1>
		<p class="reveal"><?php kalapu_text( 'hero_text' ); ?></p>
		<?php if ( kalapu_opt( 'hero_button' ) ) : ?>
			<p class="reveal"><a class="button" href="<?php echo esc_url( kalapu_opt( 'hero_url' ) ? kalapu_opt( 'hero_url' ) : kalapu_menu_url() ); ?>"><?php echo esc_html( kalapu_opt( 'hero_button' ) ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php kalapu_wave(); ?>
</section>
