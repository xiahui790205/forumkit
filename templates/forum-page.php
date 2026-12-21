<?php
/**
 * 论坛主页面容器模板。
 *
 * 可被子主题覆盖：将本文件复制到主题的 forumkit/forum-page.php。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fk_context = FK_Route::context();
$fk_error   = isset( $_GET['fk_error'] ) ? sanitize_text_field( wp_unslash( $_GET['fk_error'] ) ) : '';
?>
<div class="fk-wrap">
	<div class="fk-container">

		<header class="fk-header">
			<div class="fk-header-main">
				<div class="fk-brand">
					<a href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>" class="fk-brand-link">
						<span class="fk-brand-mark">💬</span>
						<span class="fk-brand-text">
							<strong><?php echo esc_html( FK_Settings::get( 'title', __( '社区论坛', 'forumkit' ) ) ); ?></strong>
							<small><?php echo esc_html( FK_Settings::get( 'description', '' ) ); ?></small>
						</span>
					</a>
				</div>

				<div class="fk-header-actions">
					<form class="fk-search-mini" method="get" action="<?php echo esc_url( FK_Route::url( 'search' ) ); ?>">
						<input type="search" name="q" placeholder="<?php esc_attr_e( '搜索主题…', 'forumkit' ); ?>" value="<?php echo isset( $_GET['q'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : ''; ?>" />
						<button type="submit" aria-label="<?php esc_attr_e( '搜索', 'forumkit' ); ?>">🔍</button>
					</form>

					<nav class="fk-nav">
						<a href="<?php echo esc_url( FK_Route::url( 'index' ) ); ?>" class="fk-nav-link"><?php esc_html_e( '版块', 'forumkit' ); ?></a>
						<a href="<?php echo esc_url( FK_Route::url( 'members' ) ); ?>" class="fk-nav-link"><?php esc_html_e( '会员', 'forumkit' ); ?></a>
						<?php if ( is_user_logged_in() ) : ?>
							<a href="<?php echo esc_url( FK_Route::url( 'following' ) ); ?>" class="fk-nav-link"><?php esc_html_e( '我的关注', 'forumkit' ); ?></a>
							<a href="<?php echo esc_url( FK_Route::url( 'new' ) ); ?>" class="fk-btn fk-btn-primary"><?php esc_html_e( '发新帖', 'forumkit' ); ?></a>
						<?php else : ?>
							<a href="<?php echo esc_url( wp_login_url( FK_Route::url( 'index' ) ) ); ?>" class="fk-btn fk-btn-primary"><?php esc_html_e( '登录', 'forumkit' ); ?></a>
						<?php endif; ?>
					</nav>
				</div>
			</div>

			<?php if ( $fk_error ) : ?>
				<div class="fk-alert fk-alert-error">⚠️ <?php echo esc_html( $fk_error ); ?></div>
			<?php endif; ?>
		</header>

		<main class="fk-main">
			<?php FK_View::render(); ?>
		</main>

		<footer class="fk-footer">
			<p>
				<?php
				printf(
					/* translators: %s: 站点名 */
					esc_html__( '由 %s 强力驱动 · ForumKit 论坛插件', 'forumkit' ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
		</footer>
	</div>
</div>
<?php
get_footer();
