<?php
/**
 * 发表新主题页面。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

$fk_selected = isset( $_GET['board'] ) ? sanitize_text_field( wp_unslash( $_GET['board'] ) ) : '';
?>
<div class="fk-page fk-page-new">

	<nav class="fk-breadcrumb">
		<a href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>"><?php esc_html_e( '论坛首页', 'forumkit' ); ?></a>
		<span>/</span>
		<span><?php esc_html_e( '发表新主题', 'forumkit' ); ?></span>
	</nav>

	<h1 class="fk-page-title"><?php esc_html_e( '发表新主题', 'forumkit' ); ?></h1>

	<form class="fk-card fk-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="fk_create_topic" />
		<input type="hidden" name="fk_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_form' ) ); ?>" />

		<div class="fk-field">
			<label for="fk-forum"><?php esc_html_e( '选择版块', 'forumkit' ); ?></label>
			<select name="forum_id" id="fk-forum" required>
				<?php foreach ( $boards as $fk_board ) : ?>
					<option value="<?php echo esc_attr( $fk_board->id ); ?>" <?php selected( $fk_selected, $fk_board->slug ); ?>>
						<?php echo esc_html( $fk_board->icon . ' ' . $fk_board->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="fk-field">
			<label for="fk-title"><?php esc_html_e( '标题', 'forumkit' ); ?></label>
			<input type="text" name="topic_title" id="fk-title" maxlength="200" required
				placeholder="<?php esc_attr_e( '一句话说清你的话题', 'forumkit' ); ?>" />
			<span class="fk-hint"><?php printf( esc_html__( '至少 %d 个字符', 'forumkit' ), (int) FK_Settings::get( 'min_title_length', 4 ) ); ?></span>
		</div>

		<div class="fk-field">
			<label for="fk-content"><?php esc_html_e( '正文', 'forumkit' ); ?></label>
			<textarea name="topic_content" id="fk-content" rows="10" required
				placeholder="<?php esc_attr_e( '详细描述你的问题或想法…支持基础 Markdown 语法', 'forumkit' ); ?>"></textarea>
		</div>

		<div class="fk-form-footer">
			<a class="fk-btn fk-btn-ghost" href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>"><?php esc_html_e( '取消', 'forumkit' ); ?></a>
			<button type="submit" class="fk-btn fk-btn-primary"><?php esc_html_e( '发布主题', 'forumkit' ); ?></button>
		</div>
	</form>

</div>
