<?php
/**
 * 内容格式化与渲染工具。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 内容处理。
 */
class FK_Format {

	/**
	 * 保存前清洗内容。
	 *
	 * @param string $content 原始内容。
	 * @return string
	 */
	public static function prepare_content( $content ) {
		$content = (string) $content;
		$content = str_replace( array( "\r\n", "\r" ), "\n", $content );
		$content = wp_strip_all_tags( $content, false );
		$content = trim( $content );

		$max = (int) FK_Settings::get( 'max_length', 20000 );
		if ( mb_strlen( $content ) > $max ) {
			$content = mb_substr( $content, 0, $max );
		}

		return $content;
	}

	/**
	 * 输出内容（带安全过滤）。
	 *
	 * @param string $content 内容。
	 * @return string
	 */
	public static function render( $content ) {
		$content = (string) $content;

		if ( FK_Settings::get( 'allow_html' ) ) {
			// 允许 HTML 时仍用 Markdown 解析器处理，但保留用户 HTML 的白名单过滤。
			$html = wp_kses_post( $content );
			$html = wpautop( $html );
		} else {
			$html = FK_Markdown::render( $content );
		}

		$html = make_clickable( $html );

		// @提及
		$html = preg_replace_callback(
			'/(^|\s|>|\(|")@([\p{L}\p{N}_\-\.]{2,30})/u',
			static function ( $m ) {
				$user = get_user_by( 'login', $m[2] );
				if ( ! $user ) {
					return $m[0];
				}
				return $m[1] . '<a href="' . esc_url( FK_Route::user_url( $user->ID ) ) . '" class="fk-mention">@' . esc_html( $user->display_name ) . '</a>';
			},
			$html
		);

		return $html;
	}

	/**
	 * 生成内容摘要。
	 *
	 * @param string $content 内容。
	 * @param int    $length 长度。
	 * @return string
	 */
	public static function excerpt( $content, $length = 120 ) {
		$content = wp_strip_all_tags( (string) $content, true );
		$content = trim( preg_replace( '/\s+/u', ' ', $content ) );

		if ( mb_strlen( $content ) <= $length ) {
			return $content;
		}

		return mb_substr( $content, 0, $length ) . '…';
	}

	/**
	 * 相对时间描述。
	 *
	 * @param string $time MySQL 时间。
	 * @return string
	 */
	public static function time_ago( $time ) {
		if ( ! $time || '0000-00-00 00:00:00' === $time ) {
			return '';
		}

		$timestamp = strtotime( $time );
		if ( ! $timestamp ) {
			return '';
		}

		$diff = (int) current_time( 'timestamp' ) - $timestamp;

		if ( $diff < 60 ) {
			return __( '刚刚', 'forumkit' );
		}
		if ( $diff < 3600 ) {
			/* translators: %d: 分钟数 */
			return sprintf( __( '%d 分钟前', 'forumkit' ), (int) floor( $diff / 60 ) );
		}
		if ( $diff < 86400 ) {
			/* translators: %d: 小时数 */
			return sprintf( __( '%d 小时前', 'forumkit' ), (int) floor( $diff / 3600 ) );
		}
		if ( $diff < 604800 ) {
			/* translators: %d: 天数 */
			return sprintf( __( '%d 天前', 'forumkit' ), (int) floor( $diff / 86400 ) );
		}

		return mysql2date( 'Y-m-d', $time );
	}

	/**
	 * 数字千分位。
	 *
	 * @param int $number 数字。
	 * @return string
	 */
	public static function number( $number ) {
		return number_format_i18n( (int) $number );
	}

	/**
	 * 生成时间戳对应的 `<time>` 元素。
	 *
	 * @param string $time  时间。
	 * @param string $class CSS 类。
	 * @return string
	 */
	public static function time_tag( $time, $class = '' ) {
		if ( ! $time ) {
			return '';
		}
		$timestamp = strtotime( $time );
		return '<time class="' . esc_attr( $class ) . '" datetime="' . esc_attr( gmdate( 'c', $timestamp ) ) . '">' . esc_html( self::time_ago( $time ) ) . '</time>';
	}
}
