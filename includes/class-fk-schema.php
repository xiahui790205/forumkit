<?php
/**
 * 数据表结构与安装逻辑。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 数据库表管理。
 */
class FK_Schema {

	const DB_VERSION = '1.0.0';

	/**
	 * 表前缀（带站点前缀）。
	 *
	 * @param string $name 表基础名。
	 * @return string
	 */
	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'fk_' . $name;
	}

	/**
	 * 建表。
	 */
	public static function install() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();
		$forums  = self::table( 'forums' );
		$topics  = self::table( 'topics' );
		$posts   = self::table( 'posts' );
		$likes   = self::table( 'likes' );
		$follows = self::table( 'follows' );
		$notices = self::table( 'notifications' );

		$sql = array();

		$sql[] = "CREATE TABLE {$forums} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			parent_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(120) NOT NULL DEFAULT '',
			slug varchar(160) NOT NULL DEFAULT '',
			description text NULL,
			icon varchar(80) NOT NULL DEFAULT '',
			position int(11) NOT NULL DEFAULT 0,
			topic_count bigint(20) unsigned NOT NULL DEFAULT 0,
			post_count bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_id bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_title text NULL,
			last_post_user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_time datetime NULL DEFAULT NULL,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY slug (slug),
			KEY parent_id (parent_id),
			KEY position (position)
		) {$charset};";

		$sql[] = "CREATE TABLE {$topics} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			forum_id bigint(20) unsigned NOT NULL DEFAULT 0,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			title varchar(200) NOT NULL DEFAULT '',
			slug varchar(220) NOT NULL DEFAULT '',
			content longtext NULL,
			status varchar(20) NOT NULL DEFAULT 'publish',
			is_sticky tinyint(1) NOT NULL DEFAULT 0,
			is_closed tinyint(1) NOT NULL DEFAULT 0,
			view_count bigint(20) unsigned NOT NULL DEFAULT 0,
			reply_count bigint(20) unsigned NOT NULL DEFAULT 0,
			like_count bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_id bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			last_post_time datetime NULL DEFAULT NULL,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY forum_id (forum_id),
			KEY user_id (user_id),
			KEY status (status),
			KEY slug (slug),
			KEY last_post_time (last_post_time)
		) {$charset};";

		$sql[] = "CREATE TABLE {$posts} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			topic_id bigint(20) unsigned NOT NULL DEFAULT 0,
			forum_id bigint(20) unsigned NOT NULL DEFAULT 0,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			parent_id bigint(20) unsigned NOT NULL DEFAULT 0,
			content longtext NULL,
			status varchar(20) NOT NULL DEFAULT 'publish',
			like_count bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY topic_id (topic_id),
			KEY user_id (user_id),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset};";

		$sql[] = "CREATE TABLE {$likes} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			post_id bigint(20) unsigned NOT NULL DEFAULT 0,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			UNIQUE KEY post_user (post_id, user_id),
			KEY user_id (user_id)
		) {$charset};";

		$sql[] = "CREATE TABLE {$follows} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			topic_id bigint(20) unsigned NOT NULL DEFAULT 0,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			UNIQUE KEY topic_user (topic_id, user_id),
			KEY user_id (user_id)
		) {$charset};";

		$sql[] = "CREATE TABLE {$notices} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			actor_id bigint(20) unsigned NOT NULL DEFAULT 0,
			type varchar(40) NOT NULL DEFAULT '',
			topic_id bigint(20) unsigned NOT NULL DEFAULT 0,
			post_id bigint(20) unsigned NOT NULL DEFAULT 0,
			content text NULL,
			is_read tinyint(1) NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY is_read (is_read)
		) {$charset};";

		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}

		update_option( 'forumkit_db_version', self::DB_VERSION );
	}

	/**
	 * 需要时执行升级。
	 */
	public static function maybe_upgrade() {
		$installed = get_option( 'forumkit_db_version' );
		if ( $installed !== self::DB_VERSION ) {
			self::install();
		}
	}

	/**
	 * 写入默认版块与示例内容（仅首次）。
	 */
	public static function seed() {
		global $wpdb;

		$forums = self::table( 'forums' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$forums}" );

		if ( $count > 0 ) {
			return;
		}

		$boards = array(
			array(
				'name'        => '综合讨论',
				'slug'        => 'general',
				'description' => '日常闲聊、分享心得、结交朋友的地方。',
				'icon'        => '💬',
				'position'    => 1,
			),
			array(
				'name'        => '技术与开发',
				'slug'        => 'tech',
				'description' => '编程、工具、运维与经验交流。',
				'icon'        => '💻',
				'position'    => 2,
			),
			array(
				'name'        => '求助问答',
				'slug'        => 'help',
				'description' => '遇到问题？在这里提问，大家一起想办法。',
				'icon'        => '❓',
				'position'    => 3,
			),
			array(
				'name'        => '资源分享',
				'slug'        => 'share',
				'description' => '优质教程、工具与素材分享。',
				'icon'        => '📦',
				'position'    => 4,
			),
		);

		foreach ( $boards as $board ) {
			FK_Forum::insert(
				array(
					'name'        => $board['name'],
					'slug'        => $board['slug'],
					'description' => $board['description'],
					'icon'        => $board['icon'],
					'position'    => $board['position'],
				)
			);
		}

		$board_id = (int) $wpdb->get_var( "SELECT id FROM {$forums} ORDER BY position ASC LIMIT 1" );

		if ( $board_id ) {
			FK_Topic::insert(
				array(
					'forum_id' => $board_id,
					'user_id'  => 0,
					'title'    => '欢迎来到社区论坛！',
					'content'  => "大家好！欢迎来到我们的论坛。\n\n在这里你可以：\n\n- 发起话题，讨论任何你感兴趣的问题\n- 回复他人的帖子，交换想法\n- 关注喜欢的主题，有新回复时收到通知\n\n祝你玩得愉快！",
				)
			);
		}
	}
}
