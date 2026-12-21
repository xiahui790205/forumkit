<?php
/**
 * 论坛首页：版块列表 + 最新主题。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-index">

	<div class="fk-hero">
		<div class="fk-hero-text">
			<h1><?php echo esc_html( FK_Settings::get( 'title', __( '社区论坛', 'forumkit' ) ) ); ?></h1>
			<p><?php echo esc_html( FK_Settings::get( 'description', '' ) ); ?></p>
		</div>
		<div class="fk-hero-stats">
			<div class="fk-stat">
				<span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['topics'] ) ); ?></span>
				<span class="fk-stat-label"><?php esc_html_e( '主题', 'forumkit' ); ?></span>
			</div>
			<div class="fk-stat">
				<span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['posts'] ) ); ?></span>
				<span class="fk-stat-label"><?php esc_html_e( '帖子', 'forumkit' ); ?></span>
			</div>
			<div class="fk-stat">
				<span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['members'] ) ); ?></span>
				<span class="fk-stat-label"><?php esc_html_e( '会员', 'forumkit' ); ?></span>
			</div>
		</div>
	</div>

	<h2 class="fk-section-title"><?php esc_html_e( '版块列表', 'forumkit' ); ?></h2>

	<div class="fk-boards">
		<?php if ( ! $boards ) : ?>
			<div class="fk-empty">
				<p><?php esc_html_e( '还没有任何版块。', 'forumkit' ); ?></p>
			</div>
		<?php endif; ?>

		<?php foreach ( $boards as $board ) : ?>
			<a class="fk-board-card" href="<?php echo esc_url( FK_Route::board_url( $board ) ); ?>">
				<span class="fk-board-icon"><?php echo esc_html( $board->icon ? $board->icon : '📁' ); ?></span>
				<span class="fk-board-body">
					<span class="fk-board-title"><?php echo esc_html( $board->name ); ?></span>
					<span class="fk-board-desc"><?php echo esc_html( $board->description ); ?></span>
					<?php if ( $board->last_post_time ) : ?>
						<span class="fk-board-last">
							<?php
							printf(
								/* translators: %s: 主题标题 */
								esc_html__( '最新：%s', 'forumkit' ),
								esc_html( $board->last_post_title )
							);
							?>
							· <?php echo wp_kses_post( FK_Format::time_tag( $board->last_post_time ) ); ?>
						</span>
					<?php endif; ?>
				</span>
				<span class="fk-board-counts">
					<span><strong><?php echo esc_html( FK_Format::number( $board->topic_count ) ); ?></strong><?php esc_html_e( '主题', 'forumkit' ); ?></span>
					<span><strong><?php echo esc_html( FK_Format::number( $board->post_count ) ); ?></strong><?php esc_html_e( '帖子', 'forumkit' ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $recent_topics ) ) : ?>
		<h2 class="fk-section-title"><?php esc_html_e( '最新主题', 'forumkit' ); ?></h2>

		<div class="fk-topic-list">
			<?php foreach ( $recent_topics as $topic ) : ?>
				<?php $fk_board = FK_Forum::get( $topic->forum_id ); ?>
				<div class="fk-topic-row">
					<div class="fk-topic-avatar"><?php echo wp_kses_post( FK_User::avatar( $topic->user_id, 36 ) ); ?></div>
					<div class="fk-topic-main">
						<a href="<?php echo esc_url( FK_Route::topic_url( $topic ) ); ?>" class="fk-topic-title"><?php echo esc_html( $topic->title ); ?></a>
						<div class="fk-topic-meta">
							<?php if ( $fk_board ) : ?>
								<span class="fk-tag"><?php echo esc_html( $fk_board->name ); ?></span>
							<?php endif; ?>
							<span><?php echo esc_html( FK_User::display_name( $topic->user_id ) ); ?></span>
							<?php echo wp_kses_post( FK_Format::time_tag( $topic->last_post_time ) ); ?>
						</div>
					</div>
					<div class="fk-topic-stats">
						<span title="<?php esc_attr_e( '回复', 'forumkit' ); ?>">💬 <?php echo esc_html( FK_Format::number( $topic->reply_count ) ); ?></span>
						<span title="<?php esc_attr_e( '浏览', 'forumkit' ); ?>">👁 <?php echo esc_html( FK_Format::number( $topic->view_count ) ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</div>
