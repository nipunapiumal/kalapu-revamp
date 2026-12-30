<?php
/**
 * Home: categories as a list with a photo that follows the choice.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_terms = kalapu_categories();
if ( ! $kalapu_terms ) {
	return;
}
?>
<section class="cats wrap" aria-labelledby="cats-title">
	<h2 id="cats-title" class="reveal"><?php kalapu_text( 'cats_title' ); ?></h2>
	<ul class="cats__list">
		<?php foreach ( $kalapu_terms as $kalapu_i => $kalapu_term ) : ?>
			<li<?php echo $kalapu_i ? '' : ' class="is-on"'; ?>>
				<a href="<?php echo esc_url( get_term_link( $kalapu_term ) ); ?>">
					<span class="cats__name"><?php echo esc_html( $kalapu_term->name ); ?></span>
					<span class="cats__photo"><?php kalapu_category_image( $kalapu_term, array( 'sizes' => '(min-width: 900px) 36vw, 72px' ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
