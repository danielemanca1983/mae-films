<?php
/**
 * Contact form block. Submissions go to the mae-films/v1/contact REST route (inc/contact.php).
 *
 * @package mae-films
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$mae_types   = array_filter( array_map( 'trim', explode( "\n", (string) $attributes['projectTypes'] ) ) );
$mae_to      = sanitize_email( (string) $attributes['recipient'] );
$mae_uid     = wp_unique_id( 'mae-form-' );
$mae_ids     = array(
	'name'    => $mae_uid . '-name',
	'email'   => $mae_uid . '-email',
	'type'    => $mae_uid . '-type',
	'message' => $mae_uid . '-message',
);
$mae_payload = array(
	'endpoint' => esc_url_raw( rest_url( 'mae-films/v1/contact' ) ),
	'to'       => $mae_to,
	'sig'      => mae_films_contact_sig( $mae_to ),
	'thanks'   => array(
		'eyebrow' => __( 'Message sent', 'mae-films' ),
		'heading' => (string) $attributes['thanksHeading'],
		'text'    => (string) $attributes['thanksText'],
	),
	'msg'      => array(
		'name'    => __( 'Please add your name.', 'mae-films' ),
		'email'   => __( 'Please add a valid email address.', 'mae-films' ),
		'type'    => __( 'Please choose a project type.', 'mae-films' ),
		'message' => __( 'Please tell me a little about the project.', 'mae-films' ),
		'check'   => __( 'Please check the highlighted fields.', 'mae-films' ),
		'sending' => __( 'Sending…', 'mae-films' ),
		'failed'  => __( 'Something went wrong and the message was not sent. Please try again, or use the email address instead.', 'mae-films' ),
	),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mae-contact' ) ); ?>>
	<form class="form" method="post" novalidate data-config="<?php echo esc_attr( wp_json_encode( $mae_payload ) ); ?>">
		<div class="form__row">
			<div class="field">
				<label class="mono" for="<?php echo esc_attr( $mae_ids['name'] ); ?>"><?php esc_html_e( 'Name', 'mae-films' ); ?></label>
				<input id="<?php echo esc_attr( $mae_ids['name'] ); ?>" name="name" data-rule="name" type="text" autocomplete="name" required aria-describedby="<?php echo esc_attr( $mae_ids['name'] ); ?>-err">
				<span class="field__error" id="<?php echo esc_attr( $mae_ids['name'] ); ?>-err"></span>
			</div>
			<div class="field">
				<label class="mono" for="<?php echo esc_attr( $mae_ids['email'] ); ?>"><?php esc_html_e( 'Email', 'mae-films' ); ?></label>
				<input id="<?php echo esc_attr( $mae_ids['email'] ); ?>" name="email" data-rule="email" type="email" autocomplete="email" required aria-describedby="<?php echo esc_attr( $mae_ids['email'] ); ?>-err">
				<span class="field__error" id="<?php echo esc_attr( $mae_ids['email'] ); ?>-err"></span>
			</div>
		</div>
		<?php if ( $mae_types ) : ?>
		<div class="field">
			<label class="mono" for="<?php echo esc_attr( $mae_ids['type'] ); ?>"><?php esc_html_e( 'Project type', 'mae-films' ); ?></label>
			<select id="<?php echo esc_attr( $mae_ids['type'] ); ?>" name="project_type" data-rule="type" required aria-describedby="<?php echo esc_attr( $mae_ids['type'] ); ?>-err">
				<option value=""><?php esc_html_e( 'Choose one', 'mae-films' ); ?></option>
				<?php foreach ( $mae_types as $mae_type ) : ?>
					<option><?php echo esc_html( $mae_type ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="field__error" id="<?php echo esc_attr( $mae_ids['type'] ); ?>-err"></span>
		</div>
		<?php endif; ?>
		<div class="field">
			<label class="mono" for="<?php echo esc_attr( $mae_ids['message'] ); ?>"><?php esc_html_e( 'Message', 'mae-films' ); ?></label>
			<textarea id="<?php echo esc_attr( $mae_ids['message'] ); ?>" name="message" data-rule="message" rows="5" required aria-describedby="<?php echo esc_attr( $mae_ids['message'] ); ?>-err"></textarea>
			<span class="field__error" id="<?php echo esc_attr( $mae_ids['message'] ); ?>-err"></span>
		</div>
		<div class="form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $mae_uid ); ?>-gotcha"><?php esc_html_e( 'Leave this empty', 'mae-films' ); ?></label>
			<input id="<?php echo esc_attr( $mae_uid ); ?>-gotcha" name="_gotcha" type="text" tabindex="-1" autocomplete="off">
		</div>
		<div class="form__foot">
			<button class="btn btn--primary" type="submit"><?php echo esc_html( $attributes['buttonLabel'] ); ?></button>
			<p class="form__status" role="status" aria-live="polite"></p>
		</div>
	</form>
</div>
