<?php
/**
 * 单个帖子的展示块（首帖与回复共用）。
 *
 * @package ForumKit
 *
 * @var object $fk_post 帖子对象。
 * @var object $topic   主题对象（可选）。
 */

defined( 'ABSPATH' ) || exit;

if ( ! isset( $fk_post ) || ! $fk_post ) {
	return;
}

$fk_post_id  = (int) $fk_post->id;
$fk_first_id = ( isset( $topic ) && $topic ) ? FK_Post::first_post_id( (int) $topic->id ) : 0;
$fk_is_first = ( $fk_first_id && $fk_post_id === $fk_first_id );
$fk_author   = (int) $fk_post->user_id;
$fk_liked    = FK_Post::has_liked( $fk_post_id, get_current_user_id() );
$fk_can_edit = FK_User::can_edit_post( $fk_post_id );
?>
<article class="fk-post <?php echo $fk_is_first ? 'fk-post-first' : ''; ?>" id="post-<?php echo esc_attr( $fk_post_id ); ?>">
	<aside class="fk-post-side">
		<div class="fk-post-author">
			<div class="fk-post-avatar"><?php echo wp_kses_post( FK_User::avatar( $fk_author, 48 ) ); ?></div>
			<a href="<?php echo esc_url( FK_Route::user_url( $fk_author ) ); ?>" class="fk-post-name">
				<?php echo esc_html( FK_User::display_name( $fk_author ) ); ?>
			</a>
			<?php if ( FK_User::can_moderate( $fk_author ) ) : ?>
				<span class="fk-badge fk-badge-mod"><?php esc_html_e( '版主', 'forumkit' ); ?></span>
			<?php endif; ?>
		</div>
	</aside>

	<div class="fk-post-body">
		<header class="fk-post-head">
			<?php if ( $fk_is_first ) : ?>
				<span class="fk-badge fk-badge-op"><?php esc_html_e( '楼主', 'forumkit' ); ?></span>
			<?php endif; ?>
			<?php echo wp_kses_post( FK_Format::time_tag( $fk_post->created_at, 'fk-post-time' ) ); ?>
			<?php if ( $fk_post->updated_at && $fk_post->updated_at !== $fk_post->created_at ) : ?>
				<span class="fk-post-edited"><?php esc_html_e( '(已编辑)', 'forumkit' ); ?></span>
			<?php endif; ?>
			<span class="fk-post-no">#<?php echo esc_html( $fk_post_id ); ?></span>

			<div class="fk-post-tools">
				<?php if ( is_user_logged_in() ) : ?>
					<button type="button" class="fk-icon-btn fk-like-btn <?php echo $fk_liked ? 'is-liked' : ''; ?>" data-post-id="<?php echo esc_attr( $fk_post_id ); ?>" title="<?php esc_attr_e( '点赞', 'forumkit' ); ?>">
						<span class="fk-like-icon">👍</span>
						<span class="fk-like-count"><?php echo esc_html( FK_Format::number( $fk_post->like_count ) ); ?></span>
					</button>
					<button type="button" class="fk-icon-btn fk-quote-btn" data-post-id="<?php echo esc_attr( $fk_post_id ); ?>" data-user="<?php echo esc_attr( FK_User::display_name( $fk_author ) ); ?>" title="<?php esc_attr_e( '引用', 'forumkit' ); ?>">❝</button>
				<?php endif; ?>
				<?php if ( $fk_can_edit ) : ?>
					<button type="button" class="fk-icon-btn fk-edit-btn" data-post-id="<?php echo esc_attr( $fk_post_id ); ?>" title="<?php esc_attr_e( '编辑', 'forumkit' ); ?>">✏️</button>
					<button type="button" class="fk-icon-btn fk-delete-btn" data-post-id="<?php echo esc_attr( $fk_post_id ); ?>" data-confirm="<?php esc_attr_e( '确定删除这条内容吗？', 'forumkit' ); ?>" title="<?php esc_attr_e( '删除', 'forumkit' ); ?>">🗑️</button>
				<?php endif; ?>
			</div>
		</header>

		<div class="fk-post-content fk-content"><?php echo wp_kses_post( FK_Format::render( $fk_post->content ) ); ?></div>

		<div class="fk-post-edit-form" id="fk-edit-<?php echo esc_attr( $fk_post_id ); ?>" style="display:none">
			<textarea class="fk-edit-textarea" rows="5"><?php echo esc_textarea( $fk_post->content ); ?></textarea>
			<div class="fk-form-footer">
				<button type="button" class="fk-btn fk-btn-ghost fk-edit-cancel"><?php esc_html_e( '取消', 'forumkit' ); ?></button>
				<button type="button" class="fk-btn fk-btn-primary fk-edit-save" data-post-id="<?php echo esc_attr( $fk_post_id ); ?>"><?php esc_html_e( '保存', 'forumkit' ); ?></button>
			</div>
		</div>
	</div>
</article>
