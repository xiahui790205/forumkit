<?php
/**
 * 后台管理面板。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 管理界面。
 */
class FK_Admin {

	const MENU_SLUG = 'forumkit';

	/**
	 * 初始化。
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle_settings_save' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle_board_actions' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle_topic_actions' ) );
		add_action( 'admin_post_fk_admin_board', array( __CLASS__, 'handle_board_actions' ) );
		add_action( 'admin_post_fk_admin_topic', array( __CLASS__, 'handle_topic_actions' ) );
		add_action( 'admin_post_fk_admin_settings', array( __CLASS__, 'handle_settings_save' ) );
	}

	/**
	 * 注册菜单。
	 */
	public static function menu() {
		add_menu_page(
			__( '论坛管理', 'forumkit' ),
			__( '论坛', 'forumkit' ),
			'read',
			self::MENU_SLUG,
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-forum',
			26
		);

		add_submenu_page( self::MENU_SLUG, __( '概览', 'forumkit' ), __( '概览', 'forumkit' ), 'read', self::MENU_SLUG, array( __CLASS__, 'render_dashboard' ) );
		add_submenu_page( self::MENU_SLUG, __( '版块管理', 'forumkit' ), __( '版块管理', 'forumkit' ), self::CAP, 'forumkit-boards', array( __CLASS__, 'render_boards' ) );
		add_submenu_page( self::MENU_SLUG, __( '主题管理', 'forumkit' ), __( '主题管理', 'forumkit' ), self::CAP, 'forumkit-topics', array( __CLASS__, 'render_topics' ) );
		add_submenu_page( self::MENU_SLUG, __( '论坛设置', 'forumkit' ), __( '设置', 'forumkit' ), 'manage_options', 'forumkit-settings', array( __CLASS__, 'render_settings' ) );
		add_submenu_page( self::MENU_SLUG, __( '重置论坛', 'forumkit' ), __( '重置论坛', 'forumkit' ), 'manage_options', 'forumkit-reset', array( __CLASS__, 'render_reset' ) );
	}

	/**
	 * 权限常量。
	 */
	const CAP = 'fk_moderate';

	/**
	 * 给角色分配权限。
	 */
	public static function add_capabilities() {
		$roles = array( 'administrator', 'editor' );

		foreach ( $roles as $role_name ) {
			$role = get_role( $role_name );
			if ( $role && ! $role->has_cap( self::CAP ) ) {
				$role->add_cap( self::CAP );
			}
		}
	}

	/**
	 * 概览页面。
	 */
	public static function render_dashboard() {
		$boards = FK_Forum::all();
		$stats  = array(
			'topics'  => FK_Topic::count(),
			'posts'   => FK_Post::count(),
			'members' => FK_User::member_count(),
		);

		$recent_topics = FK_Topic::query( array( 'per_page' => 10, 'orderby' => 'created_at', 'order' => 'DESC' ) );
		$recent_posts  = FK_Post::query( array( 'per_page' => 10, 'order' => 'DESC' ) );

		include FORUMKIT_PATH . 'admin/views/dashboard.php';
	}

	/**
	 * 版块管理页面。
	 */
	public static function render_boards() {
		$boards = FK_Forum::all();
		$edit   = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0;
		$editing = $edit ? FK_Forum::get( $edit ) : null;

		include FORUMKIT_PATH . 'admin/views/boards.php';
	}

	/**
	 * 主题管理页面。
	 */
	public static function render_topics() {
		$per_page = 20;
		$paged    = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1;
		$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'publish';

		$topics = FK_Topic::query(
			array(
				'search'   => $search,
				'status'   => $status,
				'paged'    => $paged,
				'per_page' => $per_page,
				'orderby'  => 'last_post_time',
			)
		);

		$total    = FK_Topic::count( array( 'search' => $search, 'status' => $status ) );
		$max_page = max( 1, (int) ceil( $total / $per_page ) );
		$boards   = FK_Forum::all();

		include FORUMKIT_PATH . 'admin/views/topics.php';
	}

	/**
	 * 设置页面。
	 */
	public static function render_settings() {
		$settings = FK_Settings::all();
		$saved    = isset( $_GET['fk_saved'] ) ? sanitize_text_field( wp_unslash( $_GET['fk_saved'] ) ) : '';

		include FORUMKIT_PATH . 'admin/views/settings.php';
	}

	/**
	 * 重置页面。
	 */
	public static function render_reset() {
		$stats = FK_Reset::stats();
		$done  = isset( $_GET['fk_reset_done'] ) ? sanitize_key( wp_unslash( $_GET['fk_reset_done'] ) ) : '';
		$error = isset( $_GET['fk_error'] ) ? sanitize_key( wp_unslash( $_GET['fk_error'] ) ) : '';

		include FORUMKIT_PATH . 'admin/views/reset.php';
	}

	/**
	 * 保存设置。
	 */
	public static function handle_settings_save() {
		if ( ! isset( $_POST['fk_admin_action'] ) || 'settings' !== $_POST['fk_admin_action'] ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( '权限不足。', 'forumkit' ) );
		}

		check_admin_referer( 'forumkit_admin', 'fk_admin_nonce' );

