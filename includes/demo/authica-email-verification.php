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
defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_submenu_page(
        'authica', // parent slug (your main Authica menu)
        __('Email Verification', 'authica'),
        __('Email Verification', 'authica') . ' ' . __('(Pro)', 'authica'),
        'manage_options',
        'authica-email_verification',
        'authica_email_verification_placeholder_render'
    );
});

// Render visual-only, disabled UI
function authica_email_verification_placeholder_render() { ?>

<div class="wrap authica-admin-wrap <?php echo esc_attr( authica_is_pro_active() ? 'is-pro' : 'is-free' ); ?>">

  <h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
    <?php esc_html_e('Email Verification', 'authica'); ?>
    <span class="dashicons dashicons-lock" aria-hidden="true"></span>
  </h1>

  <!-- Card: Email Verification Overview -->
  <div class="authica-card authica-card--decor">
    <p class="description authica-desc-wide">
      <?php esc_html_e(
        'Require users to confirm their email address before login. This prevents fake registrations, improves deliverability, and ensures a working email on file.',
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

  <!-- Card: General Settings (disabled preview) -->
  <div class="authica-card authica-card--decor authica-card--locked">
    <h2><?php esc_html_e('General Settings', 'authica'); ?></h2>

    <table class="form-table" role="presentation">
      <tbody>
      <tr>
        <th scope="row">
          <label for="authica_email_verification_enabled"><?php esc_html_e('Enable Email Verification', 'authica'); ?></label>
        </th>
        <td>
          <label>
            <input type="checkbox" id="authica_email_verification_enabled" disabled />
            <?php esc_html_e('Activate email verification for new registrations', 'authica'); ?>
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">
          <label for="authica_email_verification_subject"><?php esc_html_e('Verification Email Subject', 'authica'); ?></label>
        </th>
        <td>
          <input type="text" class="regular-text" id="authica_email_verification_subject"
                 placeholder="<?php esc_attr_e('Verify your email address', 'authica'); ?>" disabled />
        </td>
      </tr>

      <tr>
        <th scope="row">
          <label for="authica_email_verification_message"><?php esc_html_e('Verification Email Message', 'authica'); ?></label>
        </th>
        <td>
          <textarea id="authica_email_verification_message" rows="5" cols="50" disabled
            placeholder="<?php esc_attr_e('Hi {user_login}, please click the link below to verify your email: {verification_link}', 'authica'); ?>"></textarea>
          <p class="description">
            <?php esc_html_e('Available tags: {site_name}, {user_login}, {verification_link}', 'authica'); ?>
          </p>
        </td>
      </tr>

      <tr>
        <th scope="row">
          <label for="authica_email_verification_expiry"><?php esc_html_e('Verification Link Expiry', 'authica'); ?></label>
        </th>
        <td>
          <input type="number" min="1" max="168" id="authica_email_verification_expiry" value="24" style="width:80px;" disabled />
          <?php esc_html_e('hours', 'authica'); ?>
        </td>
      </tr>

      <tr>
        <th scope="row">
          <label for="authica_email_verification_resend_enabled"><?php esc_html_e('Allow Resend Verification Email', 'authica'); ?></label>
        </th>
        <td>
          <label>
            <input type="checkbox" id="authica_email_verification_resend_enabled" checked disabled />
            <?php esc_html_e('Users can request a new verification email', 'authica'); ?>
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">
          <label for="authica_email_verification_resend_cooldown"><?php esc_html_e('Resend Cooldown', 'authica'); ?></label>
        </th>
        <td>
          <input type="number" min="1" max="1440" id="authica_email_verification_resend_cooldown" value="10" style="width:80px;" disabled />
          <?php esc_html_e('minutes', 'authica'); ?>
        </td>
      </tr>
      </tbody>
    </table>
  </div>

  <!-- Card: Unverified users table (DEMO - locked) -->
  <div class="authica-card authica-card--decor">
      <h2><?php esc_html_e( 'Unverified Users', 'authica' ); ?></h2>

      <?php
      // DEMO sample rows (locked).
      $demo_unverified_users = array(
          array(
              'ID'             => 101,
              'user_login'     => 'test',
              'user_email'     => 'emil@simunovic.net',
              'user_registered'=> '2025-12-14 18:26:00',
          ),
          array(
              'ID'             => 102,
              'user_login'     => 'maria',
              'user_email'     => 'maria@example.com',
              'user_registered'=> '2025-12-12 09:14:00',
          ),
          array(
              'ID'             => 103,
              'user_login'     => 'agency-admin',
              'user_email'     => 'agency@example.com',
              'user_registered'=> '2025-12-10 21:40:00',
          ),
      );
      ?>

      <div class="authica-unverified-table-wrap" style="max-width:none;">
          <table class="widefat">
              <thead>
                  <tr>
                      <th><?php esc_html_e( 'Username', 'authica' ); ?></th>
                      <th><?php esc_html_e( 'Email', 'authica' ); ?></th>
                      <th><?php esc_html_e( 'Registered', 'authica' ); ?></th>
                      <th><?php esc_html_e( 'Actions', 'authica' ); ?></th>
                  </tr>
              </thead>

              <tbody>
                  <?php foreach ( $demo_unverified_users as $user ) : ?>
                      <?php
                      $registered = date_i18n( 'Y-m-d H:i', strtotime( (string) $user['user_registered'] ) );
                      ?>
                      <tr>
                          <td><?php echo esc_html( (string) $user['user_login'] ); ?></td>
                          <td><?php echo esc_html( (string) $user['user_email'] ); ?></td>
                          <td><?php echo esc_html( $registered ); ?></td>
                          <td>
                              <form action="#" method="post" style="display:inline;">
                                  <input type="hidden" name="authica_resend_user_id" value="<?php echo esc_attr( (int) $user['ID'] ); ?>">
                                  <button class="button" type="button" disabled aria-disabled="true">
                                      <?php esc_html_e( 'Resend Email', 'authica' ); ?>
                                  </button>
                              </form>

                              <form action="#" method="post" style="display:inline;">
                                  <input type="hidden" name="authica_delete_user_id" value="<?php echo esc_attr( (int) $user['ID'] ); ?>">
                                  <button class="button authica-danger-button" type="button" disabled aria-disabled="true">
                                      <?php esc_html_e( 'Delete User', 'authica' ); ?>
                                  </button>
                              </form>
                          </td>
                      </tr>
                  <?php endforeach; ?>
              </tbody>
          </table>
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
