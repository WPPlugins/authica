<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * DEV-only Authica UI helper library.
 *
 * Keep this file isolated inside /includes/ui-core. It should remain usable by
 * the DEV preview workspace without depending on non-DEV UI assets.
 */

if ( ! class_exists( 'Authica_UI_Dev_Library' ) ) {
	/**
	 * DEV-local Authica UI token registry.
	 *
	 * This registry belongs to the isolated /includes/ui-core helper workspace.
	 * It defines canonical DEV token classes for the shared DEV UI CSS and
	 * the DEV preview page without depending on the rest of the plugin page CSS.
	 */
	final class Authica_UI_Dev_Library {
		/**
		 * Canonical UI token map.
		 *
		 * @return array<string, array<string, mixed>>
		 */
		public static function token_map(): array {
			static $map = null;

			if ( null !== $map ) {
				return $map;
			}

			$map = array(
				'authica-ui-button-cta-46' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'Upgrade to Pro →',
					'legacy_class' => 'authica-ui-btn-primary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'Upgrade to Pro →',
					'legacy_class' => 'authica-ui-btn-primary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-secondary-46' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'Upgrade to Pro →',
					'legacy_class' => 'authica-ui-btn-secondary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-secondary-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'Upgrade to Pro →',
					'legacy_class' => 'authica-ui-btn-secondary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-trial-46' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'Start Pro Trial →',
					'legacy_class' => 'authica-ui-btn-primary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-trial-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'Start Pro Trial →',
					'legacy_class' => 'authica-ui-btn-primary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-trial-secondary-46' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'Start Pro Trial →',
					'legacy_class' => 'authica-ui-btn-secondary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-cta-trial-secondary-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'Start Pro Trial →',
					'legacy_class' => 'authica-ui-btn-secondary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-primary-46' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'primary',
					'legacy_class' => 'authica-ui-btn-primary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-primary-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'primary-disabled',
					'legacy_class' => 'authica-ui-btn-primary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-secondary-46' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'secondary',
					'legacy_class' => 'authica-ui-btn-secondary',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-secondary-46-disabled' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'secondary-disabled',
					'legacy_class' => 'authica-ui-btn-secondary-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-primary-30' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'primary30',
					'legacy_class' => 'authica-ui-btn-primary30',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-primary-30-disabled' => array(
					'component'    => 'button',
					'variant'      => 'primary',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'primary30-disabled',
					'legacy_class' => 'authica-ui-btn-primary30-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-secondary-30' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'secondary30',
					'legacy_class' => 'authica-ui-btn-secondary30',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-button-secondary-30-disabled' => array(
					'component'    => 'button',
					'variant'      => 'secondary',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'secondary30-disabled',
					'legacy_class' => 'authica-ui-btn-secondary30-disabled',
					'base_classes' => array( 'authica-ui-btn' ),
				),
				'authica-ui-tabs-46' => array(
					'component'    => 'tabs',
					'size'         => '46',
					'state'        => 'default',
					'label'        => 'tabs-46',
					'legacy_class' => 'authica-ui-tabs46',
					'equal_width'  => true,
					'hover_state'  => 'fill-soft-label-strong-no-border',
					'base_classes' => array( 'authica-ui-tabs', 'authica-ui-tabs--46' ),
				),
				'authica-ui-tabs-46-disabled' => array(
					'component'    => 'tabs',
					'size'         => '46',
					'state'        => 'disabled',
					'label'        => 'tabs-46-disabled',
					'legacy_class' => 'authica-ui-tabs46-disabled',
					'equal_width'  => true,
					'hover_state'  => 'fill-soft-label-strong-no-border',
					'base_classes' => array( 'authica-ui-tabs', 'authica-ui-tabs--46' ),
				),
				'authica-ui-tabs-30' => array(
					'component'    => 'tabs',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'tabs-30',
					'legacy_class' => 'authica-ui-tabs30',
					'equal_width'  => true,
					'hover_state'  => 'fill-soft-label-strong-no-border',
					'base_classes' => array( 'authica-ui-tabs', 'authica-ui-tabs--30' ),
				),
				'authica-ui-tabs-30-disabled' => array(
					'component'    => 'tabs',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'tabs-30-disabled',
					'legacy_class' => 'authica-ui-tabs30-disabled',
					'equal_width'  => true,
					'hover_state'  => 'fill-soft-label-strong-no-border',
					'base_classes' => array( 'authica-ui-tabs', 'authica-ui-tabs--30' ),
				),
				'authica-ui-menu-button-30' => array(
					'component'    => 'menu-button',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'menu-button-30',
					'legacy_class' => 'authica-ui-menu-btn',
					'base_classes' => array( 'authica-ui-menu-btn' ),
				),
				'authica-ui-menu-button-30-disabled' => array(
					'component'    => 'menu-button',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'menu-button-30-disabled',
					'legacy_class' => 'authica-ui-menu-btn-disabled',
					'base_classes' => array( 'authica-ui-menu-btn' ),
				),
				'authica-ui-textbox-30' => array(
					'component'    => 'textbox',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'textbox-30',
					'legacy_class' => 'authica-ui-textbox',
					'base_classes' => array( 'authica-ui-textbox' ),
				),
				'authica-ui-textbox-30-disabled' => array(
					'component'    => 'textbox',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'textbox-30-disabled',
					'legacy_class' => 'authica-ui-textbox-disabled',
					'base_classes' => array( 'authica-ui-textbox' ),
				),
				'authica-ui-datebox-30' => array(
					'component'    => 'datebox',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'datebox-30',
					'legacy_class' => 'authica-ui-datebox',
					'base_classes' => array( 'authica-ui-datebox' ),
				),
				'authica-ui-datebox-30-disabled' => array(
					'component'    => 'datebox',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'datebox-30-disabled',
					'legacy_class' => 'authica-ui-datebox-disabled',
					'base_classes' => array( 'authica-ui-datebox' ),
				),
				'authica-ui-numberbox-30' => array(
					'component'    => 'numberbox',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'numberbox-30',
					'legacy_class' => 'authica-ui-numberbox',
					'base_classes' => array( 'authica-ui-numberbox' ),
				),
				'authica-ui-numberbox-30-disabled' => array(
					'component'    => 'numberbox',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'numberbox-30-disabled',
					'legacy_class' => 'authica-ui-numberbox-disabled',
					'base_classes' => array( 'authica-ui-numberbox' ),
				),
				'authica-ui-textarea-60' => array(
					'component'    => 'textarea',
					'size'         => '60',
					'state'        => 'default',
					'label'        => 'textarea-60',
					'legacy_class' => 'authica-ui-textarea',
					'base_classes' => array( 'authica-ui-textarea' ),
				),
				'authica-ui-textarea-60-disabled' => array(
					'component'    => 'textarea',
					'size'         => '60',
					'state'        => 'disabled',
					'label'        => 'textarea-60-disabled',
					'legacy_class' => 'authica-ui-textarea-disabled',
					'base_classes' => array( 'authica-ui-textarea' ),
				),
				'authica-ui-textarea-70' => array(
					'component'    => 'textarea',
					'size'         => '70',
					'state'        => 'default',
					'label'        => 'textarea-70',
					'legacy_class' => 'authica-ui-textarea',
					'base_classes' => array( 'authica-ui-textarea' ),
				),
				'authica-ui-textarea-70-disabled' => array(
					'component'    => 'textarea',
					'size'         => '70',
					'state'        => 'disabled',
					'label'        => 'textarea-70-disabled',
					'legacy_class' => 'authica-ui-textarea-disabled',
					'base_classes' => array( 'authica-ui-textarea' ),
				),
				'authica-ui-selectbox-30' => array(
					'component'    => 'selectbox',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'selectbox-30',
					'legacy_class' => 'authica-ui-selectbox',
					'base_classes' => array( 'authica-ui-selectbox' ),
				),
				'authica-ui-selectbox-30-disabled' => array(
					'component'    => 'selectbox',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'selectbox-30-disabled',
					'legacy_class' => 'authica-ui-selectbox-disabled',
					'base_classes' => array( 'authica-ui-selectbox' ),
				),
				'authica-ui-slider-30' => array(
					'component'    => 'slider',
					'size'         => '30',
					'state'        => 'default',
					'label'        => 'slider-30',
					'legacy_class' => 'authica-ui-slider',
					'base_classes' => array( 'authica-ui-slider' ),
				),
				'authica-ui-slider-30-disabled' => array(
					'component'    => 'slider',
					'size'         => '30',
					'state'        => 'disabled',
					'label'        => 'slider-30-disabled',
					'legacy_class' => 'authica-ui-slider-disabled',
					'base_classes' => array( 'authica-ui-slider' ),
				),
				'authica-ui-checkbox-30-checked' => array(
					'component'    => 'checkbox',
					'size'         => '30',
					'state'        => 'checked',
					'label'        => 'checkbox-30-checked',
					'legacy_class' => 'authica-ui-check-checked',
					'hover_state'  => 'fill-medium',
					'base_classes' => array( 'authica-ui-check-control' ),
				),
				'authica-ui-checkbox-30-checked-disabled' => array(
					'component'    => 'checkbox',
					'size'         => '30',
					'state'        => 'checked-disabled',
					'label'        => 'checkbox-30-checked-disabled',
					'legacy_class' => 'authica-ui-check-checked-disabled',
					'hover_state'  => 'none',
					'base_classes' => array( 'authica-ui-check-control' ),
				),
				'authica-ui-checkbox-30-unchecked' => array(
					'component'    => 'checkbox',
					'size'         => '30',
					'state'        => 'unchecked',
					'label'        => 'checkbox-30-unchecked',
					'legacy_class' => 'authica-ui-check-unchecked',
					'x_color'      => 'secondary-strong',
					'hover_state'  => 'fill-medium',
					'base_classes' => array( 'authica-ui-check-control' ),
				),
				'authica-ui-checkbox-30-unchecked-disabled' => array(
					'component'    => 'checkbox',
					'size'         => '30',
					'state'        => 'unchecked-disabled',
					'label'        => 'checkbox-30-unchecked-disabled',
					'legacy_class' => 'authica-ui-check-unchecked-disabled',
					'x_color'      => 'muted-dim',
					'outline_state'=> 'disabled-visible-light-thumb-soft-plus',
					'hover_state'  => 'none',
					'base_classes' => array( 'authica-ui-check-control' ),
				),
				'authica-ui-card-regular' => array(
					'component'    => 'card',
					'variant'      => 'regular',
					'size'         => 'default',
					'state'        => 'default',
					'label'        => 'card-regular',
					'legacy_class' => 'authica-ui-card',
					'base_classes' => array( 'authica-ui-card' ),
				),
				'authica-ui-card-status-y' => array(
					'component'    => 'card',
					'variant'      => 'status-y',
					'size'         => 'default',
					'state'        => 'default',
					'label'        => 'card-status-y',
					'legacy_class' => 'authica-ui-card-status-y',
					'base_classes' => array( 'authica-ui-card', 'authica-ui-card--status', 'authica-ui-card--status-y' ),
				),
				'authica-ui-card-status-g' => array(
					'component'    => 'card',
					'variant'      => 'status-g',
					'size'         => 'default',
					'state'        => 'default',
					'label'        => 'card-status-g',
					'legacy_class' => 'authica-ui-card-status-g',
					'base_classes' => array( 'authica-ui-card', 'authica-ui-card--status', 'authica-ui-card--status-g' ),
				),
				'authica-ui-card-status-r' => array(
					'component'    => 'card',
					'variant'      => 'status-r',
					'size'         => 'default',
					'state'        => 'default',
					'label'        => 'card-status-r',
					'legacy_class' => 'authica-ui-card-status-r',
					'base_classes' => array( 'authica-ui-card', 'authica-ui-card--status', 'authica-ui-card--status-r' ),
				),

				'authica-ui-page-title' => array(
					'component'    => 'typography',
					'variant'      => 'page-title',
					'size'         => 'xl',
					'state'        => 'default',
					'label'        => 'page-title',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-page-subtitle' => array(
					'component'    => 'typography',
					'variant'      => 'page-subtitle',
					'size'         => 'md',
					'state'        => 'default',
					'label'        => 'page-subtitle',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-section-title' => array(
					'component'    => 'typography',
					'variant'      => 'section-title',
					'size'         => 'lg',
					'state'        => 'default',
					'label'        => 'section-title',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-card-title' => array(
					'component'    => 'typography',
					'variant'      => 'card-title',
					'size'         => 'md',
					'state'        => 'default',
					'label'        => 'card-title',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-body' => array(
					'component'    => 'typography',
					'variant'      => 'body',
					'size'         => 'md',
					'state'        => 'default',
					'label'        => 'body',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-muted' => array(
					'component'    => 'typography',
					'variant'      => 'muted',
					'size'         => 'sm',
					'state'        => 'default',
					'label'        => 'muted',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-label' => array(
					'component'    => 'typography',
					'variant'      => 'label',
					'size'         => 'xs',
					'state'        => 'default',
					'label'        => 'label',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-meta' => array(
					'component'    => 'typography',
					'variant'      => 'meta',
					'size'         => 'xs',
					'state'        => 'default',
					'label'        => 'meta',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-table-heading' => array(
					'component'    => 'typography',
					'variant'      => 'table-heading',
					'size'         => 'xs',
					'state'        => 'default',
					'label'        => 'table-heading',
					'legacy_class' => '',
					'base_classes' => array( 'authica-ui-type' ),
				),
				'authica-ui-table-default' => array(
					'component'    => 'table',
					'size'         => 'default',
					'state'        => 'default',
					'label'        => 'table-default',
					'legacy_class' => 'authica-ui-table',
					'base_classes' => array( 'authica-ui-table-shell' ),
				),
				'authica-ui-table-default-disabled' => array(
					'component'    => 'table',
					'size'         => 'default',
					'state'        => 'disabled',
					'label'        => 'table-default-disabled',
					'legacy_class' => 'authica-ui-table-disabled',
					'base_classes' => array( 'authica-ui-table-shell' ),
				),
			);

			return $map;
		}

		/**
		 * @return array<string, mixed>
		 */
		public static function get_token_config( string $token ): array {
			$map = self::token_map();
			return isset( $map[ $token ] ) ? $map[ $token ] : array();
		}

		public static function has_token( string $token ): bool {
			$map = self::token_map();
			return isset( $map[ $token ] );
		}

		public static function get_label( string $token ): string {
			$config = self::get_token_config( $token );
			return isset( $config['label'] ) ? (string) $config['label'] : $token;
		}

		public static function get_legacy_class( string $token ): string {
			$config = self::get_token_config( $token );
			return isset( $config['legacy_class'] ) ? (string) $config['legacy_class'] : '';
		}

		/**
		 * @return array<int, string>
		 */
		public static function get_base_classes( string $token ): array {
			$config = self::get_token_config( $token );
			if ( isset( $config['base_classes'] ) && is_array( $config['base_classes'] ) ) {
				return array_values( array_filter( array_map( 'strval', $config['base_classes'] ) ) );
			}

			return array();
		}

		/**
		 * Build a migration-safe class string.
		 *
		 * The returned value contains:
		 * - the canonical token class
		 * - the current legacy class used by the existing CSS
		 * - any supplied extra classes
		 *
		 * @param string              $token         Canonical Authica UI token.
		 * @param array<int, string>  $extra_classes Extra classes to append.
		 * @param array<int, string>  $prepend       Classes to prepend before token output.
		 */
		public static function build_class_attr( string $token, array $extra_classes = array(), array $prepend = array() ): string {
			$classes = array_merge(
				$prepend,
				self::get_base_classes( $token ),
				array( self::get_legacy_class( $token ), $token ),
				$extra_classes
			);

			$classes = array_map( 'trim', $classes );
			$classes = array_filter( $classes );
			$classes = array_unique( $classes );

			return implode( ' ', $classes );
		}
	}
}


