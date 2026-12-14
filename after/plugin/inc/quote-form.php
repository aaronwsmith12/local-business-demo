<?php
/** Quote form. Elementor's own form widget needs Pro, so this is a small one that stores requests in wp-admin. */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'quote_request',
			array(
				'labels'          => array( 'name' => 'Quote requests', 'singular_name' => 'Quote request' ),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'page', // Editors and admins only.
				'map_meta_cap'    => true,
			)
		);
	}
);

add_shortcode(
	'fernhollow_quote',
	function () {
		$status = isset( $_GET['quote'] ) ? sanitize_key( $_GET['quote'] ) : '';
		ob_start();
		if ( 'sent' === $status ) {
			echo '<p class="fh-notice" role="status">Thanks. We have your request and will reply within one working day.</p>';
		} elseif ( 'error' === $status ) {
			echo '<p class="fh-notice fh-notice--error" role="alert">Please fill in your name, a valid email address and a short message.</p>';
		}
		?>
		<form class="fh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="fernhollow_quote">
			<?php wp_nonce_field( 'fernhollow_quote', 'fh_nonce' ); ?>
			<p><label for="fh-name">Your name</label><input id="fh-name" name="fh_name" required autocomplete="name"></p>
			<p><label for="fh-email">Email</label><input id="fh-email" name="fh_email" type="email" required autocomplete="email"></p>
			<p><label for="fh-service">What do you need?</label>
				<select id="fh-service" name="fh_service">
					<?php foreach ( fernhollow_service_posts() as $service ) : ?>
						<option><?php echo esc_html( get_the_title( $service ) ); ?></option>
					<?php endforeach; ?>
					<option>Not sure yet</option>
				</select></p>
			<p><label for="fh-message">Tell us about your garden</label><textarea id="fh-message" name="fh_message" rows="5" required></textarea></p>
			<p class="fh-hp" aria-hidden="true"><label>Leave this empty<input name="fh_website" tabindex="-1" autocomplete="off"></label></p>
			<button type="submit">Send request</button>
		</form>
		<?php
		return ob_get_clean();
	}
);

function fernhollow_handle_quote() {
	$back = get_permalink( get_page_by_path( 'contact' ) );

	if ( ! isset( $_POST['fh_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fh_nonce'] ), 'fernhollow_quote' ) ) {
		wp_die( 'This form has expired. Please go back, reload the page and try again.', '', array( 'response' => 403, 'back_link' => true ) );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['fh_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['fh_email'] ?? '' ) );
	$service = sanitize_text_field( wp_unslash( $_POST['fh_service'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['fh_message'] ?? '' ) );

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( add_query_arg( 'quote', 'error', $back ) . '#quote' );
		exit;
	}

	// The hidden field is only ever filled in by bots. Say thanks and store nothing.
	if ( empty( $_POST['fh_website'] ) ) {
		$body = "Service: $service\nEmail: $email\n\n$message";
		wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'quote_request',
					'post_status'  => 'private',
					'post_title'   => "$name, $service",
					'post_content' => esc_html( $body ),
				)
			)
		);
		wp_mail( get_option( 'admin_email' ), 'New quote request', $body, array( "Reply-To: $email" ) );
	}

	wp_safe_redirect( add_query_arg( 'quote', 'sent', $back ) . '#quote' );
	exit;
}
add_action( 'admin_post_fernhollow_quote', 'fernhollow_handle_quote' );
add_action( 'admin_post_nopriv_fernhollow_quote', 'fernhollow_handle_quote' );
