<?php
/**
 * 会员列表。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fk-page fk-page-members">

	<h1 class="fk-page-title"><?php esc_html_e( '社区会员', 'forumkit' ); ?></h1>
	<p class="fk-page-sub"><?php printf( esc_html__( '共 %s 位会员', 'forumkit' ), esc_html( FK_Format::number( $total ) ) ); ?></p>

	<div class="fk-member-grid">
		<?php foreach ( $members as $fk_member ) : ?>
			<a class="fk-member-card" href="<?php echo esc_url( FK_Route::user_url( $fk_member->ID ) ); ?>">
				<?php echo wp_kses_post( FK_User::avatar( $fk_member->ID, 52 ) ); ?>
				<span class="fk-member-info">
					<strong><?php echo esc_html( $fk_member->display_name ); ?></strong>
					<small><?php echo esc_html( sprintf( __( '加入于 %s', 'forumkit' ), mysql2date( 'Y-m-d', $fk_member->user_registered ) ) ); ?></small>
				</span>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ( $max_page > 1 ) : ?>
		<?php require FORUMKIT_PATH . 'templates/parts/pagination.php'; ?>
	<?php endif; ?>

</div>
