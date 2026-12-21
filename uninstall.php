<?php
/**
 * 卸载清理。
 *
 * @package ForumKit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

// 删除插件创建的自定义数据表。
foreach ( array( 'forums', 'topics', 'posts', 'likes', 'follows', 'notifications' ) as $fk_table ) {
	$fk_full = $wpdb->prefix . 'fk_' . $fk_table;
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
	$wpdb->query( "DROP TABLE IF EXISTS {$fk_full}" );
}

// 删除选项。
delete_option( 'forumkit_settings' );
delete_option( 'forumkit_db_version' );
delete_option( 'forumkit_version' );

// 清理用户角色上的自定义权限。
foreach ( array( 'administrator', 'editor' ) as $fk_role_name ) {
	$fk_role = get_role( $fk_role_name );
	if ( $fk_role ) {
		$fk_role->remove_cap( 'fk_moderate' );
	}
}
