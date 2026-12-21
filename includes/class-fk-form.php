<?php
/**
 * 表单处理（非 AJAX 回退 + 逻辑入口）。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 表单提交处理。
 */
class FK_Form {

	/**
	 * 初始化：注册表单提交钩子。
	 */
	public static function init() {
		add_action( 'admin_post_fk_create_topic', array( __CLASS__, 'handle_create_topic' ) );
		add_action( 'admin_post_nopriv_fk_create_topic', array( __CLASS__, 'handle_create_topic' ) );
		add_action( 'admin_post_fk_create_reply', array( __CLASS__, 'handle_create_reply' ) );
		add_action( 'admin_post_nopriv_fk_create_reply', array( __CLASS__, 'handle_create_reply' ) );
		add_action( 'admin_post_fk_edit_post', array( __CLASS__, 'handle_edit_post' ) );
		add_action( 'admin_post_nopriv_fk_edit_post', array( __CLASS__, 'handle_edit_post' ) );
		add_action( 'admin_post_fk_delete_post', array( __CLASS__, 'handle_delete_post' ) );
		add_action( 'admin_post_nopriv_fk_delete_post', array( __CLASS__, 'handle_delete_post' ) );
	}

	/**
	 * 校验登录要求。
	 *
	 * @return bool
	 */
	private static function require_login() {
		if ( is_user_logged_in() ) {
			return true;
		}

		$redirect = wp_get_referer();
		if ( ! $redirect ) {
			$redirect = FK_Route::url( 'index' );
		}

		wp_safe_redirect( wp_login_url( $redirect ) );
		exit;
	}

	/**
	 * 校验 nonce。
	 *
	 * @return void
	 */
	private static function verify_nonce() {
		$nonce = isset( $_POST['fk_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'forumkit_form' ) ) {
			wp_die( esc_html__( '安全校验失败，请返回重试。', 'forumkit' ), 403 );
		}
	}

	/**
	 * 创建主题。
	 */
	public static function handle_create_topic() {
		self::require_login();
		self::verify_nonce();

		$forum_id = isset( $_POST['forum_id'] ) ? (int) $_POST['forum_id'] : 0;
		$title    = isset( $_POST['topic_title'] ) ? sanitize_text_field( wp_unslash( $_POST['topic_title'] ) ) : '';
		$content  = isset( $_POST['topic_content'] ) ? wp_unslash( $_POST['topic_content'] ) : '';

		$board = FK_Forum::get( $forum_id );
		if ( ! $board ) {
			self::fail( __( '版块不存在。', 'forumkit' ) );
		}

		$min = (int) FK_Settings::get( 'min_title_length', 4 );
		if ( mb_strlen( $title ) < $min ) {
			self::fail( sprintf( __( '标题至少需要 %d 个字符。', 'forumkit' ), $min ) );
		}

		$content = FK_Format::prepare_content( $content );
		if ( '' === trim( $content ) ) {
			self::fail( __( '请填写正文内容。', 'forumkit' ) );
		}

		$topic_id = FK_Topic::insert(
			array(
				'forum_id' => $forum_id,
				'user_id'  => get_current_user_id(),
				'title'    => $title,
				'content'  => $content,
			)
		);

		if ( ! $topic_id ) {
			self::fail( __( '发表失败，请稍后再试。', 'forumkit' ) );
		}

		$topic = FK_Topic::get( $topic_id );
		$first = FK_Post::get( FK_Post::first_post_id( $topic_id ) );
		wp_safe_redirect( FK_Route::topic_url( $topic ) . '#post-' . ( $first ? $first->id : $topic_id ) );
		exit;
	}

	/**
	 * 创建回复。
	 */
	public static function handle_create_reply() {
		self::require_login();
		self::verify_nonce();

		$topic_id  = isset( $_POST['topic_id'] ) ? (int) $_POST['topic_id'] : 0;
		$parent_id = isset( $_POST['parent_id'] ) ? (int) $_POST['parent_id'] : 0;
		$content   = isset( $_POST['reply_content'] ) ? wp_unslash( $_POST['reply_content'] ) : '';

		$topic = FK_Topic::get( $topic_id );
		if ( ! $topic ) {
			self::fail( __( '主题不存在。', 'forumkit' ) );
		}

		if ( $topic->is_closed && ! FK_User::can_moderate() ) {
			self::fail( __( '该主题已锁定，无法回复。', 'forumkit' ) );
		}

		$content = FK_Format::prepare_content( $content );
		if ( '' === trim( $content ) ) {
			self::fail( __( '回复内容不能为空。', 'forumkit' ) );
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
			self::fail( __( '回复失败，请稍后再试。', 'forumkit' ) );
		}

		FK_Notify::notify_reply( $topic, $post_id, get_current_user_id() );

		wp_safe_redirect( FK_Route::topic_url( $topic ) . '#post-' . $post_id );
		exit;
	}

	/**
	 * 编辑帖子。
	 */
	public static function handle_edit_post() {
		self::require_login();
		self::verify_nonce();

		$post_id  = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		$content  = isset( $_POST['edit_content'] ) ? wp_unslash( $_POST['edit_content'] ) : '';

		if ( ! FK_User::can_edit_post( $post_id ) ) {
			self::fail( __( '你没有权限编辑该内容。', 'forumkit' ) );
		}

		$content = FK_Format::prepare_content( $content );
		if ( '' === trim( $content ) ) {
			self::fail( __( '内容不能为空。', 'forumkit' ) );
		}

		FK_Post::update( $post_id, array( 'content' => $content ) );

		$post = FK_Post::get( $post_id );
		if ( $post ) {
			$topic = FK_Topic::get( $post->topic_id );
			if ( $topic ) {
				wp_safe_redirect( FK_Route::topic_url( $topic ) . '#post-' . $post_id );
				exit;
			}
		}

		wp_safe_redirect( FK_Route::url( 'index' ) );
		exit;
	}

	/**
	 * 删除帖子。
	 */
	public static function handle_delete_post() {
		self::require_login();
		self::verify_nonce();

		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		if ( ! FK_User::can_edit_post( $post_id ) ) {
			self::fail( __( '你没有权限删除该内容。', 'forumkit' ) );
		}

		$post = FK_Post::get( $post_id );
		if ( ! $post ) {
			wp_safe_redirect( FK_Route::url( 'index' ) );
			exit;
		}

		FK_Post::delete( $post_id );

		$topic = FK_Topic::get( $post->topic_id );
		if ( $topic ) {
			wp_safe_redirect( FK_Route::topic_url( $topic ) );
			exit;
		}

		wp_safe_redirect( FK_Route::url( 'index' ) );
		exit;
	}

	/**
	 * 失败处理：跳转回来源并带错误信息。
	 *
	 * @param string $message 错误信息。
	 */
	private static function fail( $message ) {
		$redirect = wp_get_referer();
		if ( ! $redirect ) {
			$redirect = FK_Route::url( 'index' );
		}

		wp_safe_redirect( add_query_arg( 'fk_error', rawurlencode( $message ), $redirect ) );
		exit;
	}
}
