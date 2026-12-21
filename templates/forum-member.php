<?php
/**
 * 会员主页。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-member">

	<div class="fk-member-hero">
		<div class="fk-member-hero-avatar"><?php echo wp_kses_post( FK_User::avatar( $user->ID, 84 ) ); ?></div>
		<div class="fk-member-hero-info">
			<h1><?php echo esc_html( $user->display_name ); ?></h1>
			<p class="fk-member-hero-meta">
				<?php echo esc_html( sprintf( __( '注册于 %s', 'forumkit' ), mysql2date( 'Y-m-d', $user->user_registered ) ) ); ?>
				<?php if ( FK_User::can_moderate( $user->ID ) ) : ?>
					<span class="fk-badge fk-badge-mod"><?php esc_html_e( '版主', 'forumkit' ); ?></span>
				<?php endif; ?>
			</p>
			<?php if ( $user->description ) : ?>
				<p class="fk-member-bio"><?php echo esc_html( $user->description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="fk-member-hero-stats">
			<div class="fk-stat"><span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['topics'] ) ); ?></span><span class="fk-stat-label"><?php esc_html_e( '主题', 'forumkit' ); ?></span></div>
			<div class="fk-stat"><span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['posts'] ) ); ?></span><span class="fk-stat-label"><?php esc_html_e( '帖子', 'forumkit' ); ?></span></div>
			<div class="fk-stat"><span class="fk-stat-value"><?php echo esc_html( FK_Format::number( $stats['likes'] ) ); ?></span><span class="fk-stat-label"><?php esc_html_e( '获赞', 'forumkit' ); ?></span></div>
		</div>
	</div>

	<div class="fk-member-columns">
		<div class="fk-card">
			<h3 class="fk-section-title"><?php esc_html_e( '最近主题', 'forumkit' ); ?></h3>
			<?php if ( ! $recent_topics ) : ?>
				<p class="fk-muted"><?php esc_html_e( '还没有发表过主题。', 'forumkit' ); ?></p>
			<?php else : ?>
				<ul class="fk-simple-list">
					<?php foreach ( $recent_topics as $fk_topic ) : ?>
						<li>
							<a href="<?php echo esc_url( FK_Route::topic_url( $fk_topic ) ); ?>"><?php echo esc_html( $fk_topic->title ); ?></a>
							<span><?php echo wp_kses_post( FK_Format::time_tag( $fk_topic->created_at ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="fk-card">
			<h3 class="fk-section-title"><?php esc_html_e( '最近回复', 'forumkit' ); ?></h3>
			<?php if ( ! $recent_posts ) : ?>
				<p class="fk-muted"><?php esc_html_e( '还没有发表过回复。', 'forumkit' ); ?></p>
			<?php else : ?>
				<ul class="fk-simple-list">
					<?php foreach ( $recent_posts as $fk_post ) : ?>
						<?php $fk_t = FK_Topic::get( $fk_post->topic_id ); ?>
						<li>
							<?php if ( $fk_t ) : ?>
								<a href="<?php echo esc_url( FK_Route::topic_url( $fk_t ) . '#post-' . $fk_post->id ); ?>"><?php echo esc_html( $fk_t->title ); ?></a>
							<?php endif; ?>
							<span><?php echo esc_html( FK_Format::excerpt( $fk_post->content, 50 ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

</div>
