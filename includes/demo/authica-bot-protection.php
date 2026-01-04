<?php
/**
 * Authica – Bot Protection (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No AJAX or external scripts
 * - All controls disabled
 * - Upgrade buttons open https://authica.net
 */
defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_submenu_page(
        'authica', // parent slug (your main Authica menu)
        __('Bot Protection', 'authica'),
        __('Bot Protection', 'authica') . ' ' . __('(Pro)', 'authica'),
        'manage_options',
        'authica-captcha',
        'authica_captcha_placeholder_render'
    );
});

// Render visual-only, disabled UI for Bot Protection
function authica_captcha_placeholder_render() { ?>

    <div class="wrap authica-admin-wrap <?php echo esc_attr( authica_is_pro_active() ? 'is-pro' : 'is-free' ); ?>">

      <h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
        <?php esc_html_e('Bot Protection', 'authica'); ?>
        <span class="dashicons dashicons-lock" aria-hidden="true"></span>
      </h1>

      <!-- Card: Bot Protection Overview -->
      <div class="authica-card authica-card--decor">
        <p class="description authica-desc-wide">
          <strong><?php esc_html_e( 'Cloudflare Turnstile', 'authica' ); ?></strong>
          <?php esc_html_e( ' helps protect your login, registration, and password reset forms from bots and automated abuse.', 'authica' ); ?>
          <?php esc_html_e( ' Configure keys, mode, theme, and size.', 'authica' ); ?>
          <br>
          <strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
        </p>
      </div>

      <!-- Card: Configuration (disabled preview) -->
      <div class="authica-card authica-card--decor authica-card--locked">
        <h2><?php esc_html_e('Configuration', 'authica'); ?></h2>

        <table class="form-table" role="presentation">
          <tbody>
          <tr>
            <th scope="row">
              <label for="authica_bot_protection_enabled"><?php esc_html_e('Enable Bot Protection', 'authica'); ?></label>
            </th>
            <td>
              <label>
                <input type="checkbox" id="authica_bot_protection_enabled" disabled />
                <?php esc_html_e('Require Turnstile verification for login, register, and lost password forms.', 'authica'); ?>
              </label>
            </td>
          </tr>

          <tr>
            <th scope="row"><?php esc_html_e('Turnstile Mode', 'authica'); ?></th>
            <td>
              <p class="description authica-desc-medium">
                <strong><?php esc_html_e('Important:', 'authica'); ?></strong>
                <?php esc_html_e(' In the Pro version, Authica can detect and use the recommended Turnstile mode for consistent UX.', 'authica'); ?>
              </p>
            </td>
          </tr>

          <tr>
            <th scope="row">
              <label for="authica_turnstile_site_key"><?php esc_html_e('Turnstile Site Key', 'authica'); ?></label>
            </th>
            <td>
              <input type="text" id="authica_turnstile_site_key" class="regular-text" placeholder="<?php esc_attr_e('Enter your site key', 'authica'); ?>" disabled />
              <p class="description">
                <?php esc_html_e('Find your site key in your Cloudflare dashboard.', 'authica'); ?>
              </p>
            </td>
          </tr>

          <tr>
            <th scope="row">
              <label for="authica_turnstile_secret_key"><?php esc_html_e('Turnstile Secret Key', 'authica'); ?></label>
            </th>
            <td>
              <input type="password" id="authica_turnstile_secret_key" class="regular-text" placeholder="<?php esc_attr_e('Enter your secret key', 'authica'); ?>" disabled />
              <p class="description"><?php esc_html_e('Used for server-side verification. Keep it safe!', 'authica'); ?></p>

              <p class="authica-vspace">
                <button type="button" class="button" disabled><?php esc_html_e('Check keys', 'authica'); ?></button>
                <span class="authica-check-result" style="opacity:.8;"><?php esc_html_e('(Preview only)', 'authica'); ?></span>
              </p>
            </td>
          </tr>

          <tr>
            <th scope="row"><label for="authica_turnstile_theme"><?php esc_html_e('Theme', 'authica'); ?></label></th>
            <td>
              <select id="authica_turnstile_theme" disabled>
                <option value="light"><?php esc_html_e('Light', 'authica'); ?></option>
                <option value="dark"><?php esc_html_e('Dark', 'authica'); ?></option>
                <option value="auto"><?php esc_html_e('Auto', 'authica'); ?></option>
              </select>
              <p class="description"><?php esc_html_e('Choose widget color to match your site.', 'authica'); ?></p>
            </td>
          </tr>
            <tr>
              <th scope="row">
                <label for="authica_turnstile_size"><?php esc_html_e('Captcha Size', 'authica'); ?></label>
              </th>
              <td>
                <div class="authica-size-row">
                  <input type="range" id="authica_turnstile_size" min="70" max="120" step="1"
                         value="100" disabled
                         oninput="this.nextElementSibling.value = this.value + '%'">
                  <output class="authica-size-out">100%</output>
                </div>
                <p class="description"><?php esc_html_e('Adjust widget scale (70%–120%).', 'authica'); ?></p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Card: Widget Preview (static, disabled) -->
      <div class="authica-card authica-card--decor authica-card--locked">
        <h2><?php esc_html_e('Widget Preview', 'authica'); ?></h2>

        <div class="authica-preview-dashed">
          <div class="authica-preview-widget">
            <span style="opacity:.7;"><?php esc_html_e('Turnstile preview (Pro)', 'authica'); ?></span>
          </div>
        </div>

        <p class="description authica-vspace-xs"><?php esc_html_e('Live widget rendering is available in Pro.', 'authica'); ?></p>
      </div>

      <!-- Card: Captcha Statistics (demo values, disabled) -->
      <div class="authica-card authica-card--decor authica-card--locked">
        <h2><?php esc_html_e('Captcha Statistics', 'authica'); ?></h2>

        <div class="authica-stats-flex">
          <table class="form-table authica-stats-table" role="presentation">
            <tr><th scope="row"><?php esc_html_e('Total Served', 'authica'); ?></th><td><strong>—</strong></td></tr>
            <tr><th scope="row"><?php esc_html_e('Total Passed', 'authica'); ?></th><td><strong>—</strong></td></tr>
            <tr><th scope="row"><?php esc_html_e('Total Failed', 'authica'); ?></th><td><strong>—</strong></td></tr>
            <tr><th scope="row"><?php esc_html_e('Success Rate', 'authica'); ?></th><td><strong>—</strong></td></tr>
          </table>

          <div class="authica-chart-wrap authica-preview-chart">
            <div class="authica-chart-placeholder">
              <span style="opacity:.7;"><?php esc_html_e('Chart preview (Pro)', 'authica'); ?></span>
            </div>
          </div>
        </div>
      </div>

  <p class="authica-cta">
      <a class="button button-primary button-hero"
         href="<?php echo esc_url( 'https://authica.net' ); ?>"
         target="_blank" rel="noopener">
          <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
      </a>
  </p>

    </div>

<?php }
