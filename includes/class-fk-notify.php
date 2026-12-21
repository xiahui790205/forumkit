<?php
/**
 * 关注与通知。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 通知系统。
 */
class FK_Notify {

	/**
	 * 初始化。
	 */
	public static function init() {
		add_action( 'wp_ajax_fk_read_notifications', array( __CLASS__, 'ajax_read' ) );
		add_action( 'wp_ajax_nopriv_fk_read_notifications', array( __CLASS__, 'ajax_read' ) );
	}

	/**
	 * 切换关注状态。
	 *
	 * @param int $topic_id 主题 ID。
	 * @param int $user_id  用户 ID。
	 * @return array
	 */
	public static function toggle_follow( $topic_id, $user_id ) {
		global $wpdb;

		$follows = FK_Schema::table( 'follows' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$follows} WHERE topic_id = %d AND user_id = %d", (int) $topic_id, (int) $user_id ) );

		if ( $existing ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->delete( $follows, array( 'topic_id' => (int) $topic_id, 'user_id' => (int) $user_id ) );
			return array( 'following' => false );
		}

		$wpdb->insert(
			$follows,
			array(
				'topic_id'   => (int) $topic_id,
				'user_id'    => (int) $user_id,
				'created_at' => current_time( 'mysql' ),
			),
			array( '%d', '%d', '%s' )
		);

		return array( 'following' => true );
	}

	/**
	 * 是否已关注。
	 *
	 * @param int $topic_id 主题 ID。
	 * @param int $user_id  用户 ID。
	 * @return bool
	 */
	public static function is_following( $topic_id, $user_id ) {
		global $wpdb;

		if ( ! $user_id ) {
			return false;
		}

		$follows = FK_Schema::table( 'follows' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$follows} WHERE topic_id = %d AND user_id = %d", (int) $topic_id, (int) $user_id ) );
	}

	/**
	 * 新回复时通知主题作者与关注者。
	 *
	 * @param object $topic    主题。
	 * @param int    $post_id  回复 ID。
	 * @param int    $author_id 回复作者。
	 */
	public static function notify_reply( $topic, $post_id, $author_id ) {
		global $wpdb;

		$notices = FK_Schema::table( 'notifications' );
		$follows = FK_Schema::table( 'follows' );

		$recipients = array();

		if ( (int) $topic->user_id !== (int) $author_id ) {
			$recipients[] = (int) $topic->user_id;
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$follower_ids = $wpdb->get_col( $wpdb->prepare( "SELECT user_id FROM {$follows} WHERE topic_id = %d", (int) $topic->id ) );

		foreach ( (array) $follower_ids as $follower_id ) {
			if ( (int) $follower_id !== (int) $author_id && ! in_array( (int) $follower_id, $recipients, true ) ) {
				$recipients[] = (int) $follower_id;
			}
		}

		$content = sprintf(
			/* translators: 1: 回复者名字 2: 主题标题 */
			__( '%1$s 回复了主题「%2$s」', 'forumkit' ),
			FK_User::display_name( $author_id ),
			$topic->title
		);

		foreach ( $recipients as $recipient ) {
			$wpdb->insert(
				$notices,
				array(
					'user_id'   => $recipient,
					'actor_id'  => (int) $author_id,
					'type'      => 'reply',
					'topic_id'  => (int) $topic->id,
					'post_id'   => (int) $post_id,
					'content'   => $content,
					'is_read'   => 0,
					'created_at'=> current_time( 'mysql' ),
				),
				array( '%d', '%d', '%s', '%d', '%d', '%s', '%d', '%s' )
			);

			if ( FK_Settings::get( 'notify_email' ) ) {
				self::send_email( $recipient, $content, $topic, $post_id );
			}
		}
	}

	/**
	 * 发送邮件通知。
	 *
	 * @param int    $user_id 接收者。
	 * @param string $content  内容。
	 * @param object $topic   主题。
	 * @param int    $post_id 帖子 ID。
	 */
	private static function send_email( $user_id, $content, $topic, $post_id ) {
		$user = get_userdata( $user_id );
		if ( ! $user || ! is_email( $user->user_email ) ) {
			return;
		}

		$url = FK_Route::topic_url( $topic ) . '#post-' . $post_id;

		$message = sprintf(
			"%s\n\n%s\n\n%s: %s",
			__( '您有一个新的论坛回复：', 'forumkit' ),
			$content,
			__( '查看链接', 'forumkit' ),
			$url
		);

		wp_mail(
			$user->user_email,
			sprintf(
				/* translators: %s: 站点名 */
				__( '[%s] 论坛新回复通知', 'forumkit' ),
				get_bloginfo( 'name' )
			),
			$message
		);
	}

	/**
	 * 获取用户通知列表。
	 *
	 * @param int $user_id 用户 ID。
	 * @param int $limit   数量。
	 * @return array
	 */
	public static function get_notifications( $user_id, $limit = 20 ) {
		global $wpdb;
		$table = FK_Schema::table( 'notifications' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT * FROM {$table} WHERE user_id = %d ORDER BY created_at DESC LIMIT %d",
				(int) $user_id,
				(int) $limit
			)
		);
	}

	/**
	 * 未读通知数量。
	 *
	 * @param int $user_id 用户 ID。
	 * @return int
	 */
	public static function unread_count( $user_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'notifications' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE user_id = %d AND is_read = 0", (int) $user_id ) );
	}

	/**
	 * 标记全部已读。
	 *
	 * @param int $user_id 用户 ID。
	 */
	public static function mark_all_read( $user_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'notifications' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $table, array( 'is_read' => 1 ), array( 'user_id' => (int) $user_id ) );
	}

	/**
	 * AJAX：标记已读。
	 */
	public static function ajax_read() {
		check_ajax_referer( 'forumkit_ajax', 'nonce' );

		if ( ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( '请先登录。', 'forumkit' ) ) );
		}

		self::mark_all_read( get_current_user_id() );
		wp_send_json_success( array( 'message' => __( '已全部标记为已读。', 'forumkit' ) ) );
	}

	/**
	 * 获取用户关注的主题 ID 列表。
	 *
	 * @param int $user_id 用户 ID。
	 * @return array
	 */
	public static function get_followed_topic_ids( $user_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'follows' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_col( $wpdb->prepare( "SELECT topic_id FROM {$table} WHERE user_id = %d", (int) $user_id ) );
	}
}
