<?php
/**
 * Authica – Hide WP Login (DEMO/Free Placeholder)
 * - Looks like PRO, but everything is disabled
 * - No settings registered, no rewrites or login hooks
 * - No saves; only passive get_option reads for display
 * - Uses your existing admin styles/classes
 */
defined('ABSPATH') || exit;

/* -----------------------------------------------------------
 * Tiny helpers (no side effects)
 * ----------------------------------------------------------- */
if ( ! function_exists('authica_demo_using_pretty_permalinks') ) {
	function authica_demo_using_pretty_permalinks(): bool {
		return (string) get_option('permalink_structure', '') !== '';
	}
}
if ( ! function_exists('authica_demo_login_base_url') ) {
	function authica_demo_login_base_url(): string {
		$slug = sanitize_title( (string) get_option('authica_public_login_slug', 'authica-login') );
		if ( authica_demo_using_pretty_permalinks() ) {
			return user_trailingslashit( home_url( '/' . ($slug ?: 'authica-login') ) );
		}
		// Plain permalinks: preview a virtual endpoint
		return add_query_arg( 'authica_login', '1', home_url( '/' ) );
	}
}
if ( ! function_exists('authica_demo_recovery_preview') ) {
	function authica_demo_recovery_preview(): string {
		// Preview only; not actually functional in DEMO
		return esc_url( home_url('/wp-login.php?authica-recovery=XXXX') );
	}
}

/* -----------------------------------------------------------
 * Admin Menu (visual-only)
 * ----------------------------------------------------------- */
// Register Hide WP Login under Authica (keeps it accessible by direct URL).
add_action('admin_menu', function () {
	add_submenu_page(
		'authica',
		__('Hide WP Login', 'authica'),
		__('Hide WP Login', 'authica') . ' ' . __('(Pro)', 'authica'),
		'manage_options',
		'authica-hide-login',
		'authica_hide_login_demo_render'
	);
}, 20);

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-hide-login"] { display:none !important; }
	</style>';
} );


/* -----------------------------------------------------------
 * Render disabled UI (mirrors PRO layout)
 * ----------------------------------------------------------- */
