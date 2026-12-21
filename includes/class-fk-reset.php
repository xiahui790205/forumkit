<?php
/**
 * 论坛重置：将数据恢复到初始状态。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 重置管理。
 */
class FK_Reset {

	const CAP = 'manage_options';

	/**
	 * 初始化。
	 */
	public static function init() {
		add_action( 'admin_post_fk_reset', array( __CLASS__, 'handle_reset' ) );
	}

	/**
	 * 统计当前数据量，用于确认页面展示。
	 *
	 * @return array
	 */
	public static function stats() {
		global $wpdb;

		$tables = array(
			'boards'      => 'forums',
			'topics'      => 'topics',
			'posts'       => 'posts',
			'likes'       => 'likes',
			'follows'     => 'follows',
			'notifications'=> 'notifications',
		);

		$stats = array();
		foreach ( $tables as $key => $table ) {
			$full = FK_Schema::table( $table );
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$stats[ $key ] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$full}" );
		}

		return $stats;
	}

	/**
	 * 模式一：清空所有主题与回复，保留版块结构。
	 *
	 * @return bool
	 */
	public static function clear_content() {
		global $wpdb;

		$topics  = FK_Schema::table( 'topics' );
		$posts   = FK_Schema::table( 'posts' );
		$likes   = FK_Schema::table( 'likes' );
		$follows = FK_Schema::table( 'follows' );
		$notices = FK_Schema::table( 'notifications' );

		foreach ( array( $topics, $posts, $likes, $follows, $notices ) as $table ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
			$wpdb->query( "DELETE FROM {$table}" );
		}

		// 重置所有版块的统计信息。
		foreach ( FK_Forum::all() as $board ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->update(
				FK_Schema::table( 'forums' ),
				array(
					'topic_count'      => 0,
					'post_count'       => 0,
					'last_post_id'     => 0,
					'last_post_title'  => '',
					'last_post_user_id'=> 0,
					'last_post_time'   => null,
				),
				array( 'id' => (int) $board->id )
			);
		}

		return true;
	}

	/**
	 * 模式二：完全重置 —— 删除全部数据并重建初始状态。
	 *
	 * 包括：清空所有表、恢复默认版块、写入欢迎主题、
	 *       设置项恢复默认值、刷新伪静态规则。
	 *
	 * @return bool
	 */
	public static function reset_all() {
		global $wpdb;

		// 清空所有论坛数据（含版块）。
		$tables = array( 'forums', 'topics', 'posts', 'likes', 'follows', 'notifications' );
		foreach ( $tables as $table ) {
			$full = FK_Schema::table( $table );
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
			$wpdb->query( "DELETE FROM {$full}" );
		}

		// 重建默认版块与欢迎主题。
		FK_Schema::seed();

		// 设置项恢复默认值。
		FK_Settings::save( FK_Settings::defaults() );

		// 刷新伪静态规则（URL 前缀可能已改回默认值）。
		FK_Route::flush();

		return true;
	}

	/**
	 * 处理重置请求。
	 */
	public static function handle_reset() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( '权限不足，无法执行此操作。', 'forumkit' ), 403 );
		}

		check_admin_referer( 'forumkit_reset', 'fk_reset_nonce' );

		$type = isset( $_POST['reset_type'] ) ? sanitize_key( wp_unslash( $_POST['reset_type'] ) ) : '';
		$done = isset( $_POST['fk_reset_done'] ) && '1' === (string) $_POST['fk_reset_done'];

		// 未勾选确认框时跳回并提示。
		if ( ! $done ) {
			wp_safe_redirect( admin_url( 'admin.php?page=forumkit-reset&fk_error=confirm' ) );
			exit;
		}

		switch ( $type ) {
			case 'content':
				self::clear_content();
				$message = 'content';
				break;

			case 'full':
				self::reset_all();
				$message = 'full';
				break;

			default:
				wp_safe_redirect( admin_url( 'admin.php?page=forumkit-reset&fk_error=type' ) );
				exit;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=forumkit-reset&fk_reset_done=' . $message ) );
		exit;
	}
}
