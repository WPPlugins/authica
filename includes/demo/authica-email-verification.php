<?php
/**
 * Authica – Email Verification (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No hooks beyond admin_menu
 * - No reads/writes or AJAX
 * - All controls disabled
 * - Upgrade buttons link to https://authica.net and remain clickable
 */
defined( 'ABSPATH' ) || exit;

// Register Email Verification under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica', // parent slug (your main Authica menu)
		__( 'Email Verification', 'authica' ),
		__( 'Email Verification', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
		'manage_options',
		'authica-email_verification',
		'authica_email_verification_placeholder_render'
	);
}, 20);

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

	$script_rel  = 'includes/demo/authica-email-verification.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-email-verification-demo', $script_url, array(), (string) filemtime( $script_path ), true );
	}
}

// Render visual-only, disabled UI (SaaS layout)
function authica_email_verification_placeholder_render() { ?>

	<div class="wrap authica-saas-admin authica-admin-wrap is-free authica-saas-page authica-saas-page--email-verification authica-saas-page--demo">

		

	<style id="authica-email-verification-table-ui">
		.wrap.authica-saas-page--email-verification .authica-ipr-toolbar{
			display:flex;
			align-items:center;
			gap:6px;
			margin-top:10px;
			flex-wrap:nowrap;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-toolbar--bottom{
			justify-content:flex-end;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-toolbar__right{
			margin-left:auto;
			display:flex;
			align-items:center;
			justify-content:flex-end;
			gap:6px;
			flex-wrap:nowrap;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-pagesize-wrap{
			display:inline-flex;
			align-items:center;
			gap:6px;
			margin:0;
			white-space:nowrap;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-nav{
			display:inline-flex;
			align-items:center;
			gap:8px;
			white-space:nowrap;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-pageinfo{
			min-width:36px;
			text-align:center;
			white-space:nowrap;
		}
		.wrap.authica-saas-page--email-verification th.authica-al-actions-col,
		.wrap.authica-saas-page--email-verification td.authica-al-actions-cell{
			width:60px;
			min-width:60px;
			max-width:60px;
			text-align:right;
			white-space:nowrap;
		}
		.wrap.authica-saas-page--email-verification .authica-saas-card--panel{
			overflow:visible;
		}
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap,
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap .authica-ipr-table,
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap .authica-ipr-table tbody,
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap .authica-ipr-table tr,
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap .authica-ipr-table td{
			overflow:visible;
		}
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap{
			position:relative;
			z-index:2;
		}
		.wrap.authica-saas-page--email-verification .authica-ipr-toolbar--bottom{
			position:relative;
			z-index:1;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions{
			position:relative;
			display:inline-flex;
			justify-content:flex-end;
			width:100%;
			z-index:1;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions.is-open{
			z-index:10001;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-toggle{
			background:transparent;
			border:0;
			box-shadow:none;
			padding:6px 8px;
			min-width:0;
			cursor:pointer;
			border-radius:10px;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-toggle:hover{
			background:rgba(0,0,0,0.06);
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-toggle:focus{
			outline:none;
			box-shadow:0 0 0 2px rgba(0,115,170,0.25);
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-toggle .dashicons{
			width:18px;
			height:18px;
			font-size:18px;
			vertical-align:middle;
			line-height:0.85;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-menu{
			position:absolute;
			top:calc(100% + 6px);
			right:0;
			min-width:170px;
			background:#fff;
			border:1px solid rgba(0,0,0,0.14);
			border-radius:12px;
			box-shadow:0 10px 24px rgba(0,0,0,0.12);
			padding:6px;
			display:none;
			z-index:9999;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions.is-open .authica-al-actions-menu{
			display:block;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions.is-left .authica-al-actions-menu{
			right:auto;
			left:0;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-menu form{
			margin:0;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-item{
			display:block;
			padding:8px 10px;
			border-radius:10px;
			color:#111;
			text-decoration:none;
			font-size:13px;
			line-height:1.2;
		}
		.wrap.authica-saas-page--email-verification button.authica-al-actions-item{
			background:transparent;
			border:0;
			width:100%;
			text-align:left;
			cursor:pointer;
		}
		.wrap.authica-saas-page--email-verification button.authica-al-actions-item:hover,
		.wrap.authica-saas-page--email-verification button.authica-al-actions-item:focus{
			text-decoration:none !important;
		}
		.wrap.authica-saas-page--email-verification button.authica-al-actions-item:disabled{
			opacity:0.55;
			cursor:default;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-item:hover{
			background:rgba(0,0,0,0.06);
			text-decoration:none !important;
		}
		.wrap.authica-saas-page--email-verification .authica-al-actions-item.is-danger{
			color:#b32d2e;
		}
		.wrap.authica-saas-page--email-verification .authica-unverified-table-wrap .authica-saas-empty{
			margin:10px 0;
		}
	</style>
<!-- Header -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">

                    <h1 class="authica-saas-pagehead__title authica-saas-title--lock">
                        <?php esc_html_e( 'Email Verification', 'authica' ); ?>
                        <span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
                    </h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e(
							'Email Verification helps protect your site by requiring users to confirm their email address before they can log in. When enabled, new users receive a unique verification link via email after registering. Their account will remain inactive until they verify their address. This prevents fake registrations, increases security, and ensures you always have a working email on file.',
							'authica'
						); ?>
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
                   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
                   aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
                   title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
                    <span class="dashicons dashicons-undo" aria-hidden="true"></span>
                </a>
			</div>
		</div>

		<div class="authica-saas-stack">

			<!-- Card: General Settings (disabled preview) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">

				<table class="form-table authica-saas-form-table" role="presentation">
					<tbody>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_enabled"><?php esc_html_e( 'Enable Email Verification', 'authica' ); ?></label>
							</th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" id="authica_email_verification_enabled" disabled aria-disabled="true" />
									<?php esc_html_e( 'Activate email verification for new registrations', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_subject"><?php esc_html_e( 'Verification Email Subject', 'authica' ); ?></label>
							</th>
							<td>
								<input type="text"
									   class="regular-text authica-saas-input"
									   id="authica_email_verification_subject"
									   placeholder="<?php echo esc_attr__( 'Verify your email address', 'authica' ); ?>"
									   disabled aria-disabled="true" />
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_message"><?php esc_html_e( 'Verification Email Message', 'authica' ); ?></label>
							</th>
							<td>
								<textarea id="authica_email_verification_message"
										  rows="6"
										  class="large-text authica-saas-textarea"
										  disabled aria-disabled="true"
										  placeholder="<?php echo esc_attr__( 'Hi {user_login}, please click the link below to verify your email: {verification_link}', 'authica' ); ?>"></textarea>
								<p class="description authica-saas-help">
									<?php esc_html_e( 'Available tags: {site_name}, {user_login}, {verification_link}', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_expiry"><?php esc_html_e( 'Verification Link Expiry', 'authica' ); ?></label>
							</th>
							<td class="authica-saas-inline">
								<input type="number"
									   min="1" max="168"
									   id="authica_email_verification_expiry"
									   value="24"
									   class="authica-saas-input authica-saas-input--num"
									   disabled aria-disabled="true" />
								<span class="authica-saas-unit"><?php esc_html_e( 'hours', 'authica' ); ?></span>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_resend_enabled"><?php esc_html_e( 'Allow Resend Verification Email', 'authica' ); ?></label>
							</th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" id="authica_email_verification_resend_enabled" checked disabled aria-disabled="true" />
									<?php esc_html_e( 'Users can request a new verification email', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_resend_cooldown"><?php esc_html_e( 'Resend Cooldown', 'authica' ); ?></label>
							</th>
							<td class="authica-saas-inline">
								<input type="number"
									   min="1" max="1440"
									   id="authica_email_verification_resend_cooldown"
									   value="10"
									   class="authica-saas-input authica-saas-input--num"
									   disabled aria-disabled="true" />
								<span class="authica-saas-unit"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
							</td>
						</tr>

					</tbody>
				</table>

			</div>

			<!-- Card: Unverified users table (DEMO - locked) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">

				<h2 class="authica-saas-h2"><?php esc_html_e( 'Unverified Users', 'authica' ); ?></h2>

				<?php
				// DEMO sample rows (locked).
				$demo_unverified_users = array(
					array(
						'ID'              => 101,
						'user_login'      => 'john',
						'user_email'      => 'john@smith.net',
						'user_registered' => '2025-12-14 18:26:00',
					),
					array(
						'ID'              => 102,
						'user_login'      => 'maria',
						'user_email'      => 'maria@example.com',
						'user_registered' => '2025-12-12 09:14:00',
					),
					array(
						'ID'              => 103,
						'user_login'      => 'agency-admin',
						'user_email'      => 'agency@example.com',
						'user_registered' => '2025-12-10 21:40:00',
					),
				);
				?>

				<div class="authica-unverified-table-wrap authica-saas-tablewrap" style="max-width:none;">
					<table id="authica-unverified-users-table-demo" class="widefat fixed striped authica-saas-table authica-ipr-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Username', 'authica' ); ?></th>
								<th><?php esc_html_e( 'Email', 'authica' ); ?></th>
								<th><?php esc_html_e( 'Registered', 'authica' ); ?></th>
								<th class="authica-al-actions-col"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
							</tr>
						</thead>

						<tbody>
							<?php if ( ! empty( $demo_unverified_users ) ) : ?>
								<?php foreach ( $demo_unverified_users as $user ) : ?>
									<?php $registered = date_i18n( 'Y-m-d H:i', strtotime( (string) $user['user_registered'] ) ); ?>
									<tr>
										<td><?php echo esc_html( (string) $user['user_login'] ); ?></td>
										<td><?php echo esc_html( (string) $user['user_email'] ); ?></td>
										<td><?php echo esc_html( $registered ); ?></td>
										<td class="authica-al-actions-cell" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>">
											<div class="authica-al-actions">
												<button type="button" class="authica-al-actions-toggle" aria-haspopup="true" aria-expanded="false">
													<span class="dashicons dashicons-menu" aria-hidden="true"></span>
													<span class="screen-reader-text"><?php esc_html_e( 'Actions', 'authica' ); ?></span>
												</button>
												<div class="authica-al-actions-menu" role="menu">
													<button type="button" class="authica-al-actions-item" role="menuitem" disabled aria-disabled="true">
														<?php esc_html_e( 'Resend Email', 'authica' ); ?>
													</button>
													<button type="button" class="authica-al-actions-item is-danger" role="menuitem" disabled aria-disabled="true">
														<?php esc_html_e( 'Delete User', 'authica' ); ?>
													</button>
												</div>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else : ?>
								<tr>
									<td colspan="4"><p class="authica-saas-empty" style="margin:10px 0;"><em><?php esc_html_e( 'No unverified users found.', 'authica' ); ?></em></p></td>
								</tr>
							<?php endif; ?>
						</tbody>

					</table>
				</div>

				<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-unverified-users-table-demo">
					<div class="authica-ipr-toolbar__right" data-table="authica-unverified-users-table-demo">
						<label class="authica-ipr-pagesize-wrap"><span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span><select class="authica-ipr-pagesize" disabled aria-disabled="true"><option value="10">10</option><option value="50" selected>50</option><option value="100">100</option><option value="250">250</option><option value="500">500</option></select></label>
						<div class="authica-ipr-nav"><button type="button" class="button authica-ipr-prev" disabled aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button><span class="authica-ipr-pageinfo">1/1</span><button type="button" class="button authica-ipr-next" disabled aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button></div>
					</div>
				</div>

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

<?php }
