<?php
/**
 * 主题页面：帖子列表 + 回复框。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

$fk_user_id = get_current_user_id();
?>
<div class="fk-page fk-page-topic">

	<nav class="fk-breadcrumb">
		<a href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>"><?php esc_html_e( '论坛首页', 'forumkit' ); ?></a>
		<span>/</span>
		<?php if ( $board ) : ?>
			<a href="<?php echo esc_url( FK_Route::board_url( $board ) ); ?>"><?php echo esc_html( $board->name ); ?></a>
			<span>/</span>
		<?php endif; ?>
		<span><?php echo esc_html( $topic->title ); ?></span>
	</nav>

	<div class="fk-topic-header">
		<h1 class="fk-topic-heading"><?php echo esc_html( $topic->title ); ?></h1>
		<div class="fk-topic-header-meta">
			<span class="fk-tag"><?php echo esc_html( $board ? $board->name : '' ); ?></span>
			<span><?php esc_html_e( '浏览', 'forumkit' ); ?> <?php echo esc_html( FK_Format::number( $topic->view_count ) ); ?></span>
			<span><?php esc_html_e( '回复', 'forumkit' ); ?> <?php echo esc_html( FK_Format::number( $topic->reply_count ) ); ?></span>
			<span><?php echo wp_kses_post( FK_Format::time_tag( $topic->created_at ) ); ?></span>
		</div>

		<div class="fk-topic-header-actions">
			<?php if ( is_user_logged_in() ) : ?>
				<button type="button" class="fk-btn fk-btn-ghost fk-follow-btn" data-topic-id="<?php echo esc_attr( $topic->id ); ?>">
					<?php echo $is_following ? esc_html__( '✓ 已关注', 'forumkit' ) : esc_html__( '☆ 关注主题', 'forumkit' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( FK_User::can_moderate() ) : ?>
				<a class="fk-btn fk-btn-ghost" href="<?php echo esc_url( admin_url( 'admin.php?page=forumkit-topics' ) ); ?>"><?php esc_html_e( '管理', 'forumkit' ); ?></a>
			<?php endif; ?>
		</div>
	</div>

	<div class="fk-posts" id="fk-posts">
		<?php
		if ( $first_post ) {
			$fk_post = $first_post;
			include FORUMKIT_PATH . 'templates/parts/post.php';
		}
		?>
	</div>

	<div class="fk-replies" id="fk-replies">
		<?php
		foreach ( $posts as $fk_post ) {
			include FORUMKIT_PATH . 'templates/parts/post.php';
		}
		?>
	</div>

	<?php if ( $max_page > 1 ) : ?>
		<?php require FORUMKIT_PATH . 'templates/parts/pagination.php'; ?>
	<?php endif; ?>

	<?php if ( $topic->is_closed ) : ?>
		<div class="fk-alert fk-alert-warning">🔒 <?php esc_html_e( '该主题已被锁定，无法再发表回复。', 'forumkit' ); ?></div>
	<?php elseif ( is_user_logged_in() ) : ?>
		<div class="fk-reply-box" id="fk-reply-box">
			<h3 class="fk-section-title"><?php esc_html_e( '发表回复', 'forumkit' ); ?></h3>
			<form class="fk-reply-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="fk-reply-form">
				<input type="hidden" name="action" value="fk_create_reply" />
				<input type="hidden" name="topic_id" value="<?php echo esc_attr( $topic->id ); ?>" />
				<input type="hidden" name="parent_id" value="0" />
				<input type="hidden" name="fk_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_form' ) ); ?>" />

				<div class="fk-quote-target" id="fk-quote-target" style="display:none"></div>

				<textarea name="reply_content" id="fk-reply-content" rows="5" placeholder="<?php esc_attr_e( '写下你的回复…支持基础 Markdown 语法', 'forumkit' ); ?>" required></textarea>

				<div class="fk-form-footer">
					<div class="fk-form-toolbar">
						<button type="button" class="fk-tool" data-wrap="**" title="粗体"><strong>B</strong></button>
						<button type="button" class="fk-tool" data-wrap="*" title="斜体"><em>I</em></button>
						<button type="button" class="fk-tool" data-wrap="&gt; " data-prefix="1" title="引用">❝</button>
						<button type="button" class="fk-tool" data-wrap="`" title="代码">&lt;/&gt;</button>
						<button type="button" class="fk-tool" data-wrap="[text](url)" title="链接">🔗</button>
					</div>
					<button type="submit" class="fk-btn fk-btn-primary"><?php esc_html_e( '发布回复', 'forumkit' ); ?></button>
				</div>
			</form>
		</div>
	<?php else : ?>
		<div class="fk-login-prompt">
			<p><?php esc_html_e( '需要登录后才能回复。', 'forumkit' ); ?></p>
			<a class="fk-btn fk-btn-primary" href="<?php echo esc_url( wp_login_url( FK_Route::topic_url( $topic ) ) ); ?>"><?php esc_html_e( '登录', 'forumkit' ); ?></a>
			<?php if ( FK_Settings::get( 'allow_registration' ) ) : ?>
				<a class="fk-btn fk-btn-ghost" href="<?php echo esc_url( wp_login_url( FK_Route::url( 'index' ) ) . '&action=register' ); ?>"><?php esc_html_e( '注册账号', 'forumkit' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

</div>
