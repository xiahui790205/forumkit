<?php
/**
 * 路由与 URL 生成。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 论坛路由。
 *
 * URL 结构：
 *   /forum/                    论坛首页（版块列表）
 *   /forum/board/{slug}/       版块主题列表
 *   /forum/topic/{slug}/       主题详情
 *   /forum/topic/{slug}/page/2 第 2 页
 *   /forum/new/                发表新主题
 *   /forum/member/             会员列表
 *   /forum/member/{login}/     会员主页
 *   /forum/search/             搜索
 *   /forum/following/          我的关注
 */
class FK_Route {

	const QUERY_VAR = 'fk_route';

	/**
	 * 当前路由上下文。
	 *
	 * @var array|null
	 */
	private static $context = null;

	/**
	 * 初始化：注册 query var 与伪静态规则。
	 */
	public static function init() {
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'init', array( __CLASS__, 'add_rewrites' ) );
		add_filter( 'template_include', array( __CLASS__, 'template_include' ) );
		add_action( 'template_redirect', array( __CLASS__, 'handle_redirects' ), 5 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_filter( 'document_title_parts', array( __CLASS__, 'title_parts' ) );
	}

	/**
	 * 注册 query vars。
	 *
	 * @param array $vars 现有变量。
	 * @return array
	 */
	public static function query_vars( $vars ) {
		$vars[] = self::QUERY_VAR;
		$vars[] = 'fk_board';
		$vars[] = 'fk_topic';
		$vars[] = 'fk_page';
		$vars[] = 'fk_user';
		$vars[] = 'fk_action';
		return $vars;
	}

	/**
	 * 添加伪静态规则。
	 */
	public static function add_rewrites() {
		$base = self::base();

		add_rewrite_rule( "^{$base}/?$", 'index.php?' . self::QUERY_VAR . '=index', 'top' );
		add_rewrite_rule( "^{$base}/board/([^/]+)/page/?([0-9]{1,})/?$", 'index.php?' . self::QUERY_VAR . '=board&fk_board=$matches[1]&fk_page=$matches[2]', 'top' );
		add_rewrite_rule( "^{$base}/board/([^/]+)/?$", 'index.php?' . self::QUERY_VAR . '=board&fk_board=$matches[1]', 'top' );
		add_rewrite_rule( "^{$base}/topic/([^/]+)/page/?([0-9]{1,})/?$", 'index.php?' . self::QUERY_VAR . '=topic&fk_topic=$matches[1]&fk_page=$matches[2]', 'top' );
		add_rewrite_rule( "^{$base}/topic/([^/]+)/?$", 'index.php?' . self::QUERY_VAR . '=topic&fk_topic=$matches[1]', 'top' );
		add_rewrite_rule( "^{$base}/new/?$", 'index.php?' . self::QUERY_VAR . '=new', 'top' );
		add_rewrite_rule( "^{$base}/member/page/?([0-9]{1,})/?$", 'index.php?' . self::QUERY_VAR . '=members&fk_page=$matches[1]', 'top' );
		add_rewrite_rule( "^{$base}/member/([^/]+)/?$", 'index.php?' . self::QUERY_VAR . '=member&fk_user=$matches[1]', 'top' );
		add_rewrite_rule( "^{$base}/member/?$", 'index.php?' . self::QUERY_VAR . '=members', 'top' );
		add_rewrite_rule( "^{$base}/search/?$", 'index.php?' . self::QUERY_VAR . '=search', 'top' );
		add_rewrite_rule( "^{$base}/following/?$", 'index.php?' . self::QUERY_VAR . '=following', 'top' );
		add_rewrite_rule( "^{$base}/settings/?$", 'index.php?' . self::QUERY_VAR . '=settings', 'top' );
	}

	/**
	 * 刷新伪静态规则。
	 */
	public static function flush() {
		self::add_rewrites();
		flush_rewrite_rules();
	}

	/**
	 * 获取基础 slug。
	 *
	 * @return string
	 */
	public static function base() {
		return FK_Settings::get( 'base_slug', 'forum' );
	}

	/**
	 * 判断当前是否在论坛页面。
	 *
	 * @return bool
	 */
	public static function is_forum() {
		return null !== self::context();
	}

	/**
	 * 解析当前路由上下文。
	 *
	 * @return array|null
	 */
	public static function context() {
		if ( null !== self::$context ) {
			return self::$context;
		}

		$route = get_query_var( self::QUERY_VAR );
		if ( ! $route ) {
			return null;
		}

		self::$context = array(
			'route'  => sanitize_key( $route ),
			'board'  => get_query_var( 'fk_board' ),
			'topic'  => get_query_var( 'fk_topic' ),
			'user'   => get_query_var( 'fk_user' ),
			'page'   => max( 1, (int) get_query_var( 'fk_page' ) ),
		);

		return self::$context;
	}

