<?php
/**
 * Contact form. Messages go by email and are not stored.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_kalapu_contact', 'kalapu_contact_send' );
add_action( 'admin_post_nopriv_kalapu_contact', 'kalapu_contact_send' );
/**
 * Handle a message.
 */
function kalapu_contact_send() {
	$back = kalapu_template_url( 'templates/contact.php' );
	$back = $back ? $back : home_url( '/' );
	$done = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'sent', $status, $back ) . '#contact-form' );
		exit;
	};
	if ( ! isset( $_POST['kalapu_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kalapu_nonce'] ), 'kalapu_contact' ) ) {
		$done( 'expired' );
	}
	$started = isset( $_POST['kalapu_time'] ) ? absint( $_POST['kalapu_time'] ) : 0;
	if ( ! empty( $_POST['website'] ) || time() - $started < 3 ) {
		$done( 'yes' ); // A robot. Say nothing useful.
	}
	$name    = isset( $_POST['your_name'] ) ? sanitize_text_field( wp_unslash( $_POST['your_name'] ) ) : '';
	$email   = isset( $_POST['your_email'] ) ? sanitize_email( wp_unslash( $_POST['your_email'] ) ) : '';
	$phone   = isset( $_POST['your_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['your_phone'] ) ) : '';
	$message = isset( $_POST['your_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['your_message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) || strlen( $message ) < 5 || strlen( $message ) > 5000 ) {
		$done( 'check' );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'kalapu_contact_' . substr( wp_hash( $ip ), 0, 20 );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		$done( 'wait' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$to   = is_email( kalapu_opt( 'email' ) ) ? kalapu_opt( 'email' ) : get_option( 'admin_email' );
	$name = substr( str_replace( array( '"', '<', '>', ',' ), '', $name ), 0, 80 );
	$sent = wp_mail(
		$to,
		/* translators: 1: site, 2: sender. */
		sprintf( __( '[%1$s] Message from %2$s', 'kalapu' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name ),
		$message . "\n\n--\n$name\n$email" . ( $phone ? "\n$phone" : '' ),
		array( "Reply-To: $name <$email>" )
	);
	$done( $sent ? 'yes' : 'failed' );
}

/**
 * Print the form.
 */
function kalapu_contact_form() {
	$texts  = array(
		'yes'     => __( 'Thank you. Your message is on its way to us.', 'kalapu' ),
		'expired' => __( 'This page was open for a long time. Please send your message again.', 'kalapu' ),
		'check'   => __( 'Please fill in your name, a valid email address and a message.', 'kalapu' ),
		'wait'    => __( 'You have sent several messages already. Please call us or try again in an hour.', 'kalapu' ),
		'failed'  => __( 'Your message could not be sent. Please call us instead.', 'kalapu' ),
	);
	$status = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<form class="contact-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( isset( $texts[ $status ] ) ) : ?>
			<p class="note<?php echo 'yes' === $status ? '' : ' note--bad'; ?>" role="<?php echo 'yes' === $status ? 'status' : 'alert'; ?>"><?php echo esc_html( $texts[ $status ] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="kalapu_contact">
		<input type="hidden" name="kalapu_time" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'kalapu_contact', 'kalapu_nonce', false ); ?>
		<p class="trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<p><label for="c-name"><?php esc_html_e( 'Your name', 'kalapu' ); ?></label><input id="c-name" name="your_name" type="text" required maxlength="80" autocomplete="name"></p>
		<p><label for="c-email"><?php esc_html_e( 'Email', 'kalapu' ); ?></label><input id="c-email" name="your_email" type="email" required autocomplete="email"></p>
		<p><label for="c-phone"><?php esc_html_e( 'Phone (optional)', 'kalapu' ); ?></label><input id="c-phone" name="your_phone" type="tel" maxlength="30" autocomplete="tel"></p>
		<p><label for="c-message"><?php esc_html_e( 'Message', 'kalapu' ); ?></label><textarea id="c-message" name="your_message" rows="6" required minlength="5" maxlength="5000"></textarea></p>
		<p><button type="submit" class="button"><?php esc_html_e( 'Send message', 'kalapu' ); ?></button></p>
	</form>
	<?php
}
