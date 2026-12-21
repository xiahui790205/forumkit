<?php
/**
 * 版块（Forum / Board）数据操作。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 版块管理。
 */
class FK_Forum {

	/**
	 * 获取所有版块（按位置排序）。
	 *
	 * @param array $args 查询参数。
	 * @return array
	 */
	public static function all( $args = array() ) {
		global $wpdb;
		$table = FK_Schema::table( 'forums' );

		$defaults = array(
			'orderby' => 'position',
			'order'   => 'ASC',
			'limit'   => 0,
			'offset'  => 0,
		);
		$args = wp_parse_args( $args, $defaults );

		$orderby = in_array( $args['orderby'], array( 'position', 'name', 'topic_count', 'last_post_time' ), true )
			? $args['orderby']
			: 'position';
		$order = ( 'DESC' === strtoupper( $args['order'] ) ) ? 'DESC' : 'ASC';

		$sql = "SELECT * FROM {$table} ORDER BY {$orderby} {$order}, id ASC";

		if ( $args['limit'] > 0 ) {
			$sql .= ' LIMIT ' . (int) $args['offset'] . ',' . (int) $args['limit'];
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $wpdb->get_results( $sql );
	}

	/**
	 * 按 ID 获取版块。
	 *
	 * @param int $id 版块 ID。
	 * @return object|null
	 */
	public static function get( $id ) {
		global $wpdb;
		$table = FK_Schema::table( 'forums' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) );
	}

	/**
	 * 按 slug 获取版块。
	 *
	 * @param string $slug slug。
	 * @return object|null
	 */
	public static function get_by_slug( $slug ) {
		global $wpdb;
		$table = FK_Schema::table( 'forums' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE slug = %s", $slug ) );
	}

	/**
	 * 新增版块。
	 *
	 * @param array $data 版块数据。
	 * @return int|false 新版块 ID。
	 */
	public static function insert( $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'forums' );

		$defaults = array(
			'parent_id'   => 0,
			'name'        => '',
			'slug'        => '',
			'description' => '',
			'icon'        => '',
			'position'    => 0,
		);
		$data = wp_parse_args( $data, $defaults );

		$data['name']        = sanitize_text_field( $data['name'] );
		$data['description'] = sanitize_textarea_field( $data['description'] );
		$data['icon']        = sanitize_text_field( $data['icon'] );
		$data['slug']        = FK_Topic::unique_slug( $data['slug'], $data['name'], $table );
		$data['created_at'] = current_time( 'mysql' );

		$ok = $wpdb->insert(
			$table,
			array(
				'parent_id'   => (int) $data['parent_id'],
				'name'        => $data['name'],
				'slug'        => $data['slug'],
				'description' => $data['description'],
				'icon'        => $data['icon'],
				'position'    => (int) $data['position'],
				'created_at'  => $data['created_at'],
			),
			array( '%d', '%s', '%s', '%s', '%s', '%d', '%s' )
		);

		return $ok ? (int) $wpdb->insert_id : false;
	}

	/**
	 * 更新版块。
	 *
	 * @param int   $id   版块 ID。
	 * @param array $data 要更新的字段。
	 * @return bool
	 */
	public static function update( $id, $data ) {
		global $wpdb;
		$table = FK_Schema::table( 'forums' );

		$fields = array();

		if ( isset( $data['name'] ) ) {
			$fields['name'] = sanitize_text_field( $data['name'] );
		}
		if ( isset( $data['description'] ) ) {
			$fields['description'] = sanitize_textarea_field( $data['description'] );
		}
		if ( isset( $data['icon'] ) ) {
			$fields['icon'] = sanitize_text_field( $data['icon'] );
		}
		if ( isset( $data['slug'] ) ) {
			$fields['slug'] = FK_Topic::unique_slug( $data['slug'], $data['name'] ?? '', $table, $id );
		}
		if ( isset( $data['parent_id'] ) ) {
			$fields['parent_id'] = (int) $data['parent_id'];
		}
		if ( isset( $data['position'] ) ) {
			$fields['position'] = (int) $data['position'];
		}

		if ( empty( $fields ) ) {
			return false;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->update( $table, $fields, array( 'id' => (int) $id ) );
	}

	/**
	 * 删除版块及其所有主题。
	 *
	 * @param int $id 版块 ID。
	 * @return bool
	 */
	public static function delete( $id ) {
		global $wpdb;
		$id = (int) $id;

		$topic_ids = FK_Topic::get_ids_by_forum( $id );
		foreach ( $topic_ids as $topic_id ) {
			FK_Topic::delete( $topic_id );
		}

		$table = FK_Schema::table( 'forums' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->delete( $table, array( 'id' => $id ) );
	}

	/**
	 * 重新统计版块的主题数 / 帖子数 / 最后回复信息。
	 *
	 * @param int $forum_id 版块 ID。
	 */
	public static function refresh_counters( $forum_id ) {
		global $wpdb;

		$forum_id = (int) $forum_id;
		$topics   = FK_Schema::table( 'topics' );
		$posts    = FK_Schema::table( 'posts' );
		$forums   = FK_Schema::table( 'forums' );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$topic_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$topics} WHERE forum_id = %d AND status = 'publish'", $forum_id ) );

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$post_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$posts} WHERE forum_id = %d AND status = 'publish'", $forum_id ) );

		$last = $wpdb->get_row(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT id, title, user_id, last_post_time FROM {$topics} WHERE forum_id = %d AND status = 'publish' ORDER BY last_post_time DESC LIMIT 1",
				$forum_id
			)
		);

		$data = array(
			'topic_count' => $topic_count,
			'post_count'  => $post_count,
		);

		if ( $last ) {
			$data['last_post_id']      = (int) $last->id;
			$data['last_post_title']   = $last->title;
			$data['last_post_user_id'] = (int) $last->user_id;
			$data['last_post_time']    = $last->last_post_time;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $forums, $data, array( 'id' => $forum_id ) );
	}

	/**
	 * 取得版块下所有主题 ID。
	 *
	 * @param int $forum_id 版块 ID。
	 * @return array
	 */
	public static function get_topic_ids( $forum_id ) {
		global $wpdb;
		$table = FK_Schema::table( 'topics' );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_col( $wpdb->prepare( "SELECT id FROM {$table} WHERE forum_id = %d", (int) $forum_id ) );
	}
}
