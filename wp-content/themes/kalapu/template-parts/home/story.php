<?php
/**
 * Home: story.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_url = kalapu_opt( 'story_url' ) ? kalapu_opt( 'story_url' ) : kalapu_template_url( 'templates/about.php' );
?>
<section class="story" aria-labelledby="story-title">
	<div class="story__photo"><?php kalapu_photo( 'story_image', 'story', array( 'sizes' => '(min-width: 900px) 55vw, 100vw' ) ); ?></div>
	<div class="story__text">
		<h2 id="story-title" class="reveal"><?php kalapu_text( 'story_title' ); ?></h2>
		<p class="reveal"><?php kalapu_text( 'story_text' ); ?></p>
		<?php if ( $kalapu_url && kalapu_opt( 'story_link' ) ) : ?>
			<p class="reveal"><a class="text-link" href="<?php echo esc_url( $kalapu_url ); ?>"><?php echo esc_html( kalapu_opt( 'story_link' ) ); ?><?php kalapu_icon( 'arrow' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
