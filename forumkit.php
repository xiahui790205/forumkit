<?php
/**
 * Plugin Name: ForumKit - WordPress 论坛
 * Plugin URI:  https://xiahui790205.github.io/forumkit
 * Description: 为 WordPress 提供一套轻量、高性能的社区论坛：版块、主题、嵌套回复、点赞、关注通知、全站搜索、内容审核与后台管理面板，开箱即用无需外部服务。
 * Version:     1.0.0
 * Author:      ForumKit
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: forumkit
 * Requires PHP: 7.4
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

define( 'FORUMKIT_VERSION', '1.0.0' );
define( 'FORUMKIT_FILE', __FILE__ );
define( 'FORUMKIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORUMKIT_URL', plugin_dir_url( __FILE__ ) );

require_once FORUMKIT_PATH . 'includes/class-fk-settings.php';
require_once FORUMKIT_PATH . 'includes/class-fk-schema.php';
require_once FORUMKIT_PATH . 'includes/class-fk-forum.php';
require_once FORUMKIT_PATH . 'includes/class-fk-topic.php';
require_once FORUMKIT_PATH . 'includes/class-fk-post.php';
require_once FORUMKIT_PATH . 'includes/class-fk-user.php';
require_once FORUMKIT_PATH . 'includes/class-fk-auth.php';
require_once FORUMKIT_PATH . 'includes/class-fk-route.php';
require_once FORUMKIT_PATH . 'includes/class-fk-markdown.php';
require_once FORUMKIT_PATH . 'includes/class-fk-format.php';
require_once FORUMKIT_PATH . 'includes/class-fk-notify.php';
require_once FORUMKIT_PATH . 'includes/class-fk-form.php';
require_once FORUMKIT_PATH . 'includes/class-fk-view.php';
require_once FORUMKIT_PATH . 'includes/class-fk-ajax.php';
require_once FORUMKIT_PATH . 'includes/class-fk-admin.php';
require_once FORUMKIT_PATH . 'includes/class-fk-reset.php';
require_once FORUMKIT_PATH . 'includes/class-fk-widget.php';

register_activation_hook( __FILE__, 'forumkit_activate' );
register_deactivation_hook( __FILE__, 'forumkit_deactivate' );

/**
 * 插件启用：建表、分配权限、写入种子数据、刷新伪静态规则。
 */
function forumkit_activate() {
	FK_Schema::install();
	FK_Admin::add_capabilities();
	FK_Schema::seed();
	FK_Route::flush();
	update_option( 'forumkit_version', FORUMKIT_VERSION );
}

/**
 * 插件停用：清理伪静态规则（数据保留，重新启用即可恢复）。
 */
function forumkit_deactivate() {
	FK_Route::flush();
}

/**
 * 插件初始化。
 */
function forumkit_init() {
	load_plugin_textdomain( 'forumkit', false, dirname( plugin_basename( FORUMKIT_FILE ) ) . '/languages' );

	FK_Route::init();
	FK_Form::init();
	FK_Notify::init();
	FK_Ajax::init();
	FK_User::init();
	FK_Auth::init();
	FK_Admin::init();
	FK_Reset::init();

	if ( is_admin() ) {
		FK_Schema::maybe_upgrade();
	}
}
add_action( 'plugins_loaded', 'forumkit_init' );

/**
 * 前台资源加载。
 */
function forumkit_enqueue_assets() {
	if ( ! FK_Route::is_forum() ) {
		return;
	}

	wp_enqueue_style( 'forumkit', FORUMKIT_URL . 'assets/css/forumkit.css', array(), FORUMKIT_VERSION );
	wp_enqueue_script( 'forumkit', FORUMKIT_URL . 'assets/js/forumkit.js', array(), FORUMKIT_VERSION, true );

	wp_localize_script(
		'forumkit',
		'forumkit',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'forumkit_ajax' ),
			'i18n'    => array(
				'like'          => __( '赞', 'forumkit' ),
				'unlike'        => __( '取消赞', 'forumkit' ),
				'needLogin'     => __( '请先登录后再操作', 'forumkit' ),
				'confirmDelete' => __( '确定要删除吗？此操作不可撤销。', 'forumkit' ),
				'error'         => __( '操作失败，请稍后再试', 'forumkit' ),
				'posting'       => __( '发送中…', 'forumkit' ),
				'replyTo'       => __( '回复', 'forumkit' ),
				'quote'         => __( '引用', 'forumkit' ),
				'copyLink'      => __( '复制链接', 'forumkit' ),
				'copied'        => __( '已复制', 'forumkit' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'forumkit_enqueue_assets' );

/**
 * 主题编辑器里也允许插入论坛短代码提示。
 */
function forumkit_register_shortcode() {
	add_shortcode( 'forumkit', 'forumkit_shortcode' );
}
add_action( 'init', 'forumkit_register_shortcode' );

/**
 * [forumkit] 短代码：把论坛首页嵌入任意页面。
 *
 * @return string
 */
function forumkit_shortcode() {
	ob_start();
	include FORUMKIT_PATH . 'templates/forum-home.php';
	return ob_get_clean();
}

/**
 * 侧边栏小工具。
 */
function forumkit_register_widget() {
	register_widget( 'FK_Widget_Boards' );
}
add_action( 'widgets_init', 'forumkit_register_widget' );
