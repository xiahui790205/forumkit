<?php
/**
 * 注册 / 登录辅助。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 认证相关。
 */
class FK_Auth {

	/**
	 * 初始化。
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'handle_register' ) );
		add_action( 'wp_login_failed', array( __CLASS__, 'login_failed' ) );
	}

	/**
	 * 处理论坛内注册表单。
	 */
	public static function handle_register() {
		if ( ! isset( $_POST['fk_register'] ) ) {
			return;
		}

		if ( ! FK_Settings::get( 'allow_registration' ) ) {
			wp_die( esc_html__( '本站当前已关闭注册。', 'forumkit' ) );
		}

		check_admin_referer( 'forumkit_register', 'fk_register_nonce' );

		$login    = isset( $_POST['user_login'] ) ? sanitize_user( wp_unslash( $_POST['user_login'] ) ) : '';
		$email    = isset( $_POST['user_email'] ) ? sanitize_email( wp_unslash( $_POST['user_email'] ) ) : '';
		$password = isset( $_POST['user_pass'] ) ? wp_unslash( $_POST['user_pass'] ) : '';

		if ( '' === $login || ! is_email( $email ) || strlen( $password ) < 6 ) {
			self::redirect_error( __( '请填写完整信息，密码至少 6 位。', 'forumkit' ) );
		}

		if ( username_exists( $login ) ) {
			self::redirect_error( __( '该用户名已被占用。', 'forumkit' ) );
		}

		if ( email_exists( $email ) ) {
			self::redirect_error( __( '该邮箱已被注册。', 'forumkit' ) );
		}

		$user_id = wp_insert_user(
			array(
				'user_login' => $login,
				'user_email' => $email,
				'user_pass'  => $password,
				'display_name'=> $login,
				'role'       => get_option( 'default_role', 'subscriber' ),
			)
		);

		if ( is_wp_error( $user_id ) ) {
			self::redirect_error( $user_id->get_error_message() );
		}

		wp_new_user_notification( $user_id, null, 'both' );

		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id, true );

		wp_safe_redirect( FK_Route::url( 'index' ) );
		exit;
	}

	/**
	 * 登录失败提示。
	 */
	public static function login_failed() {
		wp_safe_redirect( wp_login_url( FK_Route::url( 'index' ) ) . '?fk_error=' . rawurlencode( __( '用户名或密码错误。', 'forumkit' ) ) );
		exit;
	}

	/**
	 * 带错误信息跳转。
	 *
	 * @param string $message 错误信息。
	 */
	private static function redirect_error( $message ) {
		$redirect = wp_get_referer();
		if ( ! $redirect ) {
			$redirect = FK_Route::url( 'index' );
		}
		wp_safe_redirect( add_query_arg( 'fk_error', rawurlencode( $message ), $redirect ) );
		exit;
	}
}