		FK_Settings::save(
			array(
				'base_slug'          => isset( $_POST['base_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['base_slug'] ) ) : '',
				'title'              => isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '',
				'description'        => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
				'topics_per_page'    => isset( $_POST['topics_per_page'] ) ? (int) $_POST['topics_per_page'] : 20,
				'posts_per_page'     => isset( $_POST['posts_per_page'] ) ? (int) $_POST['posts_per_page'] : 20,
				'require_login'      => isset( $_POST['require_login'] ) ? 1 : 0,
				'allow_registration' => isset( $_POST['allow_registration'] ) ? 1 : 0,
				'allow_html'         => isset( $_POST['allow_html'] ) ? 1 : 0,
				'notify_email'       => isset( $_POST['notify_email'] ) ? 1 : 0,
				'show_recent'        => isset( $_POST['show_recent'] ) ? 1 : 0,
				'min_title_length'   => isset( $_POST['min_title_length'] ) ? (int) $_POST['min_title_length'] : 4,
				'max_length'         => isset( $_POST['max_length'] ) ? (int) $_POST['max_length'] : 20000,
				'closed_text'        => isset( $_POST['closed_text'] ) ? sanitize_text_field( wp_unslash( $_POST['closed_text'] ) ) : '',
			)
		);

		FK_Route::flush();

		wp_safe_redirect( admin_url( 'admin.php?page=forumkit-settings&fk_saved=1' ) );
		exit;
	}

	/**
	 * 版块增删改。
	 */
	public static function handle_board_actions() {
		$action = '';

		if ( isset( $_POST['fk_admin_action'] ) ) {
			$action = sanitize_key( wp_unslash( $_POST['fk_admin_action'] ) );
		} elseif ( isset( $_GET['fk_action'] ) ) {
			$action = sanitize_key( wp_unslash( $_GET['fk_action'] ) );
		}

		if ( ! in_array( $action, array( 'board_save', 'board_delete' ), true ) ) {
			return;
		}

		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( '权限不足。', 'forumkit' ) );
		}

		if ( isset( $_POST['fk_admin_nonce'] ) ) {
			check_admin_referer( 'forumkit_admin', 'fk_admin_nonce' );
		} elseif ( isset( $_GET['_wpnonce'] ) ) {
			check_admin_referer( 'forumkit_admin' );
		}

		if ( 'board_save' === $action ) {
			$board_id = isset( $_POST['board_id'] ) ? (int) $_POST['board_id'] : 0;
			$data     = array(
				'name'        => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
				'slug'        => isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '',
				'description' => isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '',
				'icon'        => isset( $_POST['icon'] ) ? sanitize_text_field( wp_unslash( $_POST['icon'] ) ) : '',
				'position'    => isset( $_POST['position'] ) ? (int) $_POST['position'] : 0,
			);

			if ( $board_id ) {
				FK_Forum::update( $board_id, $data );
			} else {
				FK_Forum::insert( $data );
			}
		} elseif ( 'board_delete' === $action ) {
			$board_id = isset( $_GET['board_id'] ) ? (int) $_GET['board_id'] : 0;
			if ( $board_id ) {
				FK_Forum::delete( $board_id );
			}
		}

		wp_safe_redirect( admin_url( 'admin.php?page=forumkit-boards&fk_saved=1' ) );
		exit;
	}

	/**
	 * 主题管理操作。
	 */
	public static function handle_topic_actions() {
		$action = '';

		if ( isset( $_POST['fk_admin_action'] ) ) {
			$action = sanitize_key( wp_unslash( $_POST['fk_admin_action'] ) );
		} elseif ( isset( $_GET['fk_action'] ) ) {
			$action = sanitize_key( wp_unslash( $_GET['fk_action'] ) );
		}

		if ( ! in_array( $action, array( 'topic_sticky', 'topic_lock', 'topic_delete', 'topic_move', 'post_delete' ), true ) ) {
			return;
		}

		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( '权限不足。', 'forumkit' ) );
		}

		if ( isset( $_POST['fk_admin_nonce'] ) ) {
			check_admin_referer( 'forumkit_admin', 'fk_admin_nonce' );
		} elseif ( isset( $_GET['_wpnonce'] ) ) {
			check_admin_referer( 'forumkit_admin' );
		}

		$topic_id = isset( $_GET['topic_id'] ) ? (int) $_GET['topic_id'] : ( isset( $_POST['topic_id'] ) ? (int) $_POST['topic_id'] : 0 );
		$post_id  = isset( $_GET['post_id'] ) ? (int) $_GET['post_id'] : ( isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0 );

		switch ( $action ) {
			case 'topic_sticky':
				$topic = FK_Topic::get( $topic_id );
				if ( $topic ) {
					FK_Topic::update( $topic_id, array( 'is_sticky' => $topic->is_sticky ? 0 : 1 ) );
				}
				break;

			case 'topic_lock':
				$topic = FK_Topic::get( $topic_id );
				if ( $topic ) {
					FK_Topic::update( $topic_id, array( 'is_closed' => $topic->is_closed ? 0 : 1 ) );
				}
				break;

			case 'topic_delete':
				if ( $topic_id ) {
					FK_Topic::delete( $topic_id );
				}
				break;

			case 'topic_move':
				$forum_id = isset( $_POST['forum_id'] ) ? (int) $_POST['forum_id'] : ( isset( $_GET['forum_id'] ) ? (int) $_GET['forum_id'] : 0 );
				if ( $topic_id && $forum_id ) {
					FK_Topic::update( $topic_id, array( 'forum_id' => $forum_id ) );
					global $wpdb;
					$posts = FK_Schema::table( 'posts' );
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$wpdb->update( $posts, array( 'forum_id' => $forum_id ), array( 'topic_id' => $topic_id ) );
					FK_Forum::refresh_counters( $forum_id );
				}
				break;

			case 'post_delete':
				if ( $post_id ) {
					FK_Post::delete( $post_id );
				}
				break;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=forumkit-topics&fk_saved=1' ) );
		exit;
	}
}
