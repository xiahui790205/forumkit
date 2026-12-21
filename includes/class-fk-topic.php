<?php
/**
 * 主题（Topic）数据操作。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 主题管理。
 */
class FK_Topic {

	/**
	 * 查询主题列表。
	 *
	 * @param array $args 查询参数。
	 * @return array
	 */
	public static function query( $args = array() ) {
		global $wpdb;

		$defaults = array(
			'forum_id' => 0,
			'user_id'  => 0,
			'status'   => 'publish',
			'search'   => '',
			'orderby'  => 'last_post_time',
			'order'    => 'DESC',
			'paged'    => 1,
			'per_page' => 20,
		);
		$args = wp_parse_args( $args, $defaults );

		$table = FK_Schema::table( 'topics' );
		$where = array();

		if ( $args['forum_id'] ) {
			$where[] = $wpdb->prepare( 'forum_id = %d', (int) $args['forum_id'] );
		}
		if ( $args['user_id'] ) {
			$where[] = $wpdb->prepare( 'user_id = %d', (int) $args['user_id'] );
		}
		if ( $args['status'] ) {
			$where[] = $wpdb->prepare( 'status = %s', $args['status'] );
		}
		if ( '' !== $args['search'] ) {
			$like    = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where[] = $wpdb->prepare( '(title LIKE %s OR content LIKE %s)', $like, $like );
		}

		$where_sql = $where ? ' WHERE ' . implode( ' AND ', $where ) : '';

		$orderby = in_array( $args['orderby'], array( 'last_post_time', 'created_at', 'reply_count', 'view_count', 'title' ), true )
			? $args['orderby']
			: 'last_post_time';
		$order = ( 'ASC' === strtoupper( $args['order'] ) ) ? 'ASC' : 'DESC';

		$per_page = max( 1, (int) $args['per_page'] );
		$offset   = ( max( 1, (int) $args['paged'] ) - 1 ) * $per_page;

		// 置顶主题永远排在最前。
		$sql = "SELECT * FROM {$table}{$where_sql} ORDER BY is_sticky DESC, {$orderby} {$order} LIMIT {$per_page} OFFSET {$offset}";

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_results( $sql );
	}

