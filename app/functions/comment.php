<?php
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

// コメント機能を止める（受付・公開側への出力・管理画面の入口）
// 管理画面の「コメント」メニューを隠しているため（admin.php）、受け付けたままだとスパムや承認待ちが溜まっても気づけない
//
// 再開するときは、下の「コメント機能の停止 ここまで」までと admin.php の remove_menu_page( 'edit-comments.php' ) を外し、
// フォーム（resources/include/comments/comments_base.php）に名前とメールの欄を足す
// （WordPress の初期設定では両方が必須のため、欄がないと送信が必ずエラーになる）
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

// 編集画面の「ディスカッション」など、設定しても効かない項目を出さないようにする
// ほかで登録された投稿タイプも対象にするため、init の最後に実行する
add_action( 'init', 'baizy_remove_comment_support', 999 );

function baizy_remove_comment_support(): void {
	foreach ( get_post_types() as $post_type ) {
		remove_post_type_support( $post_type, 'comments' );
		remove_post_type_support( $post_type, 'trackbacks' );
	}
}

// 管理バーのコメントアイコンを消す
add_action( 'admin_bar_menu', 'baizy_remove_comment_admin_bar', 999 );

function baizy_remove_comment_admin_bar( WP_Admin_Bar $wp_admin_bar ): void {
	$wp_admin_bar->remove_node( 'comments' );
}

// 受付を止めても、過去に承認したコメントはフィードと REST API から読めるため、どちらも出さない

add_action( 'template_redirect', 'baizy_block_comment_feed', 0 );

function baizy_block_comment_feed(): void {
	if ( is_comment_feed() ) {
		wp_die( 'コメントのフィードは提供していません。', '', array( 'response' => 404 ) );
	}
}

add_filter( 'rest_endpoints', 'baizy_disable_comment_endpoints' );

function baizy_disable_comment_endpoints( array $endpoints ): array {
	// 編集画面の「メモ」が同じエンドポイントを使うため、ログイン中は残す
	if ( is_user_logged_in() ) {
		return $endpoints;
	}

	unset( $endpoints['/wp/v2/comments'] );
	unset( $endpoints['/wp/v2/comments/(?P<id>[\d]+)'] );

	return $endpoints;
}

// コメント機能の停止 ここまで



// コメントフォームのカスタマイズ（受付を再開したときに使う）
// コメント投稿後のリダイレクト先にフラグを追加
function baizy_comment_redirect( $location ) {
	if ( ! str_contains( $location, 'comment_posted=1' ) ) {
		$location = add_query_arg( 'comment_posted', '1', $location );
	}
	return $location;
}
add_filter( 'comment_post_redirect', 'baizy_comment_redirect' );
