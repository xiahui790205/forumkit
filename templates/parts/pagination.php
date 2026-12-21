<?php
/**
 * 分页组件。
 *
 * @package ForumKit
 *
 * @var int $page    当前页。
 * @var int $max_page 总页数。
 */

defined( 'ABSPATH' ) || exit;

if ( ! isset( $max_page ) || $max_page < 2 ) {
	return;
}

$page = isset( $page ) ? max( 1, (int) $page ) : 1;

/**
 * 构造某一页的 URL。
 *
 * @param int $n 页码。
 * @return string
 */
$fk_page_link = static function ( $n ) {
	$n = max( 1, (int) $n );
	$context = FK_Route::context();

	if ( ! $context ) {
		return FK_Route::url( 'index', '', array( 'paged' => $n ) );
	}

	switch ( $context['route'] ) {
		case 'topic':
			return user_trailingslashit( home_url( FK_Route::base() . '/topic/' . rawurlencode( $context['topic'] ) . '/page/' . $n . '/' ) );
		case 'board':
			return user_trailingslashit( home_url( FK_Route::base() . '/board/' . rawurlencode( $context['board'] ) . '/page/' . $n . '/' ) );
		case 'members':
			return user_trailingslashit( home_url( FK_Route::base() . '/member/page/' . $n . '/' ) );
		default:
			return FK_Route::url( 'index', '', array( 'paged' => $n ) );
	}
};
?>
<nav class="fk-pagination" aria-label="<?php esc_attr_e( '分页导航', 'forumkit' ); ?>">
	<?php if ( $page > 1 ) : ?>
		<a class="fk-page-btn" href="<?php echo esc_url( $fk_page_link( $page - 1 ) ); ?>"><?php esc_html_e( '上一页', 'forumkit' ); ?></a>
	<?php endif; ?>

	<?php
	$start = max( 1, $page - 2 );
	$end   = min( $max_page, $page + 2 );

	for ( $i = $start; $i <= $end; $i++ ) :
		?>
		<a class="fk-page-btn <?php echo $i === $page ? 'is-current' : ''; ?>" href="<?php echo esc_url( $fk_page_link( $i ) ); ?>"><?php echo esc_html( $i ); ?></a>
	<?php endfor; ?>

	<?php if ( $page < $max_page ) : ?>
		<a class="fk-page-btn" href="<?php echo esc_url( $fk_page_link( $page + 1 ) ); ?>"><?php esc_html_e( '下一页', 'forumkit' ); ?></a>
	<?php endif; ?>
</nav>