	/**
	 * 替换模板。
	 *
	 * @param string $template 原模板。
	 * @return string
	 */
	public static function template_include( $template ) {
		$context = self::context();
		if ( ! $context ) {
			return $template;
		}

		$file = FORUMKIT_PATH . 'templates/forum-page.php';
		if ( file_exists( $file ) ) {
			return $file;
		}

		return $template;
	}

	/**
	 * 处理重定向（例如未登录用户访问发表页）。
	 */
	public static function handle_redirects() {
		$context = self::context();
		if ( ! $context ) {
			return;
		}

		if ( 'new' === $context['route'] && ! is_user_logged_in() ) {
			wp_safe_redirect( wp_login_url( self::url( 'new' ) ) );
			exit;
		}
	}

	/**
	 * 添加 body class。
	 *
	 * @param array $classes 现有类名。
	 * @return array
	 */
	public static function body_class( $classes ) {
		$context = self::context();
		if ( $context ) {
			$classes[] = 'fk-forum-page';
			$classes[] = 'fk-route-' . $context['route'];
		}
		return $classes;
	}

	/**
	 * 设置页面标题。
	 *
	 * @param array $parts 标题片段。
	 * @return array
	 */
	public static function title_parts( $parts ) {
		$context = self::context();
		if ( ! $context ) {
			return $parts;
		}

		$title = FK_Settings::get( 'title', '社区论坛' );

		if ( 'topic' === $context['route'] ) {
			$topic = FK_Topic::get_by_slug( $context['topic'] );
			if ( $topic ) {
				$parts['title'] = $topic->title . ' - ' . $title;
				return $parts;
			}
		}

		if ( 'board' === $context['route'] ) {
			$board = FK_Forum::get_by_slug( $context['board'] );
			if ( $board ) {
				$parts['title'] = $board->name . ' - ' . $title;
				return $parts;
			}
		}

		$parts['title'] = $title;
		return $parts;
	}

	/* ---------------------------------------------------------------------
	 * URL 生成
	 * ------------------------------------------------------------------ */

	/**
	 * 生成论坛 URL。
	 *
	 * @param string $type  类型：index|board|topic|new|members|member|search|following|settings。
	 * @param mixed  $arg  附加参数（slug / user_login）。
	 * @param array  $args 额外 query 参数。
	 * @return string
	 */
	public static function url( $type, $arg = '', $args = array() ) {
		$base = self::base();

		switch ( $type ) {
			case 'board':
				$path = $base . '/board/' . $arg . '/';
				break;
			case 'topic':
				$path = $base . '/topic/' . $arg . '/';
				break;
			case 'new':
				$path = $base . '/new/';
				break;
			case 'members':
				$path = $base . '/member/';
				break;
			case 'member':
				$path = $base . '/member/' . $arg . '/';
				break;
			case 'search':
				$path = $base . '/search/';
				break;
			case 'following':
				$path = $base . '/following/';
				break;
			case 'settings':
				$path = $base . '/settings/';
				break;
			default:
				$path = $base . '/';
				break;
		}

		$url = home_url( user_trailingslashit( $path ) );

		if ( ! empty( $args ) ) {
			$url = add_query_arg( $args, $url );
		}

		return $url;
	}

	/**
	 * 分页 URL。
	 *
	 * @param int $page 页码。
	 * @return string
	 */
	public static function page_url( $page ) {
		$context = self::context();
		if ( ! $context ) {
			return '';
		}

		if ( 'topic' === $context['route'] ) {
			return user_trailingslashit( home_url( self::base() . '/topic/' . rawurlencode( $context['topic'] ) . '/page/' . max( 1, (int) $page ) . '/' ) );
		}

		if ( 'board' === $context['route'] ) {
			return user_trailingslashit( home_url( self::base() . '/board/' . rawurlencode( $context['board'] ) . '/page/' . max( 1, (int) $page ) . '/' ) );
		}

		if ( 'members' === $context['route'] ) {
			return user_trailingslashit( home_url( self::base() . '/member/page/' . max( 1, (int) $page ) . '/' ) );
		}

		return self::url( 'index', '', array( 'paged' => max( 1, (int) $page ) ) );
	}

	/**
	 * 主题 URL。
	 *
	 * @param object $topic 主题对象。
	 * @return string
	 */
	public static function topic_url( $topic ) {
		return self::url( 'topic', rawurlencode( $topic->slug ) );
	}

	/**
	 * 版块 URL。
	 *
	 * @param object $board 版块对象。
	 * @return string
	 */
	public static function board_url( $board ) {
		return self::url( 'board', rawurlencode( $board->slug ) );
	}

	/**
	 * 用户 URL。
	 *
	 * @param int $user_id 用户 ID。
	 * @return string
	 */
	public static function user_url( $user_id ) {
		$user = get_userdata( $user_id );
		if ( ! $user ) {
			return self::url( 'members' );
		}
		return self::url( 'member', $user->user_nicename );
	}
}
