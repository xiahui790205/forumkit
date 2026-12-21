<?php
/**
 * 我的关注。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-following">

	<h1 class="fk-page-title"><?php esc_html_e( '我的关注', 'forumkit' ); ?></h1>

	<?php if ( ! is_user_logged_in() ) : ?>
		<div class="fk-login-prompt">
			<p><?php esc_html_e( '请先登录后查看关注的主题。', 'forumkit' ); ?></p>
			<a class="fk-btn fk-btn-primary" href="<?php echo esc_url( wp_login_url( FK_Route::url( 'following' ) ) ); ?>"><?php esc_html_e( '登录', 'forumkit' ); ?></a>
		</div>
	<?php elseif ( ! $topics ) : ?>
		<div class="fk-empty">
			<p><?php esc_html_e( '你还没有关注任何主题。在主题页点击「关注主题」即可收到新回复提醒。', 'forumkit' ); ?></p>
		</div>
	<?php else : ?>
		<div class="fk-topic-list">
			<?php foreach ( $topics as $fk_topic ) : ?>
				<?php $fk_b = FK_Forum::get( $fk_topic->forum_id ); ?>
				<div class="fk-topic-row">
					<div class="fk-topic-avatar"><?php echo wp_kses_post( FK_User::avatar( $fk_topic->user_id, 36 ) ); ?></div>
					<div class="fk-topic-main">
						<a href="<?php echo esc_url( FK_Route::topic_url( $fk_topic ) ); ?>" class="fk-topic-title"><?php echo esc_html( $fk_topic->title ); ?></a>
						<div class="fk-topic-meta">
							<?php if ( $fk_b ) : ?><span class="fk-tag"><?php echo esc_html( $fk_b->name ); ?></span><?php endif; ?>
							<span><?php echo esc_html( FK_User::display_name( $fk_topic->user_id ) ); ?></span>
							<?php echo wp_kses_post( FK_Format::time_tag( $fk_topic->last_post_time ) ); ?>
						</div>
					</div>
					<div class="fk-topic-stats"><span>💬 <?php echo esc_html( FK_Format::number( $fk_topic->reply_count ) ); ?></span></div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</div>
