<?php
/**
 * 插件设置管理。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 读取/写入插件设置。
 */
class FK_Settings {

	const OPTION_KEY = 'forumkit_settings';

	/**
	 * 默认设置。
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'base_slug'          => 'forum',
			'title'              => '社区论坛',
			'description'        => '欢迎来到我们的社区论坛，与大家交流分享。',
			'topics_per_page'    => 20,
			'posts_per_page'     => 20,
			'require_login'      => 1,
			'allow_registration' => 1,
			'allow_html'         => 0,
			'max_length'         => 20000,
			'min_title_length'   => 4,
			'notify_email'       => 1,
			'show_recent'        => 1,
			'closed_text'        => '该版块已关闭，无法发表新主题。',
		);
	}

	/**
	 * 取全部设置。
	 *
	 * @return array
	 */
	public static function all() {
		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::defaults() );
	}

	/**
	 * 取单项设置。
	 *
	 * @param string $key     键名。
	 * @param mixed  $default 默认值。
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$all = self::all();
		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}
		return $default;
	}

	/**
	 * 保存设置。
	 *
	 * @param array $settings 新设置。
	 */
	public static function save( $settings ) {
		$clean = array();
		$all   = self::all();

		foreach ( $all as $key => $default ) {
			$clean[ $key ] = array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
		}

		$clean['base_slug']       = self::sanitize_slug( $clean['base_slug'] );
		$clean['title']           = sanitize_text_field( $clean['title'] );
		$clean['description']     = sanitize_textarea_field( $clean['description'] );
		$clean['topics_per_page'] = max( 5, min( 100, (int) $clean['topics_per_page'] ) );
		$clean['posts_per_page']  = max( 5, min( 200, (int) $clean['posts_per_page'] ) );
		$clean['min_title_length'] = max( 2, min( 50, (int) $clean['min_title_length'] ) );
		$clean['max_length']      = max( 500, min( 200000, (int) $clean['max_length'] ) );
		$clean['require_login']      = (int) $clean['require_login'];
		$clean['allow_registration'] = (int) $clean['allow_registration'];
		$clean['allow_html']         = (int) $clean['allow_html'];
		$clean['notify_email']       = (int) $clean['notify_email'];
		$clean['show_recent']        = (int) $clean['show_recent'];

		update_option( self::OPTION_KEY, $clean );
	}

	/**
	 * 规范化 slug。
	 *
	 * @param string $slug 原始 slug。
	 * @return string
	 */
	public static function sanitize_slug( $slug ) {
		$slug = sanitize_title( $slug );
		if ( '' === $slug ) {
			$slug = 'forum';
		}
		return $slug;
	}
}
