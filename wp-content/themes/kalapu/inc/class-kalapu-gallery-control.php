<?php
/**
 * Customizer control for choosing several photos.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores comma-separated attachment IDs.
 */
class Kalapu_Gallery_Control extends WP_Customize_Control {

	/**
	 * Type.
	 *
	 * @var string
	 */
	public $type = 'kalapu_gallery';

	/**
	 * Load the media picker.
	 */
	public function enqueue() {
		wp_enqueue_media();
		wp_enqueue_script( 'kalapu-gallery-control', get_theme_file_uri( 'assets/js/admin-gallery.js' ), array( 'jquery', 'customize-controls' ), kalapu_ver( 'assets/js/admin-gallery.js' ), true );
	}

	/**
	 * Print the control.
	 */
	public function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<div class="kalapu-gallery">
			<div class="kalapu-gallery__items" style="display:flex;flex-wrap:wrap;gap:4px;margin:8px 0">
				<?php
				foreach ( array_filter( explode( ',', (string) $this->value() ) ) as $id ) {
					echo wp_get_attachment_image( (int) $id, array( 60, 60 ) );
				}
				?>
			</div>
			<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>">
			<button type="button" class="button" data-pick><?php esc_html_e( 'Choose photos', 'kalapu' ); ?></button>
			<button type="button" class="button-link" data-clear><?php esc_html_e( 'Remove all', 'kalapu' ); ?></button>
		</div>
		<?php
	}
}
