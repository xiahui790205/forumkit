<?php
/**
 * 页面渲染调度。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 视图控制器：根据路由渲染对应模板。
 */
class FK_View {

	/**
	 * 渲染当前论坛页面。
	 */
	public static function render() {
		$context = FK_Route::context();
		if ( ! $context ) {
			return;
		}

		switch ( $context['route'] ) {
			case 'board':
				self::render_board( $context );
				break;
			case 'topic':
				self::render_topic( $context );
				break;
			case 'new':
				self::render_new( $context );
				break;
			case 'members':
				self::render_members( $context );
				break;
			case 'member':
				self::render_member( $context );
				break;
			case 'search':
				self::render_search( $context );
				break;
			case 'following':
				self::render_following( $context );
				break;
			case 'settings':
				self::render_settings( $context );
				break;
			case 'index':
			default:
				self::render_index( $context );
				break;
		}
	}

	/**
	 * 论坛首页。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_index( $context ) {
		$boards = FK_Forum::all( array( 'orderby' => 'position' ) );

		$recent_topics = array();
		if ( FK_Settings::get( 'show_recent' ) ) {
			$recent_topics = FK_Topic::query(
				array(
					'per_page' => 10,
					'orderby'  => 'last_post_time',
					'order'    => 'DESC',
				)
			);
		}

		$stats = array(
			'topics'    => FK_Topic::count(),
			'posts'     => FK_Post::count(),
			'members'   => FK_User::member_count(),
			'boards'    => count( $boards ),
		);

		include FORUMKIT_PATH . 'templates/forum-index.php';
	}

	/**
	 * 版块页面。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_board( $context ) {
		$board = FK_Forum::get_by_slug( $context['board'] );

		if ( ! $board ) {
			self::render_404();
			return;
		}

		$per_page = (int) FK_Settings::get( 'topics_per_page', 20 );
		$page     = $context['page'];

		$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'last_post_time';
		if ( ! in_array( $orderby, array( 'last_post_time', 'created_at', 'reply_count', 'view_count', 'title' ), true ) ) {
			$orderby = 'last_post_time';
		}

		$topics = FK_Topic::query(
			array(
				'forum_id' => $board->id,
				'paged'    => $page,
				'per_page' => $per_page,
				'orderby'  => $orderby,
			)
		);

		$total    = FK_Topic::count( array( 'forum_id' => $board->id ) );
		$max_page = max( 1, (int) ceil( $total / $per_page ) );
		$page     = $context['page'];

		include FORUMKIT_PATH . 'templates/forum-board.php';
	}

	/**
	 * 主题页面。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_topic( $context ) {
		$topic = FK_Topic::get_by_slug( $context['topic'] );

		if ( ! $topic || 'publish' !== $topic->status ) {
			self::render_404();
			return;
		}

		FK_Topic::increment_views( $topic->id );

		$board = FK_Forum::get( $topic->forum_id );
		$per_page = (int) FK_Settings::get( 'posts_per_page', 20 );
		$page     = $context['page'];

		// 首帖单独渲染，回复单独分页。
		$first_post = FK_Post::get( FK_Post::first_post_id( $topic->id ) );

		$posts = FK_Post::query(
			array(
				'topic_id'     => $topic->id,
				'exclude_first'=> 1,
				'paged'        => $page,
				'per_page'     => $per_page,
			)
		);

		$total    = max( 0, (int) $topic->reply_count );
		$max_page = max( 1, (int) ceil( $total / $per_page ) );
		$page     = $context['page'];

		$is_following = FK_Notify::is_following( $topic->id, get_current_user_id() );

		include FORUMKIT_PATH . 'templates/forum-topic.php';
	}

	/**
	 * 发表新主题。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_new( $context ) {
		$boards = FK_Forum::all();
		$preselect = isset( $_GET['board'] ) ? sanitize_text_field( wp_unslash( $_GET['board'] ) ) : '';

		include FORUMKIT_PATH . 'templates/forum-new.php';
	}

	/**
	 * 会员列表。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_members( $context ) {
		$per_page = 20;
		$page     = $context['page'];
		$members  = FK_User::members( $page, $per_page );
		$total    = FK_User::member_count();
		$max_page = max( 1, (int) ceil( $total / $per_page ) );

		include FORUMKIT_PATH . 'templates/forum-members.php';
	}

	/**
	 * 会员主页。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_member( $context ) {
		$user = get_user_by( 'slug', $context['user'] );

		if ( ! $user ) {
			self::render_404();
			return;
		}

		$stats         = FK_User::stats( $user->ID );
		$recent_topics = FK_User::recent_topics( $user->ID, 5 );
		$recent_posts  = FK_User::recent_posts( $user->ID, 5 );

		include FORUMKIT_PATH . 'templates/forum-member.php';
	}

	/**
	 * 搜索结果。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_search( $context ) {
		$keyword = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
		$topics  = array();
		$posts   = array();

		if ( '' !== $keyword ) {
			$topics = FK_Topic::query(
				array(
					'search'   => $keyword,
					'per_page' => 20,
					'orderby'  => 'last_post_time',
				)
			);
			$posts = FK_Post::search( $keyword, 20 );
		}

		include FORUMKIT_PATH . 'templates/forum-search.php';
	}

	/**
	 * 我的关注。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_following( $context ) {
		$topics = array();

		if ( is_user_logged_in() ) {
			$ids = FK_Notify::get_followed_topic_ids( get_current_user_id() );

			if ( $ids ) {
				$topics = FK_Topic::query(
					array(
						'per_page' => 30,
						'orderby'  => 'last_post_time',
					)
				);

				$topics = array_values(
					array_filter(
						$topics,
						static function ( $topic ) use ( $ids ) {
							return in_array( (int) $topic->id, array_map( 'intval', $ids ), true );
						}
					)
				);
			}
		}

		include FORUMKIT_PATH . 'templates/forum-following.php';
	}

	/**
	 * 个人设置。
	 *
	 * @param array $context 上下文。
	 */
	private static function render_settings( $context ) {
		if ( ! is_user_logged_in() ) {
			wp_safe_redirect( wp_login_url( FK_Route::url( 'settings' ) ) );
			exit;
		}

		$saved       = isset( $_GET['fk_saved'] ) ? sanitize_text_field( wp_unslash( $_GET['fk_saved'] ) ) : '';
		$notifications = FK_Notify::get_notifications( get_current_user_id(), 30 );

		include FORUMKIT_PATH . 'templates/forum-settings.php';
	}

	/**
	 * 404 页面。
	 */
	public static function render_404() {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		include FORUMKIT_PATH . 'templates/forum-404.php';
	}
}
