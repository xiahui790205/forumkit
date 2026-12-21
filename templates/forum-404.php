<?php
/**
 * 404 页面。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-404">
	<div class="fk-empty">
		<h1><?php esc_html_e( '404', 'forumkit' ); ?></h1>
		<p><?php esc_html_e( '找不到你要看的内容，可能已被删除或移动。', 'forumkit' ); ?></p>
		<a class="fk-btn fk-btn-primary" href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>"><?php esc_html_e( '返回论坛首页', 'forumkit' ); ?></a>
	</div>
</div>