if ( ! function_exists( 'authica_ui_token_class' ) ) {
	function authica_ui_token_class( string $token, array $extra_classes = array(), array $prepend_classes = array() ): string {
		if ( class_exists( 'Authica_UI_Dev_Library' ) ) {
			return Authica_UI_Dev_Library::build_class_attr( $token, $extra_classes, $prepend_classes );
		}

		$classes = array_merge( $prepend_classes, array( $token ), $extra_classes );
		$classes = array_map( 'trim', $classes );
		$classes = array_filter( $classes );
		$classes = array_unique( $classes );

		return implode( ' ', $classes );
	}
}


if ( ! function_exists( 'authica_ui_render_selectbox' ) ) {
	/**
	 * Render the canonical shared UI selectbox markup.
	 *
	 * @param array<string, mixed> $args Selectbox config.
	 */
	function authica_ui_render_selectbox( array $args ): void {
		static $dropdown_index = 0;

		$token_class           = isset( $args['token_class'] ) ? (string) $args['token_class'] : 'authica-ui-selectbox-30';
		$disabled              = ! empty( $args['disabled'] );
		$options               = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array();
		$native_select_class   = isset( $args['native_select_class'] ) ? trim( (string) $args['native_select_class'] ) : '';
		$select_id             = isset( $args['id'] ) && '' !== (string) $args['id'] ? sanitize_html_class( (string) $args['id'] ) : '';
		$current               = isset( $args['current'] ) ? (string) $args['current'] : '';
		$name                  = isset( $args['name'] ) ? (string) $args['name'] : '';
		$include_native_select = ! empty( $args['include_native_select'] );
		$select_attr           = isset( $args['select_data_attr'] ) ? (string) $args['select_data_attr'] : '';
		$wrapper_attr          = isset( $args['wrapper_data_attr'] ) ? (string) $args['wrapper_data_attr'] : '';
		$button_label          = isset( $args['button_label'] ) ? (string) $args['button_label'] : '';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();

		if ( isset( $args['menu_id'] ) && '' !== (string) $args['menu_id'] ) {
			$menu_id = sanitize_html_class( (string) $args['menu_id'] );
		} else {
			$dropdown_index++;
			$menu_id = 'authica-ui-selectbox-menu-' . $dropdown_index;
		}

		foreach ( $options as $option_value => $option_label ) {
			if ( (string) $option_value === $current ) {
				$button_label = (string) $option_label;
				break;
			}
		}

		if ( '' === $button_label && ! empty( $options ) ) {
			$first_label  = reset( $options );
			$button_label = is_string( $first_label ) ? $first_label : '';
		}

		$wrapper_classes    = array_merge( array( 'authica-ui-control-shell', 'authica-ui-select-demo' ), $disabled ? array( 'authica-is-disabled' ) : array(), $extra_wrapper_classes );
		$wrapper_class_attr = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		$button_class       = authica_ui_token_class( $token_class, $disabled ? array( 'authica-is-disabled' ) : array() );
		?>
		<div class="<?php echo esc_attr( $wrapper_class_attr ); ?>" data-authica-ui-dropdown data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"<?php echo '' !== $wrapper_attr ? ' ' . esc_attr( $wrapper_attr ) . '="1"' : ''; ?>>
			<?php if ( $include_native_select ) : ?>
				<select<?php echo '' !== $select_id ? ' id="' . esc_attr( $select_id ) . '"' : ''; ?> name="<?php echo esc_attr( $name ); ?>" class="authica-ui-select-native<?php echo '' !== $native_select_class ? ' ' . esc_attr( $native_select_class ) : ''; ?>"<?php echo '' !== $select_attr ? ' ' . esc_attr( $select_attr ) . '="1"' : ''; ?><?php echo $disabled ? ' disabled="disabled" aria-disabled="true"' : ''; ?>>
					<?php foreach ( $options as $option_value => $option_label ) : ?>
						<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( $current, (string) $option_value ); ?>><?php echo esc_html( (string) $option_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>
			<button
				type="button"
				class="<?php echo esc_attr( $button_class ); ?>"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
				aria-label="<?php echo esc_attr( $token_class ); ?>"
				aria-haspopup="listbox"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $menu_id ); ?>"
				<?php echo $disabled ? 'disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>
			>
				<span class="authica-ui-selectbox__value"><?php echo esc_html( $button_label ); ?></span>
				<span class="authica-ui-selectbox__arrow" aria-hidden="true"></span>
			</button>
			<div class="authica-ui-select-demo__menu" id="<?php echo esc_attr( $menu_id ); ?>" role="listbox" hidden>
				<?php foreach ( $options as $option_value => $option_label ) : ?>
					<button
						type="button"
						class="authica-ui-select-demo__option<?php echo ( (string) $option_value === $current ) ? ' authica-is-selected' : ''; ?>"
						role="option"
						aria-selected="<?php echo ( (string) $option_value === $current ) ? 'true' : 'false'; ?>"
						data-value="<?php echo esc_attr( (string) $option_value ); ?>"
					>
						<?php echo esc_html( (string) $option_label ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}



if ( ! function_exists( 'authica_ui_render_numberbox' ) ) {
	/**
	 * Render the canonical shared UI numberbox markup.
	 *
	 * @param array<string, mixed> $args Numberbox config.
	 */
	function authica_ui_render_numberbox( array $args ): void {
		$token_class           = isset( $args['token_class'] ) ? (string) $args['token_class'] : 'authica-ui-numberbox-30';
		$disabled              = ! empty( $args['disabled'] );
		$name                  = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value                 = isset( $args['value'] ) ? (string) $args['value'] : '42';
		$min                   = isset( $args['min'] ) ? (string) $args['min'] : '0';
		$max                   = isset( $args['max'] ) ? (string) $args['max'] : '48';
		$step                  = isset( $args['step'] ) ? (string) $args['step'] : '1';
		$input_id              = isset( $args['id'] ) && '' !== (string) $args['id'] ? sanitize_html_class( (string) $args['id'] ) : '';
		$data_attr_name        = isset( $args['data_attr_name'] ) ? (string) $args['data_attr_name'] : '';
		$data_attr_value       = isset( $args['data_attr_value'] ) ? (string) $args['data_attr_value'] : '';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();

		$wrapper_classes    = array_merge( array( 'authica-ui-control-shell', 'authica-ui-numberbox-shell' ), $disabled ? array( 'authica-is-disabled' ) : array(), $extra_wrapper_classes );
		$wrapper_class_attr = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		$input_class        = authica_ui_token_class( $token_class, $disabled ? array( 'authica-is-disabled' ) : array() );
		?>
		<span class="<?php echo esc_attr( $wrapper_class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<?php if ( $disabled ) : ?>
				<span
					class="authica-ui-numberbox-value authica-is-disabled"
					role="spinbutton"
					aria-disabled="true"
					aria-valuenow="<?php echo esc_attr( $value ); ?>"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
				><?php echo esc_html( $value ); ?></span>
			<?php else : ?>
				<input
					<?php echo '' !== $input_id ? 'id="' . esc_attr( $input_id ) . '"' : ''; ?>
					type="text"
					class="<?php echo esc_attr( $input_class ); ?>"
					name="<?php echo esc_attr( $name ); ?>"
					min="<?php echo esc_attr( $min ); ?>"
					max="<?php echo esc_attr( $max ); ?>"
					step="<?php echo esc_attr( $step ); ?>"
					inputmode="numeric"
					pattern="[0-9]*"
					value="<?php echo esc_attr( $value ); ?>"
					data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
					role="spinbutton"
					aria-valuenow="<?php echo esc_attr( $value ); ?>"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
					<?php echo '' !== $data_attr_name ? esc_attr( $data_attr_name ) . '="' . esc_attr( $data_attr_value ) . '"' : ''; ?>
				/>
			<?php endif; ?>
			<span class="authica-ui-numberbox-stepper<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" aria-hidden="true">
				<?php if ( ! $disabled ) : ?>
					<span class="authica-ui-numberbox-step authica-ui-numberbox-step--up" tabindex="-1"></span>
					<span class="authica-ui-numberbox-step authica-ui-numberbox-step--down" tabindex="-1"></span>
				<?php else : ?>
					<span class="authica-ui-numberbox-step authica-ui-numberbox-step--up authica-is-disabled"></span>
					<span class="authica-ui-numberbox-step authica-ui-numberbox-step--down authica-is-disabled"></span>
				<?php endif; ?>
			</span>
		</span>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_render_slider' ) ) {
	/**
	 * Render the canonical shared UI slider markup.
	 *
	 * @param array<string, mixed> $args Slider config.
	 */
	function authica_ui_render_slider( array $args ): void {
		$token_class           = isset( $args['token_class'] ) ? (string) $args['token_class'] : 'authica-ui-slider-30';
		$disabled              = ! empty( $args['disabled'] );
		$label                 = isset( $args['label'] ) ? (string) $args['label'] : __( 'Opacity', 'authica' );
		$value                 = isset( $args['value'] ) ? (float) $args['value'] : 72;
		$min                   = isset( $args['min'] ) ? (float) $args['min'] : 0;
		$max                   = isset( $args['max'] ) ? (float) $args['max'] : 100;
		$step                  = isset( $args['step'] ) ? (float) $args['step'] : 1;
		$name                  = isset( $args['name'] ) ? (string) $args['name'] : '';
		$input_id              = isset( $args['id'] ) && '' !== (string) $args['id'] ? sanitize_html_class( (string) $args['id'] ) : '';
		$value_suffix          = isset( $args['value_suffix'] ) ? (string) $args['value_suffix'] : '%';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();
		$range                 = max( $max - $min, 0.0001 );
		$progress              = min( 100, max( 0, ( ( $value - $min ) / $range ) * 100 ) );
		$progress_attr         = number_format( $progress, 2, '.', '' );
		$display_value         = (string) round( $value ) . $value_suffix;

		$wrapper_classes    = array_merge( array( 'authica-ui-slider-shell' ), $disabled ? array( 'authica-is-disabled' ) : array(), $extra_wrapper_classes );
		$wrapper_classes    = array_values( array_unique( array_filter( array_map( 'trim', $wrapper_classes ) ) ) );
		$wrapper_class_attr = implode( ' ', $wrapper_classes );
		$input_class        = authica_ui_token_class( $token_class, $disabled ? array( 'authica-is-disabled' ) : array() );
		$label_class_attr   = authica_ui_token_class( 'authica-ui-label', array( 'authica-ui-slider__label' ) );
		$value_class_attr   = authica_ui_token_class( 'authica-ui-body', array( 'authica-ui-slider__value' ) );
		$style_attr         = '--authica-ui-slider-progress:' . $progress_attr . '%;';
		?>
		<div class="<?php echo esc_attr( $wrapper_class_attr ); ?>" data-authica-ui-slider data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>" style="<?php echo esc_attr( $style_attr ); ?>">
			<div class="authica-ui-slider__top">
				<span class="<?php echo esc_attr( $label_class_attr ); ?>"><?php echo esc_html( $label ); ?></span>
				<span class="<?php echo esc_attr( $value_class_attr ); ?>" data-authica-ui-slider-value data-authica-ui-slider-suffix="<?php echo esc_attr( $value_suffix ); ?>"><?php echo esc_html( $display_value ); ?></span>
			</div>
			<div class="authica-ui-slider__control">
				<span class="authica-ui-slider__rail" aria-hidden="true">
					<span class="authica-ui-slider__fill"></span>
				</span>
				<input
					<?php echo '' !== $input_id ? 'id="' . esc_attr( $input_id ) . '"' : ''; ?>
					type="range"
					class="<?php echo esc_attr( $input_class ); ?>"
					name="<?php echo esc_attr( $name ); ?>"
					min="<?php echo esc_attr( (string) $min ); ?>"
					max="<?php echo esc_attr( (string) $max ); ?>"
					step="<?php echo esc_attr( (string) $step ); ?>"
					value="<?php echo esc_attr( (string) $value ); ?>"
					data-authica-ui-slider-input="1"
					data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
					aria-label="<?php echo esc_attr( $label ); ?>"
					<?php echo $disabled ? 'disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>
				/>
			</div>
		</div>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_render_callout' ) ) {
	/**
	 * Render the canonical shared UI callout markup.
	 *
	 * @param array<string, mixed> $args Callout config.
	 */
	function authica_ui_render_callout( array $args = array() ): void {
		$extra_classes = isset( $args['extra_classes'] ) && is_array( $args['extra_classes'] ) ? $args['extra_classes'] : array();
		$eyebrow       = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : __( 'PRO FEATURE PREVIEW', 'authica' );
		$lines         = isset( $args['lines'] ) && is_array( $args['lines'] ) ? array_values( array_filter( array_map( 'strval', $args['lines'] ) ) ) : array(
			__( 'These features are available in the Pro version only.', 'authica' ),
			__( 'The UI below is a preview and disabled in the Free version.', 'authica' ),
		);
		$show_icon     = ! isset( $args['show_icon'] ) || ! empty( $args['show_icon'] );
		$icon_class    = isset( $args['icon_class'] ) ? (string) $args['icon_class'] : 'dashicons-lock';

		if ( ! $show_icon ) {
			$extra_classes[] = 'authica-ui-callout--no-icon';
		}

		$classes = array_merge( array( 'authica-ui-callout', 'authica-ui-callout--promo' ), $extra_classes );
		$classes = array_values( array_unique( array_filter( array_map( 'trim', $classes ) ) ) );

		$eyebrow_class_attr = authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-callout__eyebrow' ) );
		$text_class_attr    = authica_ui_token_class( 'authica-ui-body', array( 'authica-ui-callout__text' ) );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-authica-ui-token="authica-ui-callout">
			<?php if ( $show_icon ) : ?>
				<div class="authica-ui-callout__icon" aria-hidden="true">
					<span class="dashicons <?php echo esc_attr( $icon_class ); ?>"></span>
				</div>
			<?php endif; ?>
			<div class="authica-ui-callout__content">
				<div class="<?php echo esc_attr( $eyebrow_class_attr ); ?>"><?php echo esc_html( $eyebrow ); ?></div>
				<p class="<?php echo esc_attr( $text_class_attr ); ?>">
					<?php foreach ( $lines as $line ) : ?>
						<span class="authica-ui-callout__line"><?php echo esc_html( $line ); ?></span>
					<?php endforeach; ?>
				</p>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_token_label' ) ) {
	function authica_ui_token_label( string $token ): string {
		if ( class_exists( 'Authica_UI_Dev_Library' ) ) {
			return Authica_UI_Dev_Library::get_label( $token );
		}

		return $token;
	}
}


if ( ! function_exists( 'authica_ui_get_trial_url' ) ) {
	function authica_ui_get_trial_url(): string {
		return add_query_arg(
			array(
				'page'          => 'authica-pricing',
				'billing_cycle' => 'annual',
				'trial'         => 'true',
				'checkout'      => 'true',
				'plan_id'       => '35082',
				'plan_name'     => 'single',
				'pricing_id'    => '45679',
				'currency'      => 'usd',
			),
			admin_url( 'admin.php' )
		);
	}
}
