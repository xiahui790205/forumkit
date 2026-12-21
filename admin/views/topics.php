<?php
/**
 * 后台：主题管理。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( '主题管理', 'forumkit' ); ?></h1>

	<?php if ( isset( $_GET['fk_saved'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '已保存。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<form method="get" style="margin:14px 0;">
		<input type="hidden" name="page" value="forumkit-topics" />
		<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( '搜索标题或正文…', 'forumkit' ); ?>" style="width:280px;" />
		<button class="button"><?php esc_html_e( '搜索', 'forumkit' ); ?></button>
	</form>

	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( '标题', 'forumkit' ); ?></th>
				<th><?php esc_html_e( '版块', 'forumkit' ); ?></th>
				<th><?php esc_html_e( '作者', 'forumkit' ); ?></th>
				<th><?php esc_html_e( '回复/浏览', 'forumkit' ); ?></th>
				<th><?php esc_html_e( '最后回复', 'forumkit' ); ?></th>
				<th><?php esc_html_e( '操作', 'forumkit' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $topics as $topic ) : ?>
				<?php $board = FK_Forum::get( $topic->forum_id ); ?>
				<tr>
					<td>
						<a href="<?php echo esc_url( FK_Route::topic_url( $topic ) ); ?>" target="_blank"><strong><?php echo esc_html( $topic->title ); ?></strong></a>
						<?php if ( $topic->is_sticky ) : ?><span class="dashicons dashicons-admin-post sticky" title="<?php esc_attr_e( '置顶', 'forumkit' ); ?>"></span><?php endif; ?>
						<?php if ( $topic->is_closed ) : ?><span class="dashicons dashicons-lock" title="<?php esc_attr_e( '锁定', 'forumkit' ); ?>"></span><?php endif; ?>
					</td>
					<td><?php echo esc_html( $board ? $board->name : '—' ); ?></td>
					<td><?php echo esc_html( FK_User::display_name( $topic->user_id ) ); ?></td>
					<td><?php echo esc_html( $topic->reply_count . ' / ' . $topic->view_count ); ?></td>
					<td><?php echo esc_html( mysql2date( 'Y-m-d H:i', $topic->last_post_time ) ); ?></td>
					<td>
						<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=forumkit-topics&fk_action=topic_sticky&topic_id=' . $topic->id ), 'forumkit_admin' ) ); ?>">
							<?php echo $topic->is_sticky ? esc_html__( '取消置顶', 'forumkit' ) : esc_html__( '置顶', 'forumkit' ); ?>
						</a>
						<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=forumkit-topics&fk_action=topic_lock&topic_id=' . $topic->id ), 'forumkit_admin' ) ); ?>">
							<?php echo $topic->is_closed ? esc_html__( '解锁', 'forumkit' ) : esc_html__( '锁定', 'forumkit' ); ?>
						</a>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-left:4px;">
							<input type="hidden" name="action" value="fk_admin_topic" />
							<input type="hidden" name="fk_admin_action" value="topic_move" />
							<input type="hidden" name="topic_id" value="<?php echo esc_attr( $topic->id ); ?>" />
							<input type="hidden" name="fk_admin_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_admin' ) ); ?>" />
							<select name="forum_id" style="max-width:130px;">
								<?php foreach ( $boards as $b ) : ?>
									<option value="<?php echo esc_attr( $b->id ); ?>" <?php selected( $b->id, $topic->forum_id ); ?>><?php echo esc_html( $b->name ); ?></option>
								<?php endforeach; ?>
							</select>
							<button class="button button-small"><?php esc_html_e( '移动', 'forumkit' ); ?></button>
						</form>
						<a class="button button-small button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=forumkit-topics&fk_action=topic_delete&topic_id=' . $topic->id ), 'forumkit_admin' ) ); ?>"
							onclick="return confirm('<?php esc_attr_e( '确定删除该主题及其全部回复吗？', 'forumkit' ); ?>');"><?php esc_html_e( '删除', 'forumkit' ); ?></a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $max_page > 1 ) : ?>
		<div class="tablenav">
			<div class="tablenav-pages">
				<?php for ( $i = 1; $i <= $max_page; $i++ ) : ?>
					<a class="page-numbers" href="<?php echo esc_url( admin_url( 'admin.php?page=forumkit-topics&paged=' . $i . '&s=' . rawurlencode( $search ) ) ); ?>"><?php echo esc_html( $i ); ?></a>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>
</div>
