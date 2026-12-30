<?php
/**
 * Template Name: Contact
 *
 * Details come from Appearance > Customize > KALAPU > Contact details.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		kalapu_page_head( get_the_title() );
		?>
		<div class="contact wrap">
			<div class="contact__info">
				<div class="entry"><?php the_content(); ?></div>
				<?php kalapu_contact_list(); ?>
				<div class="social"><?php kalapu_social(); ?></div>
			</div>
			<?php kalapu_contact_form(); ?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