if ( ! function_exists( 'authica_hide_login_demo_render' ) ) {
	function authica_hide_login_demo_render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Display-only demo values (do NOT save).
		$is_pretty   = function_exists( 'authica_using_pretty_permalinks' )
			? authica_using_pretty_permalinks()
			: ( (string) get_option( 'permalink_structure', '' ) !== '' );

		$public_slug = sanitize_title( (string) get_option( 'authica_public_login_slug', 'authica-login' ) );
		if ( $public_slug === '' ) {
			$public_slug = 'authica-login';
		}

		$base_ui = function_exists( 'authica_login_base_url' )
			? authica_login_base_url()
			: ( $is_pretty ? user_trailingslashit( home_url( '/' . $public_slug ) ) : add_query_arg( 'authica_login', '1', home_url( '/' ) ) );

		$login_url = add_query_arg( 'show', 'login', $base_ui );
		$ui_login  = add_query_arg( 'show', 'login',    $base_ui );
		$ui_reg    = add_query_arg( 'show', 'register', $base_ui );
		$ui_lost   = add_query_arg( 'show', 'lostpass', $base_ui );

		// Demo-only placeholders.
		$demo_enabled = false;
		$demo_mode    = '404';
		$demo_page_id = 0;

		// Recovery URL demo placeholder (looks real, but is not functional).
		$recovery_url = site_url( 'wp-login.php?authica-recovery=XXXXXXXXXXXXXXX', 'login' );

		$back_url    = admin_url( 'admin.php?page=authica-dashboard' );
		$upgrade_url = admin_url( 'admin.php?page=authica-pricing' );
		?>
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--demo">
			<div class="authica-saas-header authica-saas-pagehead">
				<div class="authica-saas-header__left authica-saas-pagehead__left">
					<div class="authica-saas-pagehead__text">
                    <h1 class="authica-saas-pagehead__title authica-saas-title--lock">
                        <?php esc_html_e( 'Hide WordPress Login', 'authica' ); ?>
                        <span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
                    </h1>

						<p class="authica-saas-pagehead__subtitle">
							<?php esc_html_e(
								'Hide WP Login blocks direct access to wp-login.php and logged-out wp-admin redirects. Choose whether blocked requests should return a stealthy 404 or redirect to a custom page.',
								'authica'
							); ?>
							<br>
							<strong><?php esc_html_e( 'Current Authica login URL:', 'authica' ); ?></strong>
							<a href="<?php echo esc_url( $login_url ); ?>" target="_blank" rel="noopener">
								<?php echo esc_html( $login_url ); ?>
							</a>
                            <br>
                            <strong>
                                <?php esc_html_e(
                                    'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
                                    'authica'
                                ); ?>
                            </strong>
						</p>
					</div>
				</div>

				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
					   href="<?php echo esc_url( $back_url ); ?>"
					   aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					   title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
						<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
					</a>
				</div>
			</div>

			<div class="authica-saas-stack">
				<!-- Single combined card (plain, like Email Verification) -->
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_hide_login_enabled_demo"><?php esc_html_e( 'Enable Hide Login', 'authica' ); ?></label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										   id="authica_hide_login_enabled_demo"
										   <?php checked( $demo_enabled ); ?>
										   disabled />
									<?php esc_html_e( 'Enable protection', 'authica' ); ?>
								</label>

								<p class="authica-saas-help">
									<?php esc_html_e( 'Blocks core login endpoints. Use the recovery URL below to temporarily allow wp-login.php in your browser.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_wp_login_block_mode_demo"><?php esc_html_e( 'When blocked, respond with', 'authica' ); ?></label>
							</th>
							<td>
								<select id="authica_wp_login_block_mode_demo" disabled>
									<option value="404" <?php selected( $demo_mode, '404' ); ?>>
										<?php esc_html_e( 'Send 404 (recommended)', 'authica' ); ?>
									</option>
									<option value="page" <?php selected( $demo_mode, 'page' ); ?>>
										<?php esc_html_e( 'Redirect to custom page', 'authica' ); ?>
									</option>
								</select>

								<p class="authica-saas-help">
									<?php esc_html_e( '404 is stealthier; a custom page is useful for a branded message.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_block_page_id_demo"><?php esc_html_e( 'Custom page (if selected above)', 'authica' ); ?></label>
							</th>
							<td>
								<?php
								$dropdown_html = wp_dropdown_pages( array(
									'name'              => 'authica_block_page_id_demo',
									'id'                => 'authica_block_page_id_demo',
									'selected'          => (int) $demo_page_id,
									'show_option_none'  => esc_html__( '— Select a page —', 'authica' ),
									'option_none_value' => 0,
									'echo'              => 0,
								) );

								// Inject disabled attribute (safe, since this is demo-only output).
								$dropdown_html = str_replace( '<select', '<select disabled', $dropdown_html );

								echo wp_kses(
									$dropdown_html,
									array(
										'select' => array(
											'name'     => true,
											'id'       => true,
											'class'    => true,
											'disabled' => true,
										),
										'option' => array(
											'value'    => true,
											'selected' => true,
										),
									)
								);
								?>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php esc_html_e( 'Emergency Recovery URL', 'authica' ); ?></th>
							<td>
								<div class="authica-saas-inline">
									<input type="text"
										   id="authica-recovery-url-demo"
										   class="regular-text authica-saas-input"
										   value="<?php echo esc_attr( $recovery_url ); ?>"
										   readonly
										   disabled />
									<button type="button" class="button button-secondary" disabled>
										<?php esc_html_e( 'Copy', 'authica' ); ?>
									</button>
								</div>

								<p class="authica-saas-help">
									<?php esc_html_e( 'Use this only if you get locked out.', 'authica' ); ?><br>
									<?php esc_html_e( 'Opening the Recovery URL in your browser temporarily unlocks wp-login.php for 10 minutes and sets a short-lived cookie (this browser only).', 'authica' ); ?><br>
									<?php esc_html_e( 'The link only works on wp-login.php; visiting it anywhere else does nothing. Do not share it publicly.', 'authica' ); ?><br>
									<?php esc_html_e( 'A new recovery code is generated whenever you enable/disable Hide Login or change the login slug.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_public_login_slug_demo"><?php esc_html_e( 'Custom slug (Pretty permalinks only)', 'authica' ); ?></label>
							</th>
							<td>
								<input type="text"
									   id="authica_public_login_slug_demo"
									   class="regular-text authica-saas-input"
									   value="<?php echo esc_attr( $public_slug ); ?>"
									   <?php echo $is_pretty ? 'disabled' : 'disabled'; ?> />

								<p class="authica-saas-help">
									<?php
									echo $is_pretty
										? esc_html__( 'Shown only when permalinks are Pretty. These URLs keep ?show=...', 'authica' )
										: esc_html__( 'Permalinks are Plain: slug is ignored. Use the query URLs below.', 'authica' );
									?>
								</p>

								<div class="authica-saas-finalurls">
									<strong class="authica-saas-finalurls__label"><?php esc_html_e( 'Final URLs:', 'authica' ); ?></strong>
									<div class="authica-saas-finalurls__list">
										<div class="authica-saas-finalurls__row"><code><?php echo esc_html( $ui_login ); ?></code> – <?php esc_html_e( 'Login', 'authica' ); ?></div>
										<div class="authica-saas-finalurls__row"><code><?php echo esc_html( $ui_reg ); ?></code> – <?php esc_html_e( 'Register', 'authica' ); ?></div>
										<div class="authica-saas-finalurls__row"><code><?php echo esc_html( $ui_lost ); ?></code> – <?php esc_html_e( 'Lost Password', 'authica' ); ?></div>
									</div>
								</div>
							</td>
						</tr>
					</table>

				</div>
			</div>
            <!-- CTA (clickable) -->
            <p class="authica-cta authica-saas-demo-cta">
                <a class="button button-primary button-hero"
                   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
                    <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
                </a>
            </p>
		</div>
		<?php
	}
}
