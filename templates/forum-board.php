<?php
/**
 * 版块页面：主题列表。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-board">

	<nav class="fk-breadcrumb">
		<a href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>"><?php esc_html_e( '论坛首页', 'forumkit' ); ?></a>
		<span>/</span>
		<span><?php echo esc_html( $board->name ); ?></span>
	</nav>

	<div class="fk-board-header">
		<div class="fk-board-header-main">
			<span class="fk-board-icon fk-board-icon-lg"><?php echo esc_html( $board->icon ? $board->icon : '📁' ); ?></span>
			<div>
				<h1><?php echo esc_html( $board->name ); ?></h1>
				<p><?php echo esc_html( $board->description ); ?></p>
			</div>
		</div>
		<?php if ( is_user_logged_in() ) : ?>
			<a class="fk-btn fk-btn-primary" href="<?php echo esc_url( add_query_arg( 'board', $board->slug, FK_Route::url( 'new' ) ) ); ?>">
				<?php esc_html_e( '在此版块发新帖', 'forumkit' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<div class="fk-toolbar">
		<span class="fk-toolbar-count">
			<?php
			printf(
				/* translators: %s: 主题数量 */
				esc_html__( '共 %s 个主题', 'forumkit' ),
				esc_html( FK_Format::number( $total ) )
			);
			?>
		</span>
		<div class="fk-sort">
			<a href="<?php echo esc_url( FK_Route::url( 'board', $board->slug ) ); ?>" class="fk-sort-btn is-active"><?php esc_html_e( '最新回复', 'forumkit' ); ?></a>
			<a href="<?php echo esc_url( add_query_arg( 'orderby', 'created_at', FK_Route::url( 'board', $board->slug ) ) ); ?>" class="fk-sort-btn"><?php esc_html_e( '最新发表', 'forumkit' ); ?></a>
			<a href="<?php echo esc_url( add_query_arg( 'orderby', 'reply_count', FK_Route::url( 'board', $board->slug ) ) ); ?>" class="fk-sort-btn"><?php esc_html_e( '最热', 'forumkit' ); ?></a>
		</div>
	</div>

	<?php if ( ! $topics ) : ?>
		<div class="fk-empty">
			<p><?php esc_html_e( '这个版块还没有主题，来发第一帖吧！', 'forumkit' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="fk-topic-list fk-topic-list-full">
		<?php foreach ( $topics as $topic ) : ?>
			<div class="fk-topic-row <?php echo $topic->is_sticky ? 'is-sticky' : ''; ?>">
				<div class="fk-topic-avatar"><?php echo wp_kses_post( FK_User::avatar( $topic->user_id, 36 ) ); ?></div>
				<div class="fk-topic-main">
					<a href="<?php echo esc_url( FK_Route::topic_url( $topic ) ); ?>" class="fk-topic-title">
						<?php if ( $topic->is_sticky ) : ?>
							<span class="fk-badge fk-badge-sticky" title="<?php esc_attr_e( '置顶', 'forumkit' ); ?>">📌</span>
						<?php endif; ?>
						<?php if ( $topic->is_closed ) : ?>
							<span class="fk-badge fk-badge-locked" title="<?php esc_attr_e( '已锁定', 'forumkit' ); ?>">🔒</span>
						<?php endif; ?>
						<?php echo esc_html( $topic->title ); ?>
					</a>
					<div class="fk-topic-meta">
						<span><?php echo esc_html( FK_User::display_name( $topic->user_id ) ); ?></span>
						<?php echo wp_kses_post( FK_Format::time_tag( $topic->last_post_time ) ); ?>
						<span class="fk-topic-excerpt"><?php echo esc_html( FK_Format::excerpt( $topic->content, 80 ) ); ?></span>
					</div>
				</div>
				<div class="fk-topic-stats">
					<span title="<?php esc_attr_e( '回复', 'forumkit' ); ?>">💬 <?php echo esc_html( FK_Format::number( $topic->reply_count ) ); ?></span>
					<span title="<?php esc_attr_e( '浏览', 'forumkit' ); ?>">👁 <?php echo esc_html( FK_Format::number( $topic->view_count ) ); ?></span>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $max_page > 1 ) : ?>
		<?php require FORUMKIT_PATH . 'templates/parts/pagination.php'; ?>
	<?php endif; ?>

</div>
