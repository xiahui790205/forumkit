<?php
/**
 * 后台：论坛设置。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( '论坛设置', 'forumkit' ); ?></h1>

	<?php if ( $saved ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '设置已保存。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="fk_admin_settings" />
		<input type="hidden" name="fk_admin_action" value="settings" />
		<input type="hidden" name="fk_admin_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_admin' ) ); ?>" />

		<table class="form-table" role="presentation">
			<tr>
				<th><label for="fk-title"><?php esc_html_e( '论坛名称', 'forumkit' ); ?></label></th>
				<td>
					<input type="text" id="fk-title" name="title" class="regular-text" value="<?php echo esc_attr( $settings['title'] ); ?>" />
					<p class="description"><?php esc_html_e( '显示在论坛页面顶部。', 'forumkit' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><label for="fk-desc"><?php esc_html_e( '论坛简介', 'forumkit' ); ?></label></th>
				<td><textarea id="fk-desc" name="description" rows="2" class="large-text"><?php echo esc_textarea( $settings['description'] ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="fk-slug"><?php esc_html_e( 'URL 前缀', 'forumkit' ); ?></label></th>
				<td>
					<input type="text" id="fk-slug" name="base_slug" class="regular-text" value="<?php echo esc_attr( $settings['base_slug'] ); ?>" />
					<p class="description">
						<?php esc_html_e( '论坛的访问路径，默认为 forum。当前地址：', 'forumkit' ); ?>
						<code><?php echo esc_html( FK_Route::url( 'index' ) ); ?></code>
					</p>
				</td>
			</tr>
			<tr>
				<th><label for="fk-tpp"><?php esc_html_e( '每页主题数', 'forumkit' ); ?></label></th>
				<td><input type="number" id="fk-tpp" name="topics_per_page" min="5" max="100" value="<?php echo esc_attr( $settings['topics_per_page'] ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="fk-ppp"><?php esc_html_e( '每页回复数', 'forumkit' ); ?></label></th>
				<td><input type="number" id="fk-ppp" name="posts_per_page" min="5" max="200" value="<?php echo esc_attr( $settings['posts_per_page'] ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="fk-mtl"><?php esc_html_e( '标题最短长度', 'forumkit' ); ?></label></th>
				<td><input type="number" id="fk-mtl" name="min_title_length" min="2" max="50" value="<?php echo esc_attr( $settings['min_title_length'] ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="fk-ml"><?php esc_html_e( '正文最大字符数', 'forumkit' ); ?></label></th>
				<td><input type="number" id="fk-ml" name="max_length" min="500" max="200000" value="<?php echo esc_attr( $settings['max_length'] ); ?>" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e( '功能开关', 'forumkit' ); ?></th>
				<td>
					<label><input type="checkbox" name="require_login" value="1" <?php checked( $settings['require_login'], 1 ); ?> /> <?php esc_html_e( '必须登录后才能浏览论坛', 'forumkit' ); ?></label><br />
					<label><input type="checkbox" name="allow_registration" value="1" <?php checked( $settings['allow_registration'], 1 ); ?> /> <?php esc_html_e( '允许新用户注册', 'forumkit' ); ?></label><br />
					<label><input type="checkbox" name="notify_email" value="1" <?php checked( $settings['notify_email'], 1 ); ?> /> <?php esc_html_e( '有新回复时发送邮件通知', 'forumkit' ); ?></label><br />
					<label><input type="checkbox" name="show_recent" value="1" <?php checked( $settings['show_recent'], 1 ); ?> /> <?php esc_html_e( '首页显示最新主题', 'forumkit' ); ?></label><br />
					<label><input type="checkbox" name="allow_html" value="1" <?php checked( $settings['allow_html'], 1 ); ?> /> <?php esc_html_e( '允许用户在正文中使用 HTML（风险较高）', 'forumkit' ); ?></label>
				</td>
			</tr>
		</table>

		<p class="submit"><button type="submit" class="button button-primary"><?php esc_html_e( '保存设置', 'forumkit' ); ?></button></p>
	</form>
</div>
