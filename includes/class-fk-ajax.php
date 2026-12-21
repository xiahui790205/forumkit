<?php
/**
 * AJAX 接口。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * AJAX 处理。
 */
class FK_Ajax {

	/**
	 * 初始化。
	 */
	public static function init() {
		$actions = array(
			'fk_create_reply',
			'fk_edit_post',
			'fk_delete_post',
			'fk_toggle_like',
			'fk_toggle_follow',
			'fk_load_posts',
		);

		foreach ( $actions as $action ) {
			add_action( 'wp_ajax_' . $action, array( __CLASS__, str_replace( 'fk_', 'handle_', $action ) ) );
			add_action( 'wp_ajax_nopriv_' . $action, array( __CLASS__, str_replace( 'fk_', 'handle_', $action ) ) );
		}
	}

	/**
	 * 通用校验：nonce + 登录。
	 *
	 * @return void
	 */
	private static function guard() {
		check_ajax_referer( 'forumkit_ajax', 'nonce' );

		if ( ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( '请先登录后再操作。', 'forumkit' ) ), 401 );
		}
	}

	/**
	 * 发布回复。
	 */
	public static function handle_create_reply() {
		self::guard();

		$topic_id  = isset( $_POST['topic_id'] ) ? (int) $_POST['topic_id'] : 0;
		$parent_id = isset( $_POST['parent_id'] ) ? (int) $_POST['parent_id'] : 0;
		$content   = isset( $_POST['content'] ) ? wp_unslash( $_POST['content'] ) : '';

		$topic = FK_Topic::get( $topic_id );
		if ( ! $topic ) {
			wp_send_json_error( array( 'message' => __( '主题不存在。', 'forumkit' ) ) );
		}

		if ( $topic->is_closed && ! FK_User::can_moderate() ) {
			wp_send_json_error( array( 'message' => __( '该主题已锁定。', 'forumkit' ) ) );
		}

		$content = FK_Format::prepare_content( $content );
		if ( '' === trim( $content ) ) {
			wp_send_json_error( array( 'message' => __( '回复内容不能为空。', 'forumkit' ) ) );
		}

		$post_id = FK_Post::insert(
			array(
				'topic_id' => $topic_id,
				'forum_id' => (int) $topic->forum_id,
				'user_id'  => get_current_user_id(),
				'parent_id'=> $parent_id,
				'content'  => $content,
			)
		);

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => __( '回复失败，请稍后再试。', 'forumkit' ) ) );
		}

		FK_Notify::notify_reply( $topic, $post_id, get_current_user_id() );

		$post = FK_Post::get( $post_id );

		wp_send_json_success(
			array(
				'message' => __( '回复成功！', 'forumkit' ),
				'post'    => self::render_post( $post, $topic ),
				'count'   => (int) $topic->reply_count + 1,
			)
		);
	}

	/**
	 * 编辑帖子。
	 */
	public static function handle_edit_post() {
		self::guard();

		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		$content = isset( $_POST['content'] ) ? wp_unslash( $_POST['content'] ) : '';

		if ( ! FK_User::can_edit_post( $post_id ) ) {
			wp_send_json_error( array( 'message' => __( '无权限编辑。', 'forumkit' ) ) );
		}

		$content = FK_Format::prepare_content( $content );
		if ( '' === trim( $content ) ) {
			wp_send_json_error( array( 'message' => __( '内容不能为空。', 'forumkit' ) ) );
		}

		FK_Post::update( $post_id, array( 'content' => $content ) );

		$post = FK_Post::get( $post_id );
		$topic = $post ? FK_Topic::get( $post->topic_id ) : null;

		wp_send_json_success(
			array(
				'message' => __( '已保存修改。', 'forumkit' ),
				'html'    => FK_Format::render( $post->content ),
			)
		);
	}

	/**
	 * 删除帖子。
	 */
	public static function handle_delete_post() {
		self::guard();

		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;

		if ( ! FK_User::can_edit_post( $post_id ) ) {
			wp_send_json_error( array( 'message' => __( '无权限删除。', 'forumkit' ) ) );
		}

		FK_Post::delete( $post_id );

		wp_send_json_success( array( 'message' => __( '已删除。', 'forumkit' ) ) );
	}

	/**
	 * 点赞切换。
	 */
	public static function handle_toggle_like() {
		self::guard();

		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		$post    = FK_Post::get( $post_id );

		if ( ! $post ) {
			wp_send_json_error( array( 'message' => __( '内容不存在。', 'forumkit' ) ) );
		}

		$result = FK_Post::toggle_like( $post_id, get_current_user_id() );

		wp_send_json_success(
			array(
				'liked' => $result['liked'],
				'count' => $result['count'],
			)
		);
	}

	/**
	 * 关注切换。
	 */
	public static function handle_toggle_follow() {
		self::guard();

		$topic_id = isset( $_POST['topic_id'] ) ? (int) $_POST['topic_id'] : 0;
		$topic    = FK_Topic::get( $topic_id );

		if ( ! $topic ) {
			wp_send_json_error( array( 'message' => __( '主题不存在。', 'forumkit' ) ) );
		}

		$result = FK_Notify::toggle_follow( $topic_id, get_current_user_id() );

		wp_send_json_success(
			array(
				'following' => $result['following'],
				'message'   => $result['following'] ? __( '已关注该主题。', 'forumkit' ) : __( '已取消关注。', 'forumkit' ),
			)
		);
	}

	/**
	 * 加载更多回复（懒加载）。
	 */
	public static function handle_load_posts() {
		$topic_id = isset( $_POST['topic_id'] ) ? (int) $_POST['topic_id'] : 0;
		$page     = isset( $_POST['page'] ) ? max( 1, (int) $_POST['page'] ) : 1;

		$topic = FK_Topic::get( $topic_id );
		if ( ! $topic ) {
			wp_send_json_error( array( 'message' => __( '主题不存在。', 'forumkit' ) ) );
		}

		$per_page = (int) FK_Settings::get( 'posts_per_page', 20 );
		$posts    = FK_Post::query(
			array(
				'topic_id'     => $topic_id,
				'exclude_first'=> 1,
				'paged'        => $page,
				'per_page'     => $per_page,
			)
		);

		$html = '';
		foreach ( $posts as $post ) {
			$html .= self::render_post( $post, $topic );
		}

		wp_send_json_success(
			array(
				'html'    => $html,
				'hasMore' => ( $page * $per_page ) < (int) $topic->reply_count,
			)
		);
	}

	/**
	 * 渲染单个帖子 HTML。
	 *
	 * @param object $post  帖子。
	 * @param object $topic 主题。
	 * @return string
	 */
	public static function render_post( $post, $topic = null ) {
		if ( ! $post ) {
			return '';
		}

		// 模板内部使用 $fk_post / $topic 变量名。
		$fk_post = $post;

		ob_start();
		include FORUMKIT_PATH . 'templates/parts/post.php';
		return ob_get_clean();
	}
}
