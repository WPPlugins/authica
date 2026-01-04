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
add_action('admin_menu', function () {
	add_submenu_page(
		'authica',
		__('Hide WP Login', 'authica'),
		__('Hide WP Login', 'authica') . ' ' . __('(Pro)', 'authica'),
		'manage_options',
		'authica-hide-login',
		'authica_hide_login_demo_render'
	);
});

/* -----------------------------------------------------------
 * Render disabled UI (mirrors PRO layout)
 * ----------------------------------------------------------- */
function authica_hide_login_demo_render() {
	$pretty   = authica_demo_using_pretty_permalinks();
	$slug     = sanitize_title( (string) get_option('authica_public_login_slug', 'authica-login') );

	$base     = authica_demo_login_base_url();
	$ui_login = add_query_arg('show','login',    $base);
	$ui_reg   = add_query_arg('show','register', $base);
	$ui_lost  = add_query_arg('show','lostpass', $base);

	$recovery_preview = authica_demo_recovery_preview();
	?>
	<div class="wrap authica-admin-wrap is-free">
		<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
			<?php esc_html_e('Hide / Rename wp-login.php', 'authica'); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
		</h1>

		<!-- Intro (same text as PRO, but informational only) -->
		<div class="authica-card authica-card--decor">
			<p class="description">
				<?php esc_html_e(
					'When enabled, direct access to wp-login.php and logged-out wp-admin redirects are blocked. Choose to send a 404 or redirect to a custom page.',
					'authica'
				); ?>
				<br>
				<strong><?php esc_html_e('Current Authica login URL (preview):', 'authica'); ?></strong>
				<a href="<?php echo esc_url( $ui_login ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( $ui_login ); ?>
				</a>
				<br>
				<em>
					<?php
					echo $pretty
						? esc_html__('Permalinks: Pretty. Using /slug/?show=...', 'authica')
						: esc_html__('Permalinks: Plain. Using /?authica_login=1&show=...', 'authica');
					?>
				</em>
				<br>
				<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
			</p>
		</div>

		<!-- Visual-only form (no settings_fields, no submit) -->
		<form>
			<!-- COMBINED: Enable + Behavior (all disabled) -->
			<div class="authica-card authica-card--decor authica-card--locked">
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="authica_hide_login_enabled_demo"><?php esc_html_e('Enable Hide Login', 'authica'); ?></label>
						</th>
						<td>
							<input type="checkbox" id="authica_hide_login_enabled_demo" disabled />
							<p class="description">
								<?php esc_html_e('Blocks core login endpoints. Use the recovery URL below to temporarily allow wp-login.php in your browser.', 'authica'); ?>
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="authica_wp_login_block_mode_demo"><?php esc_html_e('When blocked, respond with', 'authica'); ?></label>
						</th>
						<td>
							<select id="authica_wp_login_block_mode_demo" disabled>
								<option><?php esc_html_e('Send 404 (recommended)', 'authica'); ?></option>
								<option><?php esc_html_e('Redirect to custom page', 'authica'); ?></option>
							</select>
							<p class="description"><?php esc_html_e('404 is stealthier; a custom page is useful for a branded message.', 'authica'); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="authica_block_page_id_demo"><?php esc_html_e('Custom page (if selected above)', 'authica'); ?></label></th>
						<td>
							<?php
							$dropdown_html = wp_dropdown_pages( array(
								'name'              => 'authica_block_page_id_demo',
								'id'                => 'authica_block_page_id_demo',
								'selected'          => 0,
								'show_option_none'  => esc_html__( '— Select a page —', 'authica' ),
								'option_none_value' => 0,
								'echo'              => 0,        // important
								'disabled'          => true,
							) );

							// Echo with an allowlist.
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
				</table>
			</div>

			<!-- RECOVERY (disabled) -->
			<div class="authica-card authica-card--decor authica-card--locked">
				<h2><?php esc_html_e('Emergency Recovery URL', 'authica'); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e('Recovery URL', 'authica'); ?></th>
						<td>
							<input type="text" class="regular-text authica-input-350"
								   value="<?php echo esc_attr($recovery_preview); ?>" readonly disabled />
							<button type="button" class="button button-secondary" disabled>
								<?php esc_html_e('Copy', 'authica'); ?>
							</button>
							<p class="description">
								<?php esc_html_e('Preview only. Pro sets a short-lived cookie to temporarily allow wp-login.php in your browser.', 'authica'); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- LOGIN URLS (logout row removed; disabled) -->
			<div class="authica-card authica-card--decor authica-card--locked">
				<h2><?php esc_html_e('Login URLs', 'authica'); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="authica_public_login_slug_demo"><?php esc_html_e('Custom slug (Pretty permalinks only)', 'authica'); ?></label>
						</th>
						<td>
							<input type="text" id="authica_public_login_slug_demo" class="regular-text"
								   value="<?php echo esc_attr($slug ?: 'authica-login'); ?>" disabled />
							<p class="description">
								<?php
								echo $pretty
									? esc_html__('Shown only when permalinks are Pretty. These URLs keep ?show=...', 'authica')
									: esc_html__('Permalinks are Plain: slug is ignored. Use the query URLs below.', 'authica');
								?>
							</p>
							<p class="description" style="margin-top:8px;">
								<strong><?php esc_html_e('Final URLs:', 'authica'); ?></strong><br>
								<code><?php echo esc_html($ui_login); ?></code> – <?php esc_html_e('Login', 'authica'); ?><br>
								<code><?php echo esc_html($ui_reg); ?></code> – <?php esc_html_e('Register', 'authica'); ?><br>
								<code><?php echo esc_html($ui_lost); ?></code> – <?php esc_html_e('Lost Password', 'authica'); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- Disabled Save; show upgrade CTA instead -->
			<p class="authica-cta" style="margin-top:16px;">
				<a class="button button-primary button-hero"
				   href="<?php echo esc_url('https://authica.net'); ?>"
				   target="_blank" rel="noopener">
					<?php esc_html_e('Get Authica™ Pro', 'authica'); ?>
				</a>
			</p>
		</form>
	</div>
	<?php
}
