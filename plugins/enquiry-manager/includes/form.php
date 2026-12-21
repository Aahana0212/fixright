<?php
// The [enquiry_form] shortcode. It prints the form; assets/form.js sends it.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function em_register_assets() {
	$form_js  = EM_PATH . 'assets/form.js';
	$form_css = EM_PATH . 'assets/form.css';

	// form.js must run before Alpine, because Alpine looks for our component when it starts.
	wp_register_script( 'em-form', EM_URL . 'assets/form.js', array(), filemtime( $form_js ), true );
	wp_register_script( 'em-alpine', EM_URL . 'assets/alpine.min.js', array( 'em-form' ), '3', true );
	wp_register_style( 'em-form', EM_URL . 'assets/form.css', array(), filemtime( $form_css ) );

	// Give the JavaScript the API address and a security token (nonce).
	wp_localize_script(
		'em-form',
		'enquiryManager',
		array(
			'url'   => rest_url( 'enquiry-manager/v1/enquiries' ),
			'nonce' => wp_create_nonce( 'wp_rest' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'em_register_assets' );

function em_form_shortcode() {
	// Load the files only on pages that really show the form.
	wp_enqueue_script( 'em-alpine' );
	wp_enqueue_style( 'em-form' );

	// A link such as /contact/?enquire_for=12 selects service 12.
	$selected = isset( $_GET['enquire_for'] ) ? absint( $_GET['enquire_for'] ) : 0;

	// A shortcode must RETURN its HTML, so collect the output instead of printing it.
	ob_start();
	?>
	<form class="em-form" x-data="enquiryForm" @submit.prevent="submit" novalidate>
		<div x-show="!sent">
			<p class="em-field">
				<label for="em-name">Your name</label>
				<input id="em-name" name="name" type="text" maxlength="100" autocomplete="name"
					:aria-invalid="!!errors.name" aria-describedby="em-name-error">
				<span id="em-name-error" class="em-error" x-text="errors.name"></span>
			</p>
			<p class="em-field">
				<label for="em-email">Email</label>
				<input id="em-email" name="email" type="email" maxlength="100" autocomplete="email"
					:aria-invalid="!!errors.email" aria-describedby="em-email-error">
				<span id="em-email-error" class="em-error" x-text="errors.email"></span>
			</p>
			<p class="em-field">
				<label for="em-phone">Phone</label>
				<input id="em-phone" name="phone" type="tel" maxlength="20" autocomplete="tel"
					:aria-invalid="!!errors.phone" aria-describedby="em-phone-error">
				<span id="em-phone-error" class="em-error" x-text="errors.phone"></span>
			</p>
			<p class="em-field">
				<label for="em-service">Service</label>
				<select id="em-service" name="service" :aria-invalid="!!errors.service" aria-describedby="em-service-error">
					<option value="">Choose a service</option>
					<?php foreach ( em_get_services() as $service ) : ?>
						<option value="<?php echo esc_attr( $service->ID ); ?>" <?php selected( $selected, $service->ID ); ?>>
							<?php echo esc_html( $service->post_title ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span id="em-service-error" class="em-error" x-text="errors.service"></span>
			</p>
			<p class="em-field">
				<label for="em-message">What do you need help with?</label>
				<textarea id="em-message" name="message" rows="5" maxlength="2000"
					:aria-invalid="!!errors.message" aria-describedby="em-message-error"></textarea>
				<span id="em-message-error" class="em-error" x-text="errors.message"></span>
			</p>

			<?php // Honeypot: people cannot see this field, but spam bots fill it in. ?>
			<div class="em-trap" aria-hidden="true">
				<label>Leave this empty <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
			</div>

			<p class="em-error" role="alert" x-text="problem"></p>
			<button type="submit" :disabled="sending" x-text="sending ? 'Sending…' : 'Send enquiry'">Send enquiry</button>
		</div>
		<div role="status">
			<p class="em-success" x-show="sent" style="display:none">Enquiry sent. We will contact you soon.</p>
		</div>
		<noscript>Please turn on JavaScript to use this form.</noscript>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'enquiry_form', 'em_form_shortcode' );
