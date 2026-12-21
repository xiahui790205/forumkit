<?php
/**
 * 后台：概览页。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( '论坛概览', 'forumkit' ); ?></h1>

	<?php if ( isset( $_GET['fk_saved'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '操作已完成。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<div class="fk-admin-cards">
		<div class="fk-admin-card"><span><?php echo esc_html( FK_Format::number( $stats['topics'] ) ); ?></span><em><?php esc_html_e( '主题总数', 'forumkit' ); ?></em></div>
		<div class="fk-admin-card"><span><?php echo esc_html( FK_Format::number( $stats['posts'] ) ); ?></span><em><?php esc_html_e( '帖子总数', 'forumkit' ); ?></em></div>
		<div class="fk-admin-card"><span><?php echo esc_html( FK_Format::number( $stats['members'] ) ); ?></span><em><?php esc_html_e( '注册会员', 'forumkit' ); ?></em></div>
		<div class="fk-admin-card"><span><?php echo esc_html( count( $boards ) ); ?></span><em><?php esc_html_e( '版块数量', 'forumkit' ); ?></em></div>
	</div>

	<div class="fk-admin-columns">
		<div class="fk-admin-panel">
			<h2><?php esc_html_e( '最新主题', 'forumkit' ); ?></h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( '标题', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '版块', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '作者', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '回复', 'forumkit' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $recent_topics as $topic ) : ?>
						<?php $board = FK_Forum::get( $topic->forum_id ); ?>
						<tr>
							<td><a href="<?php echo esc_url( FK_Route::topic_url( $topic ) ); ?>" target="_blank"><?php echo esc_html( $topic->title ); ?></a></td>
							<td><?php echo esc_html( $board ? $board->name : '—' ); ?></td>
							<td><?php echo esc_html( FK_User::display_name( $topic->user_id ) ); ?></td>
							<td><?php echo esc_html( $topic->reply_count ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="fk-admin-panel">
			<h2><?php esc_html_e( '最新帖子', 'forumkit' ); ?></h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( '内容摘要', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '作者', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '时间', 'forumkit' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $recent_posts as $post ) : ?>
						<tr>
							<td><?php echo esc_html( FK_Format::excerpt( $post->content, 60 ) ); ?></td>
							<td><?php echo esc_html( FK_User::display_name( $post->user_id ) ); ?></td>
							<td><?php echo esc_html( mysql2date( 'Y-m-d H:i', $post->created_at ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<style>
.fk-admin-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin:18px 0 24px}
.fk-admin-card{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:18px 20px;display:flex;flex-direction:column;gap:4px}
.fk-admin-card span{font-size:28px;font-weight:700;line-height:1.1}
.fk-admin-card em{font-style:normal;color:#646970;font-size:13px}
.fk-admin-columns{display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px}
.fk-admin-panel{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:16px 18px}
.fk-admin-panel h2{margin-top:0;font-size:15px}
</style>
