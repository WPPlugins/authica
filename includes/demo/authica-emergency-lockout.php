<?php
/**
 * Authica – Emergency Lockout (Demo / Free preview)
 *
 * File: includes/free/emergency-lockout.php (example)
 *
 * UI preview only. All controls are disabled in the Free version.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu (demo page)
 * Keep same page slug and callback naming.
 * -------------------------------------------------------------- */

// Register Emergency Lockout under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( 'Emergency Lockout', 'authica' ),
		__( 'Emergency Lockout', 'authica' ),
		'manage_options',
		'authica-emergency_lockout',
		'authica_emergency_lockout_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-emergency_lockout"] { display:none !important; }
	</style>';
} );

/* --------------------------------------------------------------
 * Minimal option helpers (read-only, demo)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emlock_defaults' ) ) {
	function authica_emlock_defaults() {
		return array(
			'enabled'           => 0,
			'scope'             => 'login_admin',
			'response'          => '404',
			'page_id'           => 0,
			'allow_list'        => '',
			'auto_disable_mins' => 60,
			'noindex'           => 1,
			'log_blocked'       => 1,
			'log_interval_mins' => 10,
		);
	}
}

if ( ! function_exists( 'authica_emlock_get_settings' ) ) {
	function authica_emlock_get_settings() {
		$raw = get_option( 'authica_emergency_lockout', array() );
		$raw = is_array( $raw ) ? $raw : array();
		return wp_parse_args( $raw, authica_emlock_defaults() );
	}
}

if ( ! function_exists( 'authica_emlock_demo_allow_list' ) ) {
	function authica_emlock_demo_allow_list() {
		return array(
			'203.0.113.24',
			'198.51.100.42',
			'203.0.113.0/24',
			'2001:db8:100::/48',
		);
	}
}

if ( ! function_exists( 'authica_emlock_render_allow_preview_rows' ) ) {
	function authica_emlock_render_allow_preview_rows( array $patterns ): void {
		$entries = array();
		foreach ( $patterns as $pattern ) {
			$pattern = trim( (string) $pattern );
			if ( '' !== $pattern ) {
				$entries[] = $pattern;
			}
		}

		if ( empty( $entries ) ) {
			echo '<tr class="authica-ipr-row--empty"><td class="authica-ipr-empty" colspan="2"><em>' . esc_html__( 'No IPs yet. Use "Add my current IP" or click + Add.', 'authica' ) . '</em></td></tr>';
			return;
		}

		foreach ( $entries as $pattern ) {
			echo '<tr class="authica-ipr-row">';
			echo '<td class="authica-ipr-col-check"><input type="checkbox" class="authica-ipr-rowcheck" disabled="disabled" aria-disabled="true" /></td>';
			echo '<td><input type="text" class="authica-deny-input" value="' . esc_attr( $pattern ) . '" disabled="disabled" /></td>';
			echo '</tr>';
		}
	}
}

/* --------------------------------------------------------------
 * Fixed-height Allow List rows (20 visible) – DEMO (disabled UI)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emlock_render_allow_rows' ) ) {
	/**
	 * Demo renderer: fixed 20 rows visible:
	 * - filled rows (disabled inputs + disabled actions)
	 * - one empty edit row (disabled input + disabled actions)
	 * - remaining padding rows (blank)
	 */
	function authica_emlock_render_allow_rows( array $patterns, int $min_rows, string $textarea_id ): void {
		$min_rows = max( 1, (int) $min_rows );

		$entries = array();
		foreach ( $patterns as $p ) {
			$p = trim( (string) $p );
			if ( '' !== $p ) {
				$entries[] = $p;
			}
		}

		$count = count( $entries );

		// Always render at least 20 visible rows.
		$total = max( $min_rows, $count + 1 ); // +1 ensures one editable row exists even when empty.

		for ( $i = 0; $i < $total; $i++ ) {
			$is_filled = ( $i < $count );
			$is_edit   = ( ! $is_filled && $i === $count ); // first empty row only
			$is_pad    = ( ! $is_filled && ! $is_edit );

			$row_class = array( 'authica-allow-row' );
			if ( $is_edit ) {
				$row_class[] = 'authica-ipr-row--edit';
			} elseif ( $is_pad ) {
				$row_class[] = 'authica-ipr-row--pad';
			}

			echo '<tr class="' . esc_attr( implode( ' ', $row_class ) ) . '">';

			if ( $is_filled ) {
				$pattern = (string) $entries[ $i ];

				echo '<td>';
				echo '<input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $pattern ) . '" disabled="disabled" />';
				echo '</td>';

				echo '<td class="authica-ipr-col-actions">';
				echo '  <button type="button" class="button-link authica-deny-add authica-ipr-actionbtn is-disabled" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Add row', 'authica' ) . '"><span class="dashicons dashicons-plus-alt2"></span></button>';
				echo '  <button type="button" class="button-link authica-deny-del authica-ipr-actionbtn is-disabled" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Remove row', 'authica' ) . '"><span class="dashicons dashicons-trash"></span></button>';
				echo '</td>';

			} elseif ( $is_edit ) {
				// Edit row exists to demonstrate layout; everything disabled in demo.
				// Delete is always greyed out here (mirrors “protect last empty row” behavior).
				echo '<td>';
				echo '<input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" disabled="disabled" />';
				echo '</td>';

				echo '<td class="authica-ipr-col-actions">';
				echo '  <button type="button" class="button-link authica-deny-add authica-ipr-actionbtn is-disabled" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Add row', 'authica' ) . '"><span class="dashicons dashicons-plus-alt2"></span></button>';
				echo '  <button type="button" class="button-link authica-deny-del authica-ipr-actionbtn is-disabled" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Remove row', 'authica' ) . '"><span class="dashicons dashicons-trash"></span></button>';
				echo '</td>';

			} else {
				// Padding row.
				echo '<td>&nbsp;</td><td class="authica-ipr-col-actions">&nbsp;</td>';
			}

			echo '</tr>';
		}
	}
}

