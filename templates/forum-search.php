<?php
/**
 * 搜索结果页。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-search">

	<h1 class="fk-page-title"><?php esc_html_e( '搜索', 'forumkit' ); ?></h1>

	<form class="fk-search-form" method="get" action="<?php echo esc_url( FK_Route::url( 'search' ) ); ?>">
		<input type="search" name="q" value="<?php echo esc_attr( $keyword ); ?>" placeholder="<?php esc_attr_e( '输入关键词…', 'forumkit' ); ?>" required />
		<button type="submit" class="fk-btn fk-btn-primary"><?php esc_html_e( '搜索', 'forumkit' ); ?></button>
	</form>

	<?php if ( '' === $keyword ) : ?>
		<p class="fk-muted"><?php esc_html_e( '输入关键词开始搜索主题与帖子。', 'forumkit' ); ?></p>
	<?php else : ?>
		<p class="fk-muted">
			<?php
			printf(
				/* translators: %s: 关键词 */
				esc_html__( '“%s” 的搜索结果：', 'forumkit' ),
				esc_html( $keyword )
			);
			?>
		</p>

		<?php if ( ! $topics && ! $posts ) : ?>
			<div class="fk-empty"><p><?php esc_html_e( '没有找到相关内容，换个关键词试试。', 'forumkit' ); ?></p></div>
		<?php endif; ?>

		<?php if ( $topics ) : ?>
			<h2 class="fk-section-title"><?php esc_html_e( '主题', 'forumkit' ); ?></h2>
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
							</div>
						</div>
						<div class="fk-topic-stats"><span>💬 <?php echo esc_html( FK_Format::number( $fk_topic->reply_count ) ); ?></span></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $posts ) : ?>
			<h2 class="fk-section-title"><?php esc_html_e( '帖子', 'forumkit' ); ?></h2>
			<div class="fk-topic-list">
				<?php foreach ( $posts as $fk_post ) : ?>
					<?php $fk_t = FK_Topic::get( $fk_post->topic_id ); ?>
					<div class="fk-topic-row">
						<div class="fk-topic-avatar"><?php echo wp_kses_post( FK_User::avatar( $fk_post->user_id, 36 ) ); ?></div>
						<div class="fk-topic-main">
							<?php if ( $fk_t ) : ?>
								<a href="<?php echo esc_url( FK_Route::topic_url( $fk_t ) . '#post-' . $fk_post->id ); ?>" class="fk-topic-title">
									<?php echo esc_html( $fk_t->title ); ?>
								</a>
							<?php endif; ?>
							<div class="fk-topic-meta">
								<span><?php echo esc_html( FK_User::display_name( $fk_post->user_id ) ); ?></span>
								<span class="fk-topic-excerpt"><?php echo esc_html( FK_Format::excerpt( $fk_post->content, 100 ) ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>

</div>
