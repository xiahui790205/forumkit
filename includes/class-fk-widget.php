<?php
/**
 * 侧边栏小工具。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * 论坛版块小工具。
 */
class FK_Widget_Boards extends WP_Widget {

	/**
	 * 构造。
	 */
	public function __construct() {
		parent::__construct(
			'fk_boards',
			__( '论坛版块列表', 'forumkit' ),
			array(
				'description' => __( '在侧边栏显示论坛版块及其最新主题。', 'forumkit' ),
				'classname'   => 'fk-widget-boards',
			)
		);
	}

	/**
	 * 输出。
	 *
	 * @param array $args     布局参数。
	 * @param array $instance 实例设置。
	 */
	public function widget( $args, $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : __( '论坛版块', 'forumkit' );
		$limit = isset( $instance['limit'] ) ? (int) $instance['limit'] : 10;

		$boards = FK_Forum::all( array( 'limit' => max( 1, $limit ) ) );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		echo '<ul class="fk-widget-list">';
		foreach ( $boards as $board ) {
			printf(
				'<li><a href="%s"><span class="fk-widget-icon">%s</span><span class="fk-widget-name">%s</span><span class="fk-widget-count">%s</span></a></li>',
				esc_url( FK_Route::board_url( $board ) ),
				esc_html( $board->icon ),
				esc_html( $board->name ),
				esc_html( FK_Format::number( $board->topic_count ) )
			);
		}
		echo '</ul>';

		echo '<a class="fk-widget-more" href="' . esc_url( FK_Route::url( 'index' ) ) . '">' . esc_html__( '进入论坛 →', 'forumkit' ) . '</a>';

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * 设置表单。
	 *
	 * @param array $instance 实例设置。
	 */
	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : __( '论坛版块', 'forumkit' );
		$limit = isset( $instance['limit'] ) ? (int) $instance['limit'] : 10;
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( '标题', 'forumkit' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>"><?php esc_html_e( '显示数量', 'forumkit' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'limit' ) ); ?>" type="number" min="1" max="30" value="<?php echo esc_attr( $limit ); ?>" />
		</p>
		<?php
	}

	/**
	 * 保存设置。
	 *
	 * @param array $new_instance 新设置。
	 * @param array $old_instance 旧设置。
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return array(
			'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ),
			'limit' => max( 1, min( 30, (int) ( isset( $new_instance['limit'] ) ? $new_instance['limit'] : 10 ) ) ),
		);
	}
}
