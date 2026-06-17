<?php
/**
 * Authica – Email Verification (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No hooks beyond admin_menu
 * - No reads/writes or AJAX
 * - All controls disabled
 * - Upgrade buttons link to pricing page
 */

defined( 'ABSPATH' ) || exit;

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_email_verification_render_selectbox' ) ) {
	/**
	 * Render Email Verification selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_email_verification_render_selectbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_selectbox( $args );
	}
}

if ( ! function_exists( 'authica_email_verification_render_numberbox' ) ) {
	/**
	 * Render Email Verification numberbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_email_verification_render_numberbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-numberbox-30-disabled' : 'authica-ui-numberbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_numberbox( $args );
	}
}


if ( ! function_exists( 'authica_email_verification_render_table_checkbox' ) ) {
	/**
	 * Render a disabled UI Core checkbox for the demo unverified users table.
	 *
	 * @param array<string, mixed> $args Checkbox args.
	 */
	function authica_email_verification_render_table_checkbox( array $args ): void {
		$label         = isset( $args['label'] ) ? (string) $args['label'] : '';
		$input_classes = isset( $args['input_classes'] ) && is_array( $args['input_classes'] ) ? $args['input_classes'] : array();
		?>
		<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-email-verification-table-check', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
			<input type="checkbox" class="<?php echo esc_attr( implode( ' ', array_filter( array_map( 'trim', $input_classes ) ) ) ); ?>" disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr( $label ); ?>" />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text screen-reader-text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
	}
}
// Register Email Verification under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica',
		__( 'Email Verification', 'authica' ),
		__( 'Email Verification', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
		'manage_options',
		'authica-email_verification',
		'authica_email_verification_placeholder_render'
	);
}, 20 );

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-email_verification"] { display:none !important; }
		</style>';
} );

add_action( 'admin_enqueue_scripts', 'authica_email_verification_demo_admin_enqueue' );

function authica_email_verification_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-email_verification' ) ) {
		return;
	}

	$style_rel  = 'includes/demo/authica-email-verification.css';
	$style_path = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url  = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel = 'includes/demo/authica-email-verification.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-email-verification-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-email-verification-demo', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

