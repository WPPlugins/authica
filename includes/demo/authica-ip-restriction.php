<?php
/**
 * Authica — IP Restriction (Demo)
 * File: includes/demo/authica-ip-restriction.php
 *
 * • UI mirrors Pro, but all controls are disabled and there is no saving.
 * • No enforcement hooks are registered here.
 * • Left menu shows "(Pro)".
 * • A "Get Authica™ Pro" CTA appears OUTSIDE the form/cards.
 * • Lock icon appears ONLY after the main page heading.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AUTHICA_IP_RESTRICTION_SLUG' ) ) {
	define( 'AUTHICA_IP_RESTRICTION_SLUG', 'authica-ip_restriction' );
}

/**
 * Submenu (Demo)
 */
add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'IP Restriction', 'authica' ),
			__( 'IP Restriction (Pro)', 'authica' ),
			'manage_options',
			AUTHICA_IP_RESTRICTION_SLUG,
			'authica_demo_ip_restriction_page'
		);
	}
);

/**
 * Demo page renderer.
 */
function authica_demo_ip_restriction_page() {
	// Best-effort current IP (display only).
	$current_ip = '';
	if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
		/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
		$current_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}

	// Read existing options to display (still disabled).
	$policy       = (string) get_option( 'authica_ip_default_policy', 'allow' );
	$policy       = ( 'deny' === $policy ) ? 'deny' : 'allow';
	$enabled      = (int) get_option( 'authica_ip_restriction_enabled', 0 );
	$apply_login  = (int) get_option( 'authica_ip_apply_login', 1 );
	$apply_admin  = (int) get_option( 'authica_ip_apply_admin', 0 );
	$apply_xmlrpc = (int) get_option( 'authica_ip_apply_xmlrpc', 1 );
	$apply_rest   = (int) get_option( 'authica_ip_apply_rest', 1 );

	$allow_raw = (string) get_option( 'authica_ip_allow_list', '' );
	$deny_raw  = (string) get_option( 'authica_ip_deny_list', '' );

	$allow_rows = preg_split( '/\r\n|\r|\n/', $allow_raw );
	$deny_rows  = preg_split( '/\r\n|\r|\n/', $deny_raw );

	if ( ! is_array( $allow_rows ) ) {
		$allow_rows = array();
	}
	if ( ! is_array( $deny_rows ) ) {
		$deny_rows = array();
	}

	$allow_rows = array_values(
		array_filter(
			array_map(
				static function ( $line ) {
					return trim( (string) $line );
				},
				$allow_rows
			)
		)
	);

	$deny_rows = array_values(
		array_filter(
			array_map(
				static function ( $line ) {
					return trim( (string) $line );
				},
				$deny_rows
			)
		)
	);

	$block_message = (string) get_option(
		'authica_ip_generic_message',
		__( 'Access from your IP address has been restricted.', 'authica' )
	);

	// Stealth rows are display-only in demo. If helper exists, use it.
	$stealth_rows = function_exists( 'authica_get_stealth_404_rows' ) ? authica_get_stealth_404_rows() : array();

	// CTA URL (best-effort). Prefer your existing helper/constant if present.
	$upgrade_url = '';
	if ( function_exists( 'authica_get_upgrade_url' ) ) {
		$upgrade_url = (string) authica_get_upgrade_url();
	} elseif ( defined( 'AUTHICA_UPGRADE_URL' ) ) {
		$upgrade_url = (string) AUTHICA_UPGRADE_URL;
	} else {
		$upgrade_url = 'https://authica.net/pricing/';
	}

	?>
	<div class="wrap authica-admin-wrap is-free">

		<h1>
			<?php esc_html_e( 'IP Restriction', 'authica' ); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true" style="margin-left:6px; vertical-align:middle;"></span>
		</h1>

		<!-- Card: Intro -->
		<div class="authica-card authica-card--decor">
			<p class="description authica-desc-wide">
				<strong><?php esc_html_e( 'IP Restriction & Allow / Deny Rules', 'authica' ); ?></strong>
				<?php esc_html_e( ' let you control who can access your login, admin area, and API endpoints based on their IP address. You can block known attackers, or lock down access so only trusted IPs are allowed.', 'authica' ); ?>
			</p>
			<p class="description authica-desc-wide">
				<?php esc_html_e(
					'Use the allow list to whitelist trusted addresses; these IPs are trusted for access checks and skip Authica captcha / bot protection when it is enabled. Use the deny list to explicitly block suspicious IPs or whole ranges. The default policy determines what happens to IPs that are not listed anywhere.',
					'authica'
				); ?>
					<br />
					<strong>
						<?php esc_html_e(
							'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
							'authica'
						); ?>
					</strong>
			</p>
		</div>

		<form method="post" action="" id="authica-ip-restriction-form" class="authica-ip-restriction-form">
			<!-- Card: Core settings -->
			<div class="authica-card authica-card--decor">
				<table class="form-table" role="presentation">

					<tr>
						<th scope="row">
							<label for="authica_ip_restriction_enabled"><?php esc_html_e( 'Enable IP Restriction', 'authica' ); ?></label>
						</th>
						<td>
							<input type="checkbox"
								id="authica_ip_restriction_enabled"
								name="authica_ip_restriction_enabled"
								value="1"
								disabled="disabled"
								<?php checked( 1, $enabled ); ?>
							/>
							<p class="description">
								<?php esc_html_e( 'When enabled, Authica will check the visitor IP before allowing access to protected areas.', 'authica' ); ?>
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="authica_ip_default_policy"><?php esc_html_e( 'Default Policy for Unknown IPs', 'authica' ); ?></label>
						</th>
						<td>
							<select id="authica_ip_default_policy" name="authica_ip_default_policy" disabled="disabled">
								<option value="allow" <?php selected( $policy, 'allow' ); ?>>
									<?php esc_html_e( 'Allow (block only IPs in the deny list)', 'authica' ); ?>
								</option>
								<option value="deny" <?php selected( $policy, 'deny' ); ?>>
									<?php esc_html_e( 'Deny (allow only IPs in the allow list)', 'authica' ); ?>
								</option>
							</select>
							<p class="description">
								<?php esc_html_e( 'Choose what happens when an IP address is not listed in either the allow or deny list.', 'authica' ); ?>
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php esc_html_e( 'Apply Restrictions To', 'authica' ); ?></th>
						<td>
							<fieldset>
								<label>
									<input type="checkbox" name="authica_ip_apply_login" value="1" disabled="disabled" <?php checked( 1, $apply_login ); ?> />
									<?php esc_html_e( 'Login form (wp-login.php & Authica login preview)', 'authica' ); ?>
								</label>
								<br/>
								<label>
									<input type="checkbox" name="authica_ip_apply_admin" value="1" disabled="disabled" <?php checked( 1, $apply_admin ); ?> />
									<?php esc_html_e( 'Admin area (wp-admin)', 'authica' ); ?>
								</label>
								<br/>
								<label>
									<input type="checkbox" name="authica_ip_apply_xmlrpc" value="1" disabled="disabled" <?php checked( 1, $apply_xmlrpc ); ?> />
									<?php esc_html_e( 'XML-RPC login endpoints', 'authica' ); ?>
								</label>
								<br/>
								<label>
									<input type="checkbox" name="authica_ip_apply_rest" value="1" disabled="disabled" <?php checked( 1, $apply_rest ); ?> />
									<?php esc_html_e( 'REST API authentication endpoints (e.g. /wp-json/wp/v2/users/me)', 'authica' ); ?>
								</label>
							</fieldset>
							<p class="description">
								<?php esc_html_e( 'Select where Authica should enforce IP rules. For most sites, protecting the login form, XML-RPC, and REST endpoints is recommended.', 'authica' ); ?>
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="authica_ip_generic_message"><?php esc_html_e( 'Block Message', 'authica' ); ?></label>
						</th>
						<td>
							<textarea
								id="authica_ip_generic_message"
								name="authica_ip_generic_message"
								rows="3"
								cols="50"
								class="regular-text"
								disabled="disabled"><?php echo esc_textarea( $block_message ); ?></textarea>
							<p class="description">
								<?php esc_html_e( 'This message is shown to blocked visitors instead of revealing details about your IP rules.', 'authica' ); ?>
							</p>
						</td>
					</tr>

				</table>
			</div>

			<!-- Card: Allow list -->
			<div class="authica-card authica-card--decor">
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="authica_ip_allow_list"><?php esc_html_e( 'Allow List (Whitelist)', 'authica' ); ?></label>
						</th>
						<td>
							<p class="description">
								<?php esc_html_e( 'One IP address or CIDR range per line. For example: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
							</p>

							<?php if ( '' !== $current_ip ) : ?>
								<p class="description">
									<?php
									printf(
										/* translators: %s: current IP address. */
										esc_html__( 'Your current IP appears to be %s. Make sure it stays allowed if you switch the default policy to "Deny".', 'authica' ),
										'<code>' . esc_html( $current_ip ) . '</code>'
									);
									?>
								</p>
							<?php endif; ?>

							<div class="authica-deny-list-editor authica-allow-list-editor">
								<div class="authica-deny-list-scroll">
									<table class="widefat striped authica-deny-meta-table">
										<thead>
											<tr>
												<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
												<th class="column-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
											</tr>
										</thead>
										<tbody>
										<?php
										if ( ! empty( $allow_rows ) ) :
											foreach ( $allow_rows as $pattern ) :
												?>
												<tr class="authica-allow-row">
													<td>
														<input type="text" class="authica-deny-input" value="<?php echo esc_attr( $pattern ); ?>" disabled="disabled" />
													</td>
													<td class="authica-deny-actions">
														<button type="button" class="button-link authica-deny-add" disabled="disabled" aria-disabled="true">
															<span class="dashicons dashicons-plus-alt2"></span>
														</button>
														<button type="button" class="button-link authica-deny-del" disabled="disabled" aria-disabled="true">
															<span class="dashicons dashicons-trash"></span>
														</button>
													</td>
												</tr>
												<?php
											endforeach;
										else :
											?>
											<tr class="authica-allow-row">
												<td><input type="text" class="authica-deny-input" value="" disabled="disabled" /></td>
												<td class="authica-deny-actions">
													<button type="button" class="button-link authica-deny-add" disabled="disabled" aria-disabled="true">
														<span class="dashicons dashicons-plus-alt2"></span>
													</button>
													<button type="button" class="button-link authica-deny-del" disabled="disabled" aria-disabled="true">
														<span class="dashicons dashicons-trash"></span>
													</button>
												</td>
											</tr>
										<?php endif; ?>
										</tbody>
									</table>
								</div>

								<p class="description">
									<?php esc_html_e( 'Use the + icon to add a row and the trash icon to remove it. Changes are saved when you click "Save Changes".', 'authica' ); ?>
								</p>
							</div>

							<textarea id="authica_ip_allow_list" name="authica_ip_allow_list" rows="8" cols="50" style="display:none;" disabled="disabled"><?php
								echo esc_textarea( $allow_raw );
							?></textarea>
						</td>
					</tr>
				</table>
			</div>

			<!-- Card: Deny list -->
			<div class="authica-card authica-card--decor">
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="authica_ip_deny_list"><?php esc_html_e( 'Deny List (Blocklist)', 'authica' ); ?></label>
						</th>
						<td>
							<p class="description">
								<?php esc_html_e( 'IPs and CIDR ranges in the deny list are always blocked, regardless of the default policy.', 'authica' ); ?>
							</p>

							<div class="authica-deny-list-editor">
								<div class="authica-deny-list-scroll">
									<table class="widefat striped authica-deny-meta-table">
										<thead>
											<tr>
												<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
												<th><?php esc_html_e( 'Source', 'authica' ); ?></th>
												<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
												<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
												<th class="column-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
											</tr>
										</thead>
										<tbody>
										<?php if ( ! empty( $deny_rows ) ) : ?>
											<?php foreach ( $deny_rows as $pattern ) : ?>
												<tr>
													<td><input type="text" class="authica-deny-input" value="<?php echo esc_attr( $pattern ); ?>" disabled="disabled" /></td>
													<td class="authica-deny-source"><?php esc_html_e( 'Manual / Import', 'authica' ); ?></td>
													<td class="authica-deny-added">—</td>
													<td class="authica-deny-expires">—</td>
													<td class="authica-deny-actions">
														<button type="button" class="button-link authica-deny-add" disabled="disabled" aria-disabled="true">
															<span class="dashicons dashicons-plus-alt2"></span>
														</button>
														<button type="button" class="button-link authica-deny-del" disabled="disabled" aria-disabled="true">
															<span class="dashicons dashicons-trash"></span>
														</button>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php else : ?>
											<tr>
												<td><input type="text" class="authica-deny-input" value="" disabled="disabled" /></td>
												<td class="authica-deny-source"><?php esc_html_e( 'Manual / Import', 'authica' ); ?></td>
												<td class="authica-deny-added">—</td>
												<td class="authica-deny-expires">—</td>
												<td class="authica-deny-actions">
													<button type="button" class="button-link authica-deny-add" disabled="disabled" aria-disabled="true">
														<span class="dashicons dashicons-plus-alt2"></span>
													</button>
													<button type="button" class="button-link authica-deny-del" disabled="disabled" aria-disabled="true">
														<span class="dashicons dashicons-trash"></span>
													</button>
												</td>
											</tr>
										<?php endif; ?>
										</tbody>
									</table>
								</div>

								<p class="description">
									<?php esc_html_e( 'Use the + icon to add a row and the trash icon to remove it. Changes are saved when you click "Save Changes".', 'authica' ); ?>
								</p>
							</div>

							<textarea id="authica_ip_deny_list" name="authica_ip_deny_list" rows="8" cols="50" style="display:none;" disabled="disabled"><?php
								echo esc_textarea( $deny_raw );
							?></textarea>
						</td>
					</tr>
				</table>
			</div>

			<!-- Card: Stealth 404 (Soft blocks) -->
			<div class="authica-card authica-card--decor">
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Stealth 404 (Soft blocks)', 'authica' ); ?></th>
						<td>
							<p class="description authica-desc-wide">
								<?php esc_html_e( 'These IPs are temporarily protected by Stealth 404. They are not part of the deny list and will automatically clear after the Stealth 404 duration. You can also remove a single IP manually using the trash icon.', 'authica' ); ?>
							</p>

							<div class="authica-deny-list-editor">
								<div class="authica-deny-list-scroll">
									<table class="widefat striped authica-deny-meta-table">
										<thead>
											<tr>
												<th><?php esc_html_e( 'IP', 'authica' ); ?></th>
												<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
												<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
												<th class="column-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
											</tr>
										</thead>
										<tbody>
										<?php if ( empty( $stealth_rows ) ) : ?>
											<tr class="authica-stealth-row is-empty">
												<td colspan="4" class="authica-stealth-empty">
													<span><?php esc_html_e( 'No IPs are currently under Stealth 404 protection.', 'authica' ); ?></span>
												</td>
											</tr>
										<?php else : ?>
											<?php foreach ( $stealth_rows as $ip => $info ) : ?>
												<?php
												$added_ts = isset( $info['added'] ) ? (int) $info['added'] : 0;
												$dur_h    = isset( $info['duration'] ) ? (int) $info['duration'] : (int) get_option( 'authica_stealth_404_duration', 24 );

												$added_str = $added_ts
													? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $added_ts, wp_timezone() )
													: '—';

												$expires_str = '—';
												if ( $added_ts > 0 && $dur_h > 0 ) {
													$expires_ts  = $added_ts + ( $dur_h * HOUR_IN_SECONDS );
													$expires_str = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $expires_ts, wp_timezone() );
												}
												?>
												<tr class="authica-stealth-row">
													<td><?php echo esc_html( $ip ); ?></td>
													<td><?php echo esc_html( $added_str ); ?></td>
													<td><?php echo esc_html( $expires_str ); ?></td>
													<td class="authica-deny-actions">
														<button type="button" class="button-link" disabled="disabled" aria-disabled="true">
															<span class="dashicons dashicons-trash"></span>
														</button>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php endif; ?>
										</tbody>
									</table>
								</div>
							</div>

						</td>
					</tr>
				</table>
			</div>

			<!-- No Save button in Demo -->
		</form>

        <p class="authica-cta">
            <a class="button button-primary button-hero"
               href="<?php echo esc_url( 'https://authica.net' ); ?>"
               target="_blank" rel="noopener">
                <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
            </a>
        </p>

		<!-- Card: Syntax / help -->
		<div class="authica-card authica-card--decor">
			<h2><?php esc_html_e( 'IP Syntax & Evaluation Order', 'authica' ); ?></h2>
			<p class="description authica-desc-wide"><?php esc_html_e( 'Authica processes IP rules in the following order:', 'authica' ); ?></p>
			<ol class="description authica-desc-wide">
				<li><?php esc_html_e( 'If IP restriction is disabled, no IP checks are applied.', 'authica' ); ?></li>
				<li><?php esc_html_e( 'If the visitor IP matches the deny list, access is blocked.', 'authica' ); ?></li>
				<li><?php esc_html_e( 'If the visitor IP matches the allow list, access is granted.', 'authica' ); ?></li>
				<li><?php esc_html_e( 'If the IP matches neither list, the default policy (Allow / Deny) is applied.', 'authica' ); ?></li>
			</ol>
			<p class="description authica-desc-wide">
				<?php esc_html_e( 'Both IPv4 and IPv6 addresses are supported. Use CIDR notation to specify ranges (e.g. 203.0.113.0/24 or 2001:db8:abcd::/64).', 'authica' ); ?>
			</p>
		</div>

	</div>
	<?php
}
