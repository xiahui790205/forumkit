<?php
/**
 * 帖子（Post / Reply）数据操作。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 帖子管理。
 */
class FK_Post {

	/**
	 * 查询帖子。
	 *
	 * @param array $args 查询参数。
	 * @return array
	 */
	public static function query( $args = array() ) {
		global $wpdb;

		$defaults = array(
			'topic_id'     => 0,
			'forum_id'     => 0,
			'user_id'      => 0,
			'status'       => 'publish',
			'orderby'      => 'created_at',
			'order'        => 'ASC',
			'paged'        => 1,
			'per_page'     => 20,
			'exclude_first'=> 0,
		);
		$args = wp_parse_args( $args, $defaults );

		$table = FK_Schema::table( 'posts' );
		$where = array();

		if ( $args['topic_id'] ) {
			$where[] = $wpdb->prepare( 'topic_id = %d', (int) $args['topic_id'] );
			if ( $args['exclude_first'] ) {
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$where[] = $wpdb->prepare( 'id != ( SELECT MIN(id) FROM ' . $table . ' WHERE topic_id = %d )', (int) $args['topic_id'] );
			}
		}
		if ( $args['forum_id'] ) {
			$where[] = $wpdb->prepare( 'forum_id = %d', (int) $args['forum_id'] );
		}
		if ( $args['user_id'] ) {
			$where[] = $wpdb->prepare( 'user_id = %d', (int) $args['user_id'] );
		}
		if ( $args['status'] ) {
			$where[] = $wpdb->prepare( 'status = %s', $args['status'] );
		}

		$where_sql = $where ? ' WHERE ' . implode( ' AND ', $where ) : '';

		$orderby = in_array( $args['orderby'], array( 'created_at', 'like_count' ), true ) ? $args['orderby'] : 'created_at';
		$order   = ( 'DESC' === strtoupper( $args['order'] ) ) ? 'DESC' : 'ASC';

		$per_page = max( 1, (int) $args['per_page'] );
		$offset   = ( max( 1, (int) $args['paged'] ) - 1 ) * $per_page;

		$sql = "SELECT * FROM {$table}{$where_sql} ORDER BY {$orderby} {$order} LIMIT {$per_page} OFFSET {$offset}";

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_results( $sql );
	}

