<?php
/**
 * Footer.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer">
	<?php kalapu_wave(); ?>
	<div class="wrap site-footer__in">
		<div class="site-footer__brand">
			<?php kalapu_logo(); ?>
			<p><?php kalapu_text( 'footer_text' ); ?></p>
			<div class="social"><?php kalapu_social(); ?></div>
		</div>
		<?php
		foreach ( array(
			'footer' => __( 'Explore', 'kalapu' ),
			'legal'  => __( 'Information', 'kalapu' ),
		) as $kalapu_location => $kalapu_title ) :
			if ( has_nav_menu( $kalapu_location ) ) :
				?>
				<nav aria-label="<?php echo esc_attr( $kalapu_title ); ?>">
					<h2><?php echo esc_html( $kalapu_title ); ?></h2>
					<?php kalapu_nav( $kalapu_location ); ?>
				</nav>
				<?php
			endif;
		endforeach;
		?>
		<div class="site-footer__contact">
			<h2><?php esc_html_e( 'Get in touch', 'kalapu' ); ?></h2>
			<?php kalapu_contact_list(); ?>
		</div>
	</div>
	<p class="site-footer__legal wrap">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . kalapu_opt( 'footer_copyright' ) ); ?></p>
</footer>

<?php if ( kalapu_opt( 'wa_float' ) && kalapu_whatsapp_url() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( kalapu_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Message us on WhatsApp', 'kalapu' ); ?>"><?php kalapu_icon( 'whatsapp' ); ?></a>
<?php endif; ?>

<?php
get_template_part( 'template-parts/drawers' );
wp_footer();
?>
</body>
</html>
