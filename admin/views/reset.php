<?php
/**
 * 后台：重置论坛。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

$fk_reset_types = array(
	'content' => array(
		'title'       => __( '清空所有主题与回复', 'forumkit' ),
		'desc'        => __( '删除全部主题、回复、点赞、关注与通知记录，但保留版块结构和设置。版块的统计数字会归零。适合论坛刚上线、或需要清掉测试内容时使用。', 'forumkit' ),
		'button'      => __( '清空内容', 'forumkit' ),
		'confirm'     => __( '我确认要删除全部主题与回复，且此操作不可撤销。', 'forumkit' ),
		'items'       => array( 'topics', 'posts', 'likes', 'follows', 'notifications' ),
	),
	'full'    => array(
		'title'       => __( '完全重置（还原初始状态）', 'forumkit' ),
		'desc'        => __( '删除论坛的全部数据，并恢复出厂设置：重建 4 个默认版块、写入一篇欢迎主题、把「论坛设置」中的所有选项恢复为默认值，并刷新伪静态规则。等同于卸载后重新安装。', 'forumkit' ),
		'button'      => __( '完全重置', 'forumkit' ),
		'confirm'     => __( '我确认要删除论坛全部数据（含版块与设置），且此操作不可撤销。', 'forumkit' ),
		'items'       => array( 'boards', 'topics', 'posts', 'likes', 'follows', 'notifications' ),
	),
);

$fk_labels = array(
	'boards'       => __( '版块', 'forumkit' ),
	'topics'       => __( '主题', 'forumkit' ),
	'posts'        => __( '帖子', 'forumkit' ),
	'likes'        => __( '点赞', 'forumkit' ),
	'follows'      => __( '关注', 'forumkit' ),
	'notifications'=> __( '通知', 'forumkit' ),
);
?>
<div class="wrap">
	<h1><?php esc_html_e( '重置论坛', 'forumkit' ); ?></h1>

	<?php if ( 'full' === $done ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '论坛已完全重置，已恢复到初始状态。', 'forumkit' ); ?></p></div>
	<?php elseif ( 'content' === $done ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '所有主题与回复已清空。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<?php if ( 'confirm' === $error ) : ?>
		<div class="notice notice-error"><p><?php esc_html_e( '请先勾选确认框再执行重置。', 'forumkit' ); ?></p></div>
	<?php elseif ( 'type' === $error ) : ?>
		<div class="notice notice-error"><p><?php esc_html_e( '未知的重置类型。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<div class="notice notice-warning inline" style="margin:16px 0;">
		<p><strong><?php esc_html_e( '警告：重置操作不可撤销。', 'forumkit' ); ?></strong> <?php esc_html_e( '建议先在「工具 → 导出」中备份数据库。', 'forumkit' ); ?></p>
	</div>

	<div class="fk-admin-panel" style="max-width:820px;">
		<h2><?php esc_html_e( '当前数据量', 'forumkit' ); ?></h2>
		<table class="widefat striped" style="margin-bottom:24px;">
			<tbody>
				<?php foreach ( $fk_labels as $fk_key => $fk_label ) : ?>
					<tr>
						<td style="width:160px;"><strong><?php echo esc_html( $fk_label ); ?></strong></td>
						<td><?php echo esc_html( $stats[ $fk_key ] ); ?> <?php esc_html_e( '条', 'forumkit' ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php foreach ( $fk_reset_types as $fk_type => $fk_conf ) : ?>
			<div class="fk-reset-card" style="border:1px solid #dcdcde;border-radius:8px;padding:18px 20px;margin-bottom:16px;">
				<h3 style="margin-top:0;"><?php echo esc_html( $fk_conf['title'] ); ?></h3>
				<p style="color:#646970;max-width:640px;"><?php echo esc_html( $fk_conf['desc'] ); ?></p>

				<p style="font-size:13px;color:#646970;margin-bottom:8px;">
					<?php
					$fk_parts = array();
					foreach ( $fk_conf['items'] as $fk_item ) {
						$fk_parts[] = $fk_labels[ $fk_item ] . ' ' . $stats[ $fk_item ] . ' 条';
					}
					echo esc_html__( '将删除：', 'forumkit' ) . esc_html( implode( '、', $fk_parts ) );
					?>
				</p>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="fk_reset" />
					<input type="hidden" name="reset_type" value="<?php echo esc_attr( $fk_type ); ?>" />
					<input type="hidden" name="fk_reset_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_reset' ) ); ?>" />

					<label style="display:block;margin:12px 0;">
						<input type="checkbox" name="fk_reset_done" value="1" />
						<?php echo esc_html( $fk_conf['confirm'] ); ?>
					</label>

					<button type="submit" class="button button-secondary" style="color:#d63638;border-color:#d63638;">
						<?php echo esc_html( $fk_conf['button'] ); ?>
					</button>
				</form>
			</div>
		<?php endforeach; ?>

		<h2><?php esc_html_e( '说明', 'forumkit' ); ?></h2>
		<ul style="color:#646970;list-style:disc;padding-left:20px;">
			<li><?php esc_html_e( '重置只影响论坛数据，不会删除 WordPress 用户、密码、文章或页面。', 'forumkit' ); ?></li>
			<li><?php esc_html_e( '「完全重置」会把论坛名称、URL 前缀等设置恢复为默认值。', 'forumkit' ); ?></li>
			<li><?php esc_html_e( '如果只是想删除某个主题或某条回复，请到「主题管理」页面单独处理，无需重置。', 'forumkit' ); ?></li>
			<li><?php esc_html_e( '如需彻底移除论坛，请在插件列表中删除 ForumKit（会连数据表一起删掉）。', 'forumkit' ); ?></li>
		</ul>
	</div>
</div>