	/**
	 * 统计符合条件的主题总数。
	 *
	 * @param array $args 查询参数。
	 * @return int
	 */
	public static function count( $args = array() ) {
		global $wpdb;

		$defaults = array(
			'forum_id' => 0,
			'user_id'  => 0,
			'status'   => 'publish',
			'search'   => '',
		);
		$args = wp_parse_args( $args, $defaults );

		$table = FK_Schema::table( 'topics' );
		$where = array();

		if ( $args['forum_id'] ) {
			$where[] = $wpdb->prepare( 'forum_id = %d', (int) $args['forum_id'] );
		}
		if ( $args['user_id'] ) {
			$where[] = $wpdb->prepare( 'user_id = %d', (int) $args['user_id'] );
		}
		if ( $args['status'] ) {
			$where[] = $wpdb->prepare( 'status = %s', $args['status'] );
		}
		if ( '' !== $args['search'] ) {
			$like    = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where[] = $wpdb->prepare( '(title LIKE %s OR content LIKE %s)', $like, $like );
		}

		$where_sql = $where ? ' WHERE ' . implode( ' AND ', $where ) : '';

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}{$where_sql}" );
	}

	/**
	 * 按 ID 获取主题。
	 *
	 * @param int $id 主题 ID。
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ) );
	}

	/**
	 * 按 slug 获取主题。
	 *
	 * @param string $slug slug。
	 * @return object|null
	 */
	public static function get_by_slug( $slug ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE slug = %s", $slug ) );
	}

	/**
	 * 新建主题。
	 *
	 * @param array $data 主题数据。
	 * @return int|false
	 */
	public static function insert( $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );

		$defaults = array(
			'forum_id' => 0,
			'user_id'  => get_current_user_id(),
			'title'    => '',
			'content'  => '',
			'status'   => 'publish',
		);
		$data = wp_parse_args( $data, $defaults );

		$data['title']   = sanitize_text_field( $data['title'] );
		$data['content'] = FK_Format::prepare_content( $data['content'] );
		$data['slug']    = self::unique_slug( '', $data['title'], $table );

		$now = current_time( 'mysql' );

		$row = array(
			'forum_id'         => (int) $data['forum_id'],
			'user_id'          => (int) $data['user_id'],
			'title'            => $data['title'],
			'slug'             => $data['slug'],
			'content'          => $data['content'],
			'status'           => $data['status'],
			'last_post_id'     => 0,
			'last_post_user_id'=> (int) $data['user_id'],
			'last_post_time'   => $now,
			'created_at'       => $now,
			'updated_at'       => $now,
		);

		$ok = $wpdb->insert(
			$table,
			$row,
			array( '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s' )
		);

		if ( ! $ok ) {
			return false;
		}

		$topic_id = (int) $wpdb->insert_id;

		// 首帖作为主题的正文，同时写入 posts 表以便统一计数与回复列表。
		FK_Post::insert(
			array(
				'topic_id' => $topic_id,
				'forum_id' => (int) $data['forum_id'],
				'user_id'  => (int) $data['user_id'],
				'content'  => $data['content'],
				'status'   => $data['status'],
			)
		);

		FK_Forum::refresh_counters( (int) $data['forum_id'] );

		return $topic_id;
	}

	/**
	 * 更新主题。
	 *
	 * @param int   $id   主题 ID。
	 * @param array $data 字段。
	 * @return bool
	 */
	public static function update( $id, $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );

		$fields = array( 'updated_at' => current_time( 'mysql' ) );

		if ( isset( $data['title'] ) ) {
			$fields['title'] = sanitize_text_field( $data['title'] );
		}
		if ( isset( $data['content'] ) ) {
			$fields['content'] = FK_Format::prepare_content( $data['content'] );
		}
		if ( isset( $data['status'] ) ) {
			$fields['status'] = $data['status'];
		}
		if ( isset( $data['is_sticky'] ) ) {
			$fields['is_sticky'] = (int) $data['is_sticky'] ? 1 : 0;
		}
		if ( isset( $data['is_closed'] ) ) {
			$fields['is_closed'] = (int) $data['is_closed'] ? 1 : 0;
		}
		if ( isset( $data['forum_id'] ) ) {
			$fields['forum_id'] = (int) $data['forum_id'];
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->update( $table, $fields, array( 'id' => (int) $id ) );
	}

	/**
	 * 删除主题及其所有回复。
	 *
	 * @param int $id 主题 ID。
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		$id = (int) $id;

		$topic = self::get( $id );
		if ( ! $topic ) {
			return false;
		}

		$posts   = FK_Schema::table( 'posts' );
		$likes   = FK_Schema::table( 'likes' );
		$follows = FK_Schema::table( 'follows' );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$posts} WHERE topic_id = %d", $id ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$likes} WHERE post_id IN (SELECT id FROM {$posts} WHERE topic_id = %d)", $id ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$follows} WHERE topic_id = %d", $id ) );

		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( $table, array( 'id' => $id ) );

		FK_Forum::refresh_counters( (int) $topic->forum_id );

		return true;
	}

	/**
	 * 递增浏览量。
	 *
	 * @param int $id 主题 ID。
	 */
	public static function increment_views( $id ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET view_count = view_count + 1 WHERE id = %d", (int) $id ) );
	}

	/**
	 * 取得某版块下所有主题 ID。
	 *
	 * @param int $forum_id 版块 ID。
	 * @return array
	 */
	public static function get_ids_by_forum( $forum_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_col( $wpdb->prepare( "SELECT id FROM {$table} WHERE forum_id = %d", (int) $forum_id ) );
	}

	/**
	 * 生成唯一 slug。
	 *
	 * WordPress 的 sanitize_title() 在非中文 locale 下会把中文转成百分号编码，
	 * 导致 URL 极难阅读。这里改为：若标题含中日韩字符，则保留其可读形式
	 * （浏览器会自动编码为 UTF-8 URL），否则使用常规 slug 规则。
	 *
	 * @param string $slug       期望的 slug。
	 * @param string $title      标题（当 slug 为空时使用）。
	 * @param string $table      表名。
	 * @param int    $exclude_id 排除的记录 ID。
	 * @return string
	 */
	public static function unique_slug( $slug, $title, $table, $exclude_id = 0 ) {
		global $wpdb;

		$source = '' !== trim( (string) $slug ) ? $slug : (string) $title;

		// 清理非法字符。
		$clean = preg_replace( '/[^\p{L}\p{N}\s\-_]/u', '', $source );
		$clean = preg_replace( '/[\s_]+/u', '-', trim( $clean ) );
		$clean = trim( $clean, '-' );
		$clean = mb_strtolower( $clean );

		// 含有中日韩字符时，WordPress 的 sanitize_title 会输出百分号编码，
		// 这里保留可读的 UTF-8 形式。
		if ( preg_match( '/[\x{4e00}-\x{9fff}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $clean ) ) {
			$slug = $clean;
		} else {
			$slug = sanitize_title( $clean );
		}

		if ( '' === $slug ) {
			$slug = 'topic-' . wp_rand( 1000, 9999 );
		}

		// 截断过长的 slug。
		if ( mb_strlen( $slug ) > 100 ) {
			$slug = mb_substr( $slug, 0, 100 );
			$slug = rtrim( $slug, '-' );
		}

		$base     = $slug;
		$counter  = 1;
		$max_loop = 200;

		while ( $counter <= $max_loop ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$exists = $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT id FROM {$table} WHERE slug = %s AND id != %d",
					$slug,
					(int) $exclude_id
				)
			);

			if ( ! $exists ) {
				break;
			}

			$counter++;
			$slug = $base . '-' . $counter;
		}

		return $slug;
	}
}
