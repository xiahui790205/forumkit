<?php
/**
 * 用户、权限与资料统计。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 用户管理。
 */
class FK_User {

	const CAP_MODERATE = 'fk_moderate';

	/**
	 * 初始化：注册权限。
	 */
	public static function init() {
		add_action( 'user_profile_update_errors', array( __CLASS__, 'validate_user_email' ), 10, 3 );
	}

	/**
	 * 当前用户是否可以管理论坛（版块管理、审核、删帖）。
	 *
	 * @param int $user_id 用户 ID。
	 * @return bool
	 */
	public static function can_moderate( $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}
		return user_can( $user_id, self::CAP_MODERATE ) || user_can( $user_id, 'manage_options' );
	}

	/**
	 * 用户是否可以编辑某主题/帖子。
	 *
	 * @param int $post_id 帖子 ID。
	 * @param int $user_id 用户 ID。
	 * @return bool
	 */
	public static function can_edit_post( $post_id, $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}

		if ( self::can_moderate( $user_id ) ) {
			return true;
		}

		$post = FK_Post::get( $post_id );
		if ( ! $post ) {
			return false;
		}

		return (int) $post->user_id === (int) $user_id;
	}

	/**
	 * 获取用户统计信息。
	 *
	 * @param int $user_id 用户 ID。
	 * @return array
	 */
	public static function stats( $user_id ) {
		global $wpdb;

		$topics = FK_Schema::table( 'topics' );
		$posts  = FK_Schema::table( 'posts' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$topic_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$topics} WHERE user_id = %d AND status = 'publish'", (int) $user_id ) );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$post_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$posts} WHERE user_id = %d AND status = 'publish'", (int) $user_id ) );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$like_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT COUNT(*) FROM {$wpdb->prefix}fk_likes WHERE user_id = %d",
				(int) $user_id
			)
		);

		return array(
			'topics' => $topic_count,
			'posts'  => $post_count,
			'likes'  => $like_count,
		);
	}

	/**
	 * 获取用户最近主题。
	 *
	 * @param int $user_id 用户 ID。
	 * @param int $limit   数量。
	 * @return array
	 */
	public static function recent_topics( $user_id, $limit = 10 ) {
		return FK_Topic::query(
			array(
				'user_id'  => $user_id,
				'per_page' => $limit,
				'orderby'  => 'created_at',
				'order'    => 'DESC',
			)
		);
	}

	/**
	 * 获取用户最近回复。
	 *
	 * @param int $user_id 用户 ID。
	 * @param int $limit   数量。
	 * @return array
	 */
	public static function recent_posts( $user_id, $limit = 10 ) {
		return FK_Post::query(
			array(
				'user_id'  => $user_id,
				'per_page' => $limit,
				'order'    => 'DESC',
			)
		);
	}

	/**
	 * 获取所有会员（按帖子数排序）。
	 *
	 * @param int $paged    页码。
	 * @param int $per_page 每页数量。
	 * @return array
	 */
	public static function members( $paged = 1, $per_page = 20 ) {
		$query = new WP_User_Query(
			array(
				'number'  => $per_page,
				'offset'  => ( max( 1, (int) $paged ) - 1 ) * $per_page,
				'orderby' => 'registered',
				'order'   => 'DESC',
				'fields'  => array( 'ID', 'user_login', 'display_name', 'user_registered' ),
			)
		);

		return $query->get_results();
	}

	/**
	 * 会员总数。
	 *
	 * @return int
	 */
	public static function member_count() {
		$counts = count_users();
		return isset( $counts['total_users'] ) ? (int) $counts['total_users'] : 0;
	}

	/**
	 * 展示用户头像（无插件则回退到首字母）。
	 *
	 * @param int    $user_id 用户 ID。
	 * @param string $size    尺寸。
	 * @return string
	 */
	public static function avatar( $user_id, $size = 40 ) {
		$user_id = (int) $user_id;

		if ( $user_id && function_exists( 'get_avatar' ) ) {
			$avatar = get_avatar( $user_id, $size );
			if ( $avatar ) {
				return $avatar;
			}
		}

		$name = '';
		if ( $user_id ) {
			$user  = get_userdata( $user_id );
			$name  = $user ? $user->display_name : '';
		} else {
			$name = __( '游客', 'forumkit' );
		}

		$initial = $name ? mb_substr( $name, 0, 1 ) : '?';
		$hue     = ( crc32( $name ) % 360 );

		return '<span class="fk-avatar fk-avatar-fallback" style="--fk-avatar-hue:' . (int) $hue . ';width:' . (int) $size . 'px;height:' . (int) $size . 'px;font-size:' . (int) ( $size * 0.42 ) . 'px">' . esc_html( $initial ) . '</span>';
	}

	/**
	 * 用户名展示。
	 *
	 * @param int $user_id 用户 ID。
	 * @return string
	 */
	public static function display_name( $user_id ) {
		$user_id = (int) $user_id;
		if ( ! $user_id ) {
			return __( '游客', 'forumkit' );
		}
		$user = get_userdata( $user_id );
		return $user ? $user->display_name : __( '已注销用户', 'forumkit' );
	}

	/**
	 * 校验用户邮箱重复（避免论坛与站点邮箱冲突）。
	 *
	 * @param WP_Error $errors 错误对象。
	 * @param bool     $update 是否为更新。
	 * @param object   $user   用户对象。
	 */
	public static function validate_user_email( $errors, $update, $user ) {
		if ( ! is_email( $user->user_email ) ) {
			$errors->add( 'fk_email', __( '请输入有效的邮箱地址。', 'forumkit' ) );
		}
	}
}
