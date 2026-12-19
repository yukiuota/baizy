<?php
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

// アーカイブ：ページネーション
function baizy_custom_pagination() {
	global $wp_query;
	$big = 999999999;

	$pagination_links = paginate_links(
		array(
			'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format'    => '?paged=%#%',
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'total'     => $wp_query->max_num_pages,
			'mid_size'  => 2,
			'end_size'  => 1,
			'prev_text' => __( 'prev', 'baizy' ),
			'next_text' => __( 'next', 'baizy' ),
			'type'      => 'array',
		)
	);

	if ( is_array( $pagination_links ) ) {
		// ランドマークとして認識されるよう nav にし、ほかの nav と区別できる名前を付ける
		echo '<nav id="js-pagination" class="pagination" aria-label="' . esc_attr__( 'ページネーション', 'baizy' ) . '">';
		foreach ( $pagination_links as $link ) {
			// 現在のページは paginate_links() が付ける aria-current で判定する（URL に current を含むリンクを誤判定しないため）
			if ( str_contains( $link, 'aria-current="page"' ) ) {
				echo '<span aria-current="page" class="current">' . wp_kses_post( $link ) . '</span>';
			} else {
				echo wp_kses_post( str_replace( '<a', '<a class="cp_pagenum"', $link ) );
			}
		}
		echo '</nav>';
	}
}


// single：ページャー
function baizy_display_prev_next_post_links() {
	$prev_post = get_previous_post();
	$next_post = get_next_post();

	if ( ! $prev_post && ! $next_post ) {
		return;
	}

	// 「Prev」「Next」だけでは行き先が分からないため、スクリーンリーダー向けに記事名を補う
	echo '<nav class="post-nav" aria-label="' . esc_attr__( '前後の記事', 'baizy' ) . '">';
	if ( $prev_post ) {
		echo '<a href="' . esc_url( get_permalink( $prev_post->ID ) ) . '" rel="prev">Prev<span class="screen-reader-text">（' . esc_html__( '前の記事', 'baizy' ) . '：' . esc_html( get_the_title( $prev_post ) ) . '）</span></a>';
	}
	if ( $next_post ) {
		echo '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" rel="next">Next<span class="screen-reader-text">（' . esc_html__( '次の記事', 'baizy' ) . '：' . esc_html( get_the_title( $next_post ) ) . '）</span></a>';
	}
	echo '</nav>';
}
