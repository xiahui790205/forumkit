<?php
/**
 * 后台：版块管理。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( '版块管理', 'forumkit' ); ?></h1>

	<?php if ( isset( $_GET['fk_saved'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( '已保存。', 'forumkit' ); ?></p></div>
	<?php endif; ?>

	<div class="fk-admin-columns">
		<div class="fk-admin-panel">
			<h2><?php echo $editing ? esc_html__( '编辑版块', 'forumkit' ) : esc_html__( '新增版块', 'forumkit' ); ?></h2>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fk_admin_board" />
				<input type="hidden" name="fk_admin_action" value="board_save" />
				<input type="hidden" name="fk_admin_nonce" value="<?php echo esc_attr( wp_create_nonce( 'forumkit_admin' ) ); ?>" />
				<input type="hidden" name="board_id" value="<?php echo esc_attr( $editing ? $editing->id : 0 ); ?>" />

				<table class="form-table" role="presentation">
					<tr>
						<th><label for="fk-name"><?php esc_html_e( '版块名称', 'forumkit' ); ?></label></th>
						<td><input type="text" id="fk-name" name="name" class="regular-text" required value="<?php echo esc_attr( $editing ? $editing->name : '' ); ?>" /></td>
					</tr>
					<tr>
						<th><label for="fk-slug"><?php esc_html_e( '别名 (slug)', 'forumkit' ); ?></label></th>
						<td>
							<input type="text" id="fk-slug" name="slug" class="regular-text" value="<?php echo esc_attr( $editing ? $editing->slug : '' ); ?>" />
							<p class="description"><?php esc_html_e( '留空则自动根据名称生成。用于 URL：/forum/board/别名/', 'forumkit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="fk-desc"><?php esc_html_e( '描述', 'forumkit' ); ?></label></th>
						<td><textarea id="fk-desc" name="description" rows="3" class="large-text"><?php echo esc_textarea( $editing ? $editing->description : '' ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="fk-icon"><?php esc_html_e( '图标', 'forumkit' ); ?></label></th>
						<td>
							<input type="text" id="fk-icon" name="icon" class="small-text" maxlength="4" value="<?php echo esc_attr( $editing ? $editing->icon : '💬' ); ?>" />
							<p class="description"><?php esc_html_e( '可直接填入 emoji，如 💬 / 📚 / 🎮', 'forumkit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="fk-pos"><?php esc_html_e( '排序', 'forumkit' ); ?></label></th>
						<td><input type="number" id="fk-pos" name="position" class="small-text" value="<?php echo esc_attr( $editing ? $editing->position : 0 ); ?>" /></td>
					</tr>
				</table>

				<p class="submit">
					<button type="submit" class="button button-primary"><?php esc_html_e( '保存版块', 'forumkit' ); ?></button>
					<?php if ( $editing ) : ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=forumkit-boards' ) ); ?>"><?php esc_html_e( '取消编辑', 'forumkit' ); ?></a>
					<?php endif; ?>
				</p>
			</form>
		</div>

		<div class="fk-admin-panel">
			<h2><?php esc_html_e( '所有版块', 'forumkit' ); ?></h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( '名称', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '主题/帖子', 'forumkit' ); ?></th>
						<th><?php esc_html_e( '操作', 'forumkit' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $boards as $board ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $board->icon . ' ' . $board->name ); ?></strong><br />
								<code>/board/<?php echo esc_html( $board->slug ); ?>/</code>
							</td>
							<td><?php echo esc_html( $board->topic_count . ' / ' . $board->post_count ); ?></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=forumkit-boards&edit=' . $board->id ) ); ?>"><?php esc_html_e( '编辑', 'forumkit' ); ?></a>
								<a class="button button-small" target="_blank" href="<?php echo esc_url( FK_Route::board_url( $board ) ); ?>"><?php esc_html_e( '查看', 'forumkit' ); ?></a>
								<a class="button button-small button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=forumkit-boards&fk_action=board_delete&board_id=' . $board->id ), 'forumkit_admin' ) ); ?>"
									onclick="return confirm('<?php esc_attr_e( '删除版块将同时删除其中所有主题与回复，确定吗？', 'forumkit' ); ?>');"><?php esc_html_e( '删除', 'forumkit' ); ?></a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<style>
.fk-admin-columns{display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px;margin-top:18px}
.fk-admin-panel{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:16px 18px}
.fk-admin-panel h2{margin-top:0;font-size:15px}
</style>
