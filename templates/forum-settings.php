<?php
/**
 * 个人中心 / 通知设置。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-settings">

	<h1 class="fk-page-title"><?php esc_html_e( '个人中心', 'forumkit' ); ?></h1>

	<div class="fk-card fk-profile-card">
		<?php echo wp_kses_post( FK_User::avatar( get_current_user_id(), 64 ) ); ?>
		<div>
			<strong><?php echo esc_html( wp_get_current_user()->display_name ); ?></strong>
			<p class="fk-muted"><?php echo esc_html( wp_get_current_user()->user_email ); ?></p>
		</div>
	</div>

	<h2 class="fk-section-title"><?php esc_html_e( '我的通知', 'forumkit' ); ?></h2>

	<?php if ( ! $notifications ) : ?>
		<p class="fk-muted"><?php esc_html_e( '暂时没有新通知。', 'forumkit' ); ?></p>
	<?php else : ?>
		<ul class="fk-notice-list">
			<?php foreach ( $notifications as $fk_notice ) : ?>
				<?php $fk_t = FK_Topic::get( $fk_notice->topic_id ); ?>
				<li class="<?php echo $fk_notice->is_read ? '' : 'is-unread'; ?>">
					<span class="fk-notice-dot"></span>
					<div>
						<?php if ( $fk_t ) : ?>
							<a href="<?php echo esc_url( FK_Route::topic_url( $fk_t ) . '#post-' . $fk_notice->post_id ); ?>"><?php echo esc_html( $fk_notice->content ); ?></a>
						<?php else : ?>
							<span><?php echo esc_html( $fk_notice->content ); ?></span>
						<?php endif; ?>
						<small><?php echo wp_kses_post( FK_Format::time_tag( $fk_notice->created_at ) ); ?></small>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

</div>