	/**
	 * 统计帖子数量。
	 *
	 * @param array $args 查询参数。
	 * @return int
	 */
	public static function count( $args = array() ) {
		global $wpdb;

		$defaults = array(
			'topic_id'     => 0,
			'forum_id'     => 0,
			'user_id'      => 0,
			'status'       => 'publish',
			'exclude_first'=> 0,
		);
		$args = wp_parse_args( $args, $defaults );

		$table = FK_Schema::table( 'posts' );
		$where = array();

		if ( $args['topic_id'] ) {
			$where[] = $wpdb->prepare( 'topic_id = %d', (int) $args['topic_id'] );
			if ( $args['exclude_first'] ) {
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$where[] = $wpdb->prepare( 'id != ( SELECT MIN(id) FROM ' . $table . ' WHERE topic_id = %d )', (int) $args['topic_id'] );
			}
		}
		if ( $args['forum_id'] ) {
			$where[] = $wpdb->prepare( 'forum_id = %d', (int) $args['forum_id'] );
		}
		if ( $args['user_id'] ) {
			$where[] = $wpdb->prepare( 'user_id = %d', (int) $args['user_id'] );
		}
		if ( $args['status'] ) {
			$where[] = $wpdb->prepare( 'status = %s', $args['status'] );
		}

		$where_sql = $where ? ' WHERE ' . implode( ' AND ', $where ) : '';

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}{$where_sql}" );
	}

	/**
	 * 按 ID 获取帖子。
	 *
	 * @param int $id 帖子 ID。
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$table = FK_Schema::table( 'posts' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ) );
	}

	/**
	 * 新增帖子（回复）。
	 *
	 * @param array $data 帖子数据。
	 * @return int|false
	 */
	public static function insert( $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'posts' );

		$defaults = array(
			'topic_id' => 0,
			'forum_id' => 0,
			'user_id'  => get_current_user_id(),
			'parent_id'=> 0,
			'content'  => '',
			'status'   => 'publish',
		);
		$data = wp_parse_args( $data, $defaults );

		$data['content'] = FK_Format::prepare_content( $data['content'] );
		$now             = current_time( 'mysql' );

		$ok = $wpdb->insert(
			$table,
			array(
				'topic_id'  => (int) $data['topic_id'],
				'forum_id'  => (int) $data['forum_id'],
				'user_id'   => (int) $data['user_id'],
				'parent_id' => (int) $data['parent_id'],
				'content'   => $data['content'],
				'status'    => $data['status'],
				'created_at'=> $now,
				'updated_at'=> $now,
			),
			array( '%d', '%d', '%d', '%d', '%s', '%s', '%s', '%s' )
		);

		if ( ! $ok ) {
			return false;
		}

		$post_id = (int) $wpdb->insert_id;

		self::sync_topic_counters( (int) $data['topic_id'] );

		return $post_id;
	}

	/**
	 * 更新帖子。
	 *
	 * @param int   $id   帖子 ID。
	 * @param array $data 字段。
	 * @return bool
	 */
	public static function update( $id, $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'posts' );

		$fields = array( 'updated_at' => current_time( 'mysql' ) );

		if ( isset( $data['content'] ) ) {
			$fields['content'] = FK_Format::prepare_content( $data['content'] );
		}
		if ( isset( $data['status'] ) ) {
			$fields['status'] = $data['status'];
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$ok = (bool) $wpdb->update( $table, $fields, array( 'id' => (int) $id ) );

		if ( $ok && isset( $data['status'] ) ) {
			$post = self::get( $id );
			if ( $post ) {
				self::sync_topic_counters( (int) $post->topic_id );
			}
		}

		return $ok;
	}

	/**
	 * 删除帖子。
	 *
	 * @param int $id 帖子 ID。
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		$id = (int) $id;

		$post = self::get( $id );
		if ( ! $post ) {
			return false;
		}

		$table = FK_Schema::table( 'posts' );
		$likes = FK_Schema::table( 'likes' );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( $likes, array( 'post_id' => $id ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( $table, array( 'id' => $id ) );

		self::sync_topic_counters( (int) $post->topic_id );

		return true;
	}

	/**
	 * 同步主题的回复数与最后回复信息。
	 *
	 * 主题的首帖也存放在 posts 表中，因此 reply_count 需要减去首帖。
	 *
	 * @param int $topic_id 主题 ID。
	 */
	public static function sync_topic_counters( $topic_id ) {
		global $wpdb;

		$topic_id = (int) $topic_id;
		$topics   = FK_Schema::table( 'topics' );
		$posts    = FK_Schema::table( 'posts' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$posts} WHERE topic_id = %d AND status = 'publish'", $topic_id ) );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$first_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT MIN(id) FROM {$posts} WHERE topic_id = %d", $topic_id ) );

		$reply_count = max( 0, $count - ( $first_id ? 1 : 0 ) );

		$last = $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT id, user_id, created_at FROM {$posts} WHERE topic_id = %d AND status = 'publish' ORDER BY created_at DESC, id DESC LIMIT 1",
				$topic_id
			)
		);

		$data = array( 'reply_count' => $reply_count );

		if ( $last ) {
			$data['last_post_id']      = (int) $last->id;
			$data['last_post_user_id'] = (int) $last->user_id;
			$data['last_post_time']    = $last->created_at;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $topics, $data, array( 'id' => $topic_id ) );

		$topic = FK_Topic::get( $topic_id );
		if ( $topic ) {
			FK_Forum::refresh_counters( (int) $topic->forum_id );
		}
	}

	/**
	 * 获取主题首帖 ID。
	 *
	 * @param int $topic_id 主题 ID。
	 * @return int
	 */
	public static function first_post_id( $topic_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'posts' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT MIN(id) FROM {$table} WHERE topic_id = %d", (int) $topic_id ) );
	}

	/**
	 * 切换点赞状态。
	 *
	 * @param int $post_id 帖子 ID。
	 * @param int $user_id 用户 ID。
	 * @return array 包含 liked 与 count。
	 */
	public static function toggle_like( $post_id, $user_id ) {
		global $wpdb;

		$likes = FK_Schema::table( 'likes' );
		$posts = FK_Schema::table( 'posts' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$likes} WHERE post_id = %d AND user_id = %d", (int) $post_id, (int) $user_id ) );

		if ( $existing ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->delete( $likes, array( 'post_id' => (int) $post_id, 'user_id' => (int) $user_id ) );
			$liked = false;
		} else {
			$wpdb->insert(
				$likes,
				array(
					'post_id'    => (int) $post_id,
					'user_id'    => (int) $user_id,
					'created_at' => current_time( 'mysql' ),
				),
				array( '%d', '%d', '%s' )
			);
			$liked = true;
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$likes} WHERE post_id = %d", (int) $post_id ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "UPDATE {$posts} SET like_count = %d WHERE id = %d", $count, (int) $post_id ) );

		return array(
			'liked' => $liked,
			'count' => $count,
		);
	}

	/**
	 * 用户是否已点赞某帖子。
	 *
	 * @param int $post_id 帖子 ID。
	 * @param int $user_id 用户 ID。
	 * @return bool
	 */
	public static function has_liked( $post_id, $user_id ) {
		global $wpdb;
		if ( ! $user_id ) {
			return false;
		}
		$likes = FK_Schema::table( 'likes' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$likes} WHERE post_id = %d AND user_id = %d", (int) $post_id, (int) $user_id ) );
	}

	/**
	 * 搜索帖子。
	 *
	 * @param string $keyword 关键词。
	 * @param int    $limit   数量。
	 * @return array
	 */
	public static function search( $keyword, $limit = 20 ) {
		global $wpdb;
		$table = FK_Schema::table( 'posts' );
		$like  = '%' . $wpdb->esc_like( $keyword ) . '%';

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT * FROM {$table} WHERE status = 'publish' AND content LIKE %s ORDER BY created_at DESC LIMIT %d",
				$like,
				(int) $limit
			)
		);
	}
}
