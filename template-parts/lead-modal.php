<?php
/**
 * "Register your interest" popup, including the thank-you state.
 * Opened by any element with [data-open-lead].
 *
 * @package University_Theme
 */

$field = function ( $name, $label, $type = 'text', $options = array(), $extra = '' ) {
	$id = 'lead-' . $name;
	?>
	<div class="lead-field" data-field="<?php echo esc_attr( $name ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>">
			<?php echo esc_html( $label ); ?> <span class="req" aria-hidden="true">*</span>
		</label>
		<?php if ( 'select' === $type ) : ?>
			<span class="lead-select">
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" required aria-describedby="<?php echo esc_attr( $id ); ?>-error">
					<option value=""><?php esc_html_e( 'Select an option', 'university-theme' ); ?></option>
					<?php foreach ( $options as $value => $text ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $text ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo university_icon( 'chevron-d' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</span>
		<?php else : ?>
			<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( $type ); ?>" required aria-describedby="<?php echo esc_attr( $id ); ?>-error" <?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php endif; ?>
		<p class="lead-error" id="<?php echo esc_attr( $id ); ?>-error" hidden></p>
	</div>
	<?php
};

$levels = array();
$terms  = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
	)
);
if ( ! is_wp_error( $terms ) ) {
	foreach ( $terms as $term ) {
		$levels[ $term->slug ] = $term->name;
	}
}

$countries = array();
foreach ( array_keys( university_lead_locations() ) as $country ) {
	$countries[ $country ] = $country;
}
?>

<div class="lead-modal" id="lead-modal" hidden>
	<div class="lead-modal__backdrop" data-close-lead></div>

	<div class="lead-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="lead-modal-title" tabindex="-1">

		<header class="lead-modal__header">
			<h2 id="lead-modal-title"><?php esc_html_e( 'Register your interest', 'university-theme' ); ?></h2>
			<button type="button" class="lead-modal__close" data-close-lead>
				<span class="screen-reader-text"><?php esc_html_e( 'Close', 'university-theme' ); ?></span>
				<?php echo university_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
		</header>

		<div class="lead-modal__body">

			<form class="lead-form" id="lead-form" novalidate>

				<div class="lead-alert lead-alert--error" role="alert" hidden></div>

				<div class="lead-grid">
					<div class="lead-grid__full">
						<?php $field( 'enquiring_as', __( 'I am enquiring as', 'university-theme' ), 'select', university_lead_enquirer_options() ); ?>
					</div>

					<?php
					$field( 'level', __( 'Level of interest', 'university-theme' ), 'select', $levels );
					$field( 'programme', __( 'Programme of interest', 'university-theme' ), 'select' );
					$field( 'first_name', __( 'First name', 'university-theme' ), 'text', array(), 'autocomplete="given-name" maxlength="80"' );
					$field( 'last_name', __( 'Last name', 'university-theme' ), 'text', array(), 'autocomplete="family-name" maxlength="80"' );
					$field( 'country', __( 'Country', 'university-theme' ), 'select', $countries );
					$field( 'city', __( 'City', 'university-theme' ), 'select' );
					$field( 'phone', __( 'Phone number', 'university-theme' ), 'tel', array(), 'autocomplete="tel" inputmode="tel" value="+91 "' );
					$field( 'email', __( 'Email', 'university-theme' ), 'email', array(), 'autocomplete="email"' );
					?>
				</div>

				<div class="lead-hp" aria-hidden="true">
					<label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
				</div>

				<div class="lead-consent">
					<p>
						<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'university-theme' ); ?>
						<a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : '#' ); ?>"><?php esc_html_e( 'Privacy Policy', 'university-theme' ); ?></a>
					</p>
					<button type="submit" class="button button-primary button-sm" data-lead-submit><?php esc_html_e( 'Submit', 'university-theme' ); ?></button>
				</div>

			</form>

			<div class="lead-alert lead-alert--success" role="status" tabindex="-1" hidden>
				<?php echo university_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div>
					<p class="lead-alert__title"><?php esc_html_e( 'Thank you for registering your interest', 'university-theme' ); ?></p>
					<p><?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'university-theme' ); ?></p>
				</div>
			</div>

		</div>
	</div>
</div>