/* --------------------------------------------------------------
 * Admin page (demo)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emergency_lockout_page' ) ) {
	function authica_emergency_lockout_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$current_ip = '';
		if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
			/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
			$current_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$s = authica_emlock_get_settings();

		$active_tab = 'settings';
		if ( isset( $_GET['tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- UI state only.
			$active_tab = sanitize_key( (string) filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW ) );
		}
		if ( ! in_array( $active_tab, array( 'settings', 'allow' ), true ) ) {
			$active_tab = 'settings';
		}

		$pages = get_pages(
			array(
				'sort_column' => 'post_title',
				'sort_order'  => 'ASC',
			)
		);

		$base_url         = admin_url( 'admin.php?page=authica-emergency_lockout' );
		$tab_url_settings = add_query_arg( 'tab', 'settings', $base_url );
		$tab_url_allow    = add_query_arg( 'tab', 'allow', $base_url );

		// Demo preview rows (do not reflect real saved settings).
		$allow_rows = authica_emlock_demo_allow_list();

		?>
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--emergency-lockout authica-saas-page--ip-restriction">

			<div class="authica-saas-header authica-saas-pagehead">
				<div class="authica-saas-header__left authica-saas-pagehead__left">
					<div class="authica-saas-pagehead__text">

						<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
							<?php esc_html_e( 'Emergency Lockout', 'authica' ); ?>
							<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
						</h1>

						<p class="authica-saas-pagehead__subtitle">
							<?php
							esc_html_e(
								'Emergency Lockout is Authica’s panic switch. When enabled, it immediately blocks access to protected areas for everyone except IPs on your Allow List. Use it during an incident to reduce attack surface and buy time to investigate then let auto-disable safely turn it off for you.',
								'authica'
							);
							?>
							<br>
							<strong>
								<?php
								esc_html_e(
									'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
									'authica'
								);
								?>
							</strong>
						</p>

					</div>
				</div>

				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
						aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
						<span class="dashicons dashicons-undo" aria-hidden="true"></span>
					</a>
				</div>
			</div>

			<nav class="authica-saas-tabs" aria-label="<?php echo esc_attr__( 'Emergency Lockout tabs', 'authica' ); ?>">
				<a class="authica-saas-tab <?php echo ( 'settings' === $active_tab ) ? 'is-active' : ''; ?>"
					href="<?php echo esc_url( $tab_url_settings ); ?>">
					<?php esc_html_e( 'Settings', 'authica' ); ?>
				</a>
				<a class="authica-saas-tab <?php echo ( 'allow' === $active_tab ) ? 'is-active' : ''; ?>"
					href="<?php echo esc_url( $tab_url_allow ); ?>">
					<?php esc_html_e( 'Allow List', 'authica' ); ?>
				</a>
			</nav>

			<div class="authica-saas-stack">

				<?php if ( 'settings' === $active_tab ) : ?>

					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Core Settings', 'authica' ); ?></h2>

                            <p class="authica-saas-help" style="margin-top:8px;">
                                <?php
                                esc_html_e(
                                    'Note (Caching): If your site uses a CDN or full-page cache, the homepage or other cached pages may continue to display briefly until the cache expires or is purged. Lockout applies immediately once requests reach WordPress.',
                                    'authica'
                                );
                                ?>
                            </p>

						<table class="form-table authica-saas-form-table" role="presentation">

							<tr>
								<th scope="row">
									<label for="authica_emlock_enabled"><?php esc_html_e( 'Enable Emergency Lockout', 'authica' ); ?></label>
								</th>
								<td>
									<label>
										<input
											type="checkbox"
											id="authica_emlock_enabled"
											name="authica_emlock_enabled"
											value="1"
											<?php checked( 1, (int) $s['enabled'] ); ?>
											disabled="disabled"
										/>
										<?php esc_html_e( 'Enable lockout (deny-by-default except Allow List).', 'authica' ); ?>
									</label>

									<?php if ( ! empty( $current_ip ) ) : ?>
										<p class="authica-saas-help" style="margin-top:10px;">
											<strong><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
											<code><?php echo esc_html( $current_ip ); ?></code>
											<span><?php esc_html_e( '(Preview)', 'authica' ); ?></span>
										</p>

										<p class="authica-saas-help" style="margin-top:6px;">
											<a class="button disabled" href="<?php echo esc_url( $tab_url_allow ); ?>" aria-disabled="true" onclick="return false;">
												<?php esc_html_e( 'Manage Allow List', 'authica' ); ?>
											</a>
										</p>
									<?php endif; ?>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_emlock_scope"><?php esc_html_e( 'Apply lockout to', 'authica' ); ?></label>
								</th>
								<td>
									<select id="authica_emlock_scope" name="authica_emlock_scope" class="authica-saas-input" disabled="disabled">
										<option value="login_admin" <?php selected( (string) $s['scope'], 'login_admin' ); ?>>
											<?php esc_html_e( 'Login + WP Admin (recommended)', 'authica' ); ?>
										</option>
										<option value="login" <?php selected( (string) $s['scope'], 'login' ); ?>>
											<?php esc_html_e( 'Login only', 'authica' ); ?>
										</option>
										<option value="admin" <?php selected( (string) $s['scope'], 'admin' ); ?>>
											<?php esc_html_e( 'WP Admin only', 'authica' ); ?>
										</option>
										<option value="site" <?php selected( (string) $s['scope'], 'site' ); ?>>
											<?php esc_html_e( 'Whole site (Front-end + Login + WP Admin)', 'authica' ); ?>
										</option>
									</select>

									<p class="authica-saas-help">
										<?php esc_html_e( 'Login includes wp-login.php and Authica’s public login endpoint (if enabled). WP Admin includes /wp-admin/ (admin-ajax.php is excluded).', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_emlock_response"><?php esc_html_e( 'When blocked, respond with', 'authica' ); ?></label>
								</th>
								<td>
									<select id="authica_emlock_response" name="authica_emlock_response" class="authica-saas-input" disabled="disabled">
										<option value="404" <?php selected( (string) $s['response'], '404' ); ?>>
											<?php esc_html_e( 'Send 404 (stealth)', 'authica' ); ?>
										</option>
										<option value="page" <?php selected( (string) $s['response'], 'page' ); ?>>
											<?php esc_html_e( 'Redirect to custom page', 'authica' ); ?>
										</option>
									</select>

									<p class="authica-saas-help">
										<?php esc_html_e( '404 is stealthier. Redirect can show a branded maintenance/security page.', 'authica' ); ?>
									</p>

									<div class="authica-emlock-page-wrap" style="<?php echo esc_attr( ( 'page' === (string) $s['response'] ) ? '' : 'display:none;' ); ?>">
										<p class="authica-saas-help" style="margin-bottom:6px;">
											<strong><?php esc_html_e( 'Custom page', 'authica' ); ?></strong>
										</p>

										<select id="authica_emlock_page_id" name="authica_emlock_page_id" class="authica-saas-input" disabled="disabled">
											<option value="0"><?php esc_html_e( '— Select —', 'authica' ); ?></option>
											<?php foreach ( $pages as $p ) : ?>
												<option value="<?php echo esc_attr( (string) $p->ID ); ?>" <?php selected( (int) $s['page_id'], (int) $p->ID ); ?>>
													<?php
													echo esc_html(
														$p->post_title
															? $p->post_title
															: sprintf(
																/* translators: %d: page ID. */
																__( 'Page #%d', 'authica' ),
																(int) $p->ID
															)
													);
													?>
												</option>
											<?php endforeach; ?>
										</select>

										<p class="authica-saas-help">
											<?php esc_html_e( 'Only used when “Redirect to custom page” is selected.', 'authica' ); ?>
										</p>
									</div>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_emlock_auto_disable_mins"><?php esc_html_e( 'Auto-disable after', 'authica' ); ?></label>
								</th>
								<td>
									<div class="authica-saas-inline">
										<input
											type="number"
											min="0"
											step="1"
											id="authica_emlock_auto_disable_mins"
											name="authica_emlock_auto_disable_mins"
											class="authica-saas-input authica-saas-input--num"
											value="<?php echo esc_attr( (string) (int) $s['auto_disable_mins'] ); ?>"
											disabled="disabled"
										/>
										<span class="authica-saas-unit"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
									</div>

									<p class="authica-saas-help">
										<?php esc_html_e( 'Recommended: 60 minutes. Set 0 to disable auto-disable (lockout stays active until you turn it off).', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_emlock_noindex"><?php esc_html_e( 'Noindex blocked responses', 'authica' ); ?></label>
								</th>
								<td>
									<label>
										<input
											type="checkbox"
											id="authica_emlock_noindex"
											name="authica_emlock_noindex"
											value="1"
											<?php checked( 1, (int) $s['noindex'] ); ?>
											disabled="disabled"
										/>
										<?php esc_html_e( 'Send X-Robots-Tag: noindex, nofollow for blocked requests.', 'authica' ); ?>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_emlock_log_blocked"><?php esc_html_e( 'Log blocked attempts', 'authica' ); ?></label>
								</th>
								<td>
									<label>
										<input
											type="checkbox"
											id="authica_emlock_log_blocked"
											name="authica_emlock_log_blocked"
											value="1"
											<?php checked( ! empty( $s['log_blocked'] ) ); ?>
											disabled="disabled"
										/>
										<?php esc_html_e( 'Enable rate-limited logging while Emergency Lockout is active.', 'authica' ); ?>
									</label>

									<p class="authica-saas-help" style="margin-top:8px;">
										<?php esc_html_e( 'This records blocked hits without flooding the logs during a site-wide lockout.', 'authica' ); ?>
									</p>

									<div style="margin-top:10px;">
										<p class="authica-saas-help" style="margin-bottom:8px;">
											<strong><?php esc_html_e( 'Log at most once per IP every', 'authica' ); ?></strong>
										</p>

										<div class="authica-saas-inline">
											<input
												type="number"
												id="authica_emlock_log_interval_mins"
												name="authica_emlock_log_interval_mins"
												class="authica-saas-input authica-saas-input--num"
												min="1"
												max="1440"
												step="1"
												value="<?php echo esc_attr( (string) (int) $s['log_interval_mins'] ); ?>"
												disabled="disabled"
											/>
											<span class="authica-saas-unit"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
										</div>
									</div>
								</td>
							</tr>

							<tr>
								<th scope="row"><?php esc_html_e( 'Emergency Recovery URL', 'authica' ); ?></th>
								<td>
									<?php
									$recovery_url = function_exists( 'authica_get_recovery_url' ) ? (string) authica_get_recovery_url() : '';
									?>
									<div class="authica-saas-inline">
										<input
											type="text"
											id="authica-emlock-recovery-url"
											class="authica-saas-input"
											value="<?php echo esc_attr( $recovery_url ? $recovery_url : '—' ); ?>"
											readonly
											disabled="disabled"
										/>
										<button type="button" class="button button-secondary is-disabled" disabled="disabled" aria-disabled="true">
											<?php esc_html_e( 'Copy', 'authica' ); ?>
										</button>
									</div>

									<p class="authica-saas-help" style="margin-top:8px;">
										<?php esc_html_e( 'Keep this URL private. Use it only if you get locked out.', 'authica' ); ?><br />
										<?php esc_html_e( 'Opening the Recovery URL bypasses Emergency Lockout for this request (and may set a short-lived cookie depending on your Hide Login configuration).', 'authica' ); ?>
									</p>
								</td>
							</tr>

						</table>
					</div>

				<?php else : ?>

					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Allow List', 'authica' ); ?></h2>

						<p class="authica-saas-help" style="margin-bottom:10px;">
							<?php
							esc_html_e(
								'Only IPs and CIDR ranges listed here can access protected areas while Emergency Lockout is active.',
								'authica'
							);
							?>
							<br />
							<?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
						</p>

						<?php if ( ! empty( $current_ip ) ) : ?>
							<p class="authica-saas-help authica-emlock-current-ip">
								<strong><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
								<code><?php echo esc_html( $current_ip ); ?></code>
								<span class="authica-emlock-current-ip__status"><?php esc_html_e( '(Preview)', 'authica' ); ?></span>
								<button type="button" class="button authica-emlock-current-ip__btn" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Add my current IP', 'authica' ); ?></button>
							</p>
						<?php endif; ?>

						<div class="authica-ipr-toolbar authica-emlock-toolbar authica-emlock-toolbar--top">
							<div class="authica-ipr-toolbar__left">
								<button type="button" class="button button-table authica-ipr-btn authica-ipr-btn--add authica-emlock-addrow" disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr__( 'Add', 'authica' ); ?>">
									<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
									<span class="authica-ipr-btn__text"><?php esc_html_e( 'Add', 'authica' ); ?></span>
								</button>
								<button type="button" class="button button-table authica-ipr-btn authica-ipr-btn--delete authica-emlock-delrows" disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr__( 'Delete', 'authica' ); ?>">
									<span class="dashicons dashicons-trash" aria-hidden="true"></span>
									<span class="authica-ipr-btn__text"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
								</button>
							</div>
							<div class="authica-ipr-toolbar__right"></div>
						</div>

						<div class="authica-saas-tablewrap">
							<table id="authica-emlock-meta-table" class="widefat striped authica-saas-table authica-emlock-table">
								<thead>
									<tr>
										<th class="authica-ipr-col-check" scope="col">
											<label class="authica-ipr-checkall" for="authica-emlock-check-all-demo">
												<span class="screen-reader-text"><?php esc_html_e( 'Select all', 'authica' ); ?></span>
												<input type="checkbox" id="authica-emlock-check-all-demo" disabled="disabled" aria-disabled="true" />
											</label>
										</th>
										<th scope="col"><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php authica_emlock_render_allow_preview_rows( $allow_rows ); ?>
								</tbody>
							</table>
						</div>

						<div class="authica-ipr-toolbar authica-emlock-toolbar authica-emlock-toolbar--bottom">
							<div class="authica-ipr-toolbar__left">
								<!-- left empty to match Pro layout -->
							</div>

							<div class="authica-ipr-toolbar__right">
								<div class="authica-ipr-pagesize-wrap">
									<span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select id="authica-emlock-pagesize-demo" class="authica-ipr-pagesize" disabled="disabled" aria-disabled="true">
										<option value="10" selected>10</option>
										<option value="50">50</option>
										<option value="100">100</option>
										<option value="250">250</option>
										<option value="500">500</option>
									</select>
								</div>

								<div class="authica-ipr-nav" aria-label="<?php echo esc_attr__( 'Pagination', 'authica' ); ?>">
									<button type="button" class="button authica-ipr-prev" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button>
									<span class="authica-ipr-pageinfo">1/1</span>
									<button type="button" class="button authica-ipr-next" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button>
								</div>
							</div>
						</div>

						<p class="authica-saas-help" style="margin-top:10px;">
							<?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?>
						</p>

						<textarea
							id="authica_emlock_allow_list"
							name="authica_emlock_allow_list"
							rows="8"
							cols="50"
							style="display:none;"><?php echo esc_textarea( implode( "\n", $allow_rows ) ); ?></textarea>
					</div>

				<?php endif; ?>

				<!-- CTA (clickable) -->
				<p class="authica-cta authica-saas-demo-cta">
					<a class="button button-primary button-hero"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
						<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
					</a>
				</p>

			</div>
		</div>
		<?php
	}
}