// Render visual-only, disabled UI (single shared UI Core scope).
function authica_email_verification_placeholder_render() {
	$wrapper_classes       = array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--email-verification',
		'authica-dashboard-preload',
		'authica-saas-page--demo',
		'is-free',
	);
	$demo_unverified_users = array(
		array(
			'ID'              => 101,
			'user_login'      => 'jordan',
			'user_email'      => 'jordan@example.test',
			'user_registered' => '2026-03-21 19:18:00',
		),
		array(
			'ID'              => 102,
			'user_login'      => 'sam',
			'user_email'      => 'sam@example.test',
			'user_registered' => '2026-03-20 10:42:00',
		),
		array(
			'ID'              => 103,
			'user_login'      => 'studio-admin',
			'user_email'      => 'studio@example.test',
			'user_registered' => '2026-03-18 08:11:00',
		),
	);
	$pagesize_options      = array(
		'10'  => '10',
		'50'  => '50',
		'100' => '100',
		'250' => '250',
		'500' => '500',
	);
	?>
	<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
		<div class="authica-email-verification-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Email Verification', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-email-verification-pagehead__subtitle"><?php esc_html_e( 'Email Verification helps protect your site by requiring users to confirm their email address before they can log in. When enabled, new users receive a unique verification link via email after registering. Their account will remain inactive until they verify their address. This prevents fake registrations, increases security, and ensures you always have a working email on file.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-email-verification-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-email-verification-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-email-verification-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( 'https://authica.net/email-verification-2/' ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-email-verification-back-button' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					draggable="false"
				>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<div class="authica-email-verification-stack">
			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-email-verification-card' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-email-verification-form">
						<div class="authica-email-verification-field authica-email-verification-field--toggle">
							<div class="authica-email-verification-field__label-wrap">
								<label for="authica_email_verification_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Email Verification', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-email-verification-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
									<input type="checkbox" id="authica_email_verification_enabled" disabled aria-disabled="true" />
									<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
									<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Email Verification', 'authica' ); ?></span>
								</label>
							</div>
						</div>

						<div class="authica-email-verification-field">
							<div class="authica-email-verification-field__label-wrap">
								<label for="authica_email_verification_subject" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Verification Email Subject', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
									<input type="text" id="authica_email_verification_subject" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" value="<?php echo esc_attr__( 'Verify your email address', 'authica' ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
								</span>
							</div>
						</div>

						<div class="authica-email-verification-field authica-email-verification-field--textarea">
							<div class="authica-email-verification-field__label-wrap">
								<label for="authica_email_verification_message" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Verification Email Message', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<div class="authica-ui-control-shell authica-ui-textarea-shell authica-is-disabled">
									<textarea id="authica_email_verification_message" rows="3" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textarea-70-disabled' ) ); ?> authica-is-disabled" data-authica-ui-token="authica-ui-textarea-70-disabled" disabled aria-disabled="true"><?php echo esc_textarea( __( 'Hi {user_login}, please click the link below to verify your email: {verification_link}', 'authica' ) ); ?></textarea>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-email-verification-field__help' ) ) ); ?>"><?php esc_html_e( 'Available tags: {site_name}, {user_login}, {verification_link}', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-email-verification-field authica-email-verification-field--inline">
							<div class="authica-email-verification-field__label-wrap">
								<label for="authica_email_verification_expiry" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Verification Link Expiry', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<div class="authica-email-verification-inline-control">
									<?php
									authica_email_verification_render_numberbox(
										array(
											'id'              => 'authica_email_verification_expiry',
											'value'           => '24',
											'disabled'        => true,
											'wrapper_classes' => array( 'authica-email-verification-numberbox' ),
										)
									);
									?>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-email-verification-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'hours', 'authica' ); ?></span>
								</div>
							</div>
						</div>

						<div class="authica-email-verification-field authica-email-verification-field--toggle">
							<div class="authica-email-verification-field__label-wrap">
								<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Allow Resend Verification Email', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-email-verification-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
									<input type="checkbox" disabled aria-disabled="true" />
									<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
									<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Allow Resend Verification Email', 'authica' ); ?></span>
								</label>
							</div>
						</div>

						<div class="authica-email-verification-field authica-email-verification-field--inline">
							<div class="authica-email-verification-field__label-wrap">
								<label for="authica_email_verification_resend_cooldown" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-email-verification-field__label' ) ) ); ?>"><?php esc_html_e( 'Resend Cooldown', 'authica' ); ?></label>
							</div>
							<div class="authica-email-verification-field__control">
								<div class="authica-email-verification-inline-control">
									<?php
									authica_email_verification_render_numberbox(
										array(
											'id'              => 'authica_email_verification_resend_cooldown',
											'value'           => '10',
											'disabled'        => true,
											'wrapper_classes' => array( 'authica-email-verification-numberbox' ),
										)
									);
									?>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-email-verification-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-email-verification-card', 'authica-email-verification-card--table' ) ) ); ?>">
				<div class="authica-ui-card__head">
					<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Unverified Users', 'authica' ); ?></h2>
				</div>
				<div class="authica-ui-card__body">
					<div class="authica-email-verification-toolbar authica-email-verification-toolbar--top authica-ui-elements-button-scope authica-is-disabled" data-table="authica-unverified-users-table-demo" aria-disabled="true">
						<div class="authica-email-verification-toolbar__left">
							<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-delrows', 'authica-email-verification-delete-selected' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Delete selected', 'authica' ); ?>" disabled aria-disabled="true">
								<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span>
								<span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
							</button>
						</div>
					</div>

					<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-default-disabled', array( 'authica-email-verification-table-shell' ) ) ); ?> authica-is-disabled">
						<table id="authica-unverified-users-table-demo" class="authica-ui-table" aria-label="<?php esc_attr_e( 'Unverified Users', 'authica' ); ?>">
							<thead>
								<tr>
									<th class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-heading', array( 'authica-email-verification-table__check-col' ) ) ); ?>">
										<?php
										authica_email_verification_render_table_checkbox(
											array(
												'label'         => __( 'Select all', 'authica' ),
												'input_classes' => array( 'authica-email-verification-headcheck' ),
											)
										);
										?>
									</th>
									<th class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Username', 'authica' ); ?></th>
									<th class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Email', 'authica' ); ?></th>
									<th class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Registered', 'authica' ); ?></th>
									<th class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-table-heading', array( 'authica-email-verification-table__actions-col' ) ) ); ?>"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $demo_unverified_users as $user ) : ?>
									<?php
									$registered = date_i18n( 'Y-m-d H:i', strtotime( (string) $user['user_registered'] ) );
									$menu_id    = 'authica-email-verification-demo-menu-' . (int) $user['ID'];
									?>
									<tr data-user-id="<?php echo esc_attr( (int) $user['ID'] ); ?>">
										<td class="authica-email-verification-table__check-cell">
											<?php
											authica_email_verification_render_table_checkbox(
												array(
													'label'         => sprintf(
														/* translators: %s: user login. */
														__( 'Select %s', 'authica' ),
														(string) $user['user_login']
													),
													'input_classes' => array( 'authica-email-verification-check' ),
												)
											);
											?>
										</td>
										<td><?php echo esc_html( (string) $user['user_login'] ); ?></td>
										<td><?php echo esc_html( (string) $user['user_email'] ); ?></td>
										<td><span class="authica-email-verification-registered-value"><?php echo esc_html( $registered ); ?></span></td>
										<td class="authica-email-verification-table__actions-cell">
											<div class="authica-ui-control-shell authica-ui-menu-demo authica-ui-select-demo authica-email-verification-menu authica-is-disabled" data-authica-ui-dropdown data-authica-ui-menu-popup="1" data-authica-ui-popup-align="right" data-authica-ui-token="authica-ui-menu-button-30-disabled">
												<button
													type="button"
													class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-menu-button-30-disabled', array( 'authica-ui-dropdown-trigger' ) ) ); ?>"
													title="<?php esc_attr_e( 'Actions', 'authica' ); ?>"
													aria-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>"
													aria-haspopup="menu"
													aria-expanded="false"
													aria-controls="<?php echo esc_attr( $menu_id ); ?>"
													disabled
													aria-disabled="true"
												>
													<span class="authica-ui-menu-btn__line"></span>
													<span class="authica-ui-menu-btn__line"></span>
													<span class="authica-ui-menu-btn__line"></span>
												</button>
												<div class="authica-ui-select-demo__menu authica-email-verification-menu__menu" id="<?php echo esc_attr( $menu_id ); ?>" role="menu" hidden>
													<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem" tabindex="-1"><?php esc_html_e( 'Resend Email', 'authica' ); ?></button>
													<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem" tabindex="-1"><?php esc_html_e( 'Manually Verify User', 'authica' ); ?></button>
													<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option authica-ui-menu-demo__option--danger" role="menuitem" tabindex="-1"><?php esc_html_e( 'Delete User', 'authica' ); ?></button>
												</div>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>

					<div class="authica-email-verification-toolbar" data-table="authica-unverified-users-table-demo">
						<div class="authica-email-verification-toolbar__right" data-table="authica-unverified-users-table-demo">
							<div class="authica-email-verification-pagesize-wrap <?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>">
								<span class="authica-email-verification-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
								<?php
								authica_email_verification_render_selectbox(
									array(
										'options'         => $pagesize_options,
										'current'         => '50',
										'disabled'        => true,
										'menu_id'         => 'authica-email-verification-pagesize-menu-demo',
										'wrapper_classes' => array( 'authica-email-verification-pagesize', 'authica-email-verification-pagesize-select' ),
									)
								);
								?>
							</div>
							<div class="authica-email-verification-nav authica-ui-elements-button-scope">
								<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-email-verification-nav__button' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button>
								<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-email-verification-pageinfo' ) ) ); ?>">1/1</span>
								<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-email-verification-nav__button' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>


		<div class="authica-email-verification-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-email-verification-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
			</a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-email-verification-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
			</a>
		</div>
	</div>
	<?php
}
