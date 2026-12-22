<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ページ種別ごとに resources/ 以下へ振り分けるルーター（候補解決は TemplateHelper::first_part()）

use Baizy\Helpers\TemplateHelper;

echo '<div id="container">';
// キーボード利用者がヘッダーを飛ばして本文へ移動できるようにする（各テンプレートの <main id="main"> が移動先）
echo '<a class="skip-link" href="#main">本文へスキップ</a>';
baizy_template_part( 'resources/include/header/header_base' ); // header読み込み

if ( is_front_page() ) :
    // トップページ（「ホームページの表示」が最新の投稿・固定ページのどちらでも。データは TopController が組み立てる）
    baizy_template_part( 'resources/pages/top', \Baizy\Controllers\TopController::data() );
elseif ( is_home() ) :
    // 「投稿ページ」に設定した固定ページ（投稿の一覧）。上の is_front_page() より先に判定すると、トップページまでここに入る
    TemplateHelper::first_part(
        array( 'resources/archives/post' ),
        'resources/archives/archive-base'
    );
elseif ( is_single() ) :
    // 単一投稿ページ（resources/single/{post_type}.php → single-base.php）
    TemplateHelper::first_part(
        array( 'resources/single/' . get_post_type() ),
        'resources/single/single-base'
    );
elseif ( is_page() ) :
    // 固定ページ
    // 1. 階層付きパス（parent/child → resources/pages/parent-child.php）
    // 2. スラッグ（resources/pages/{slug}.php）
    // 3. page-base.php
    // リクエストURLではなく DB 上のページ階層から導出する（クエリ文字列との組み合わせで別テンプレートを読ませない）
    $candidates = array();
    $page_uri   = get_page_uri( get_queried_object_id() );
    if ( $page_uri ) {
        $candidates[] = 'resources/pages/' . str_replace( '/', '-', $page_uri );
    }
    $candidates[] = 'resources/pages/' . get_post_field( 'post_name' );
    TemplateHelper::first_part( $candidates, 'resources/pages/page-base' );
elseif ( is_search() ) :
    // 検索結果ページ
    TemplateHelper::first_part(
        array( 'resources/pages/search' ),
        'resources/archives/archive-base'
    );
elseif ( is_archive() ) :
    // アーカイブページ（カテゴリ、タグ、カスタムタクソノミー、日付アーカイブを含む）
    $post_type = get_post_type();

    // 投稿が0件の場合など、投稿タイプが取得できない場合はクエリ対象から導出する
    if ( ! $post_type ) {
        $queried_object = get_queried_object();

        if ( $queried_object instanceof WP_Post_Type ) {
            $post_type = $queried_object->name;
        } elseif ( $queried_object instanceof WP_Term ) {
            // タクソノミーアーカイブの場合、関連する投稿タイプを取得（最初のものを使用）
            $taxonomy  = get_taxonomy( $queried_object->taxonomy );
            $post_type = ( $taxonomy && ! empty( $taxonomy->object_type ) ) ? $taxonomy->object_type[0] : 'post';
        } else {
            $post_type = 'post';
        }
    }

    TemplateHelper::first_part(
        array( 'resources/archives/' . $post_type ),
        'resources/archives/archive-base'
    );
elseif ( is_404() ) :
    // 404ページ
    baizy_template_part( 'resources/pages/not-page' );
else :
    // その他の場合のフォールバック
    baizy_template_part( 'resources/archives/archive-base' );
endif;

baizy_template_part( 'resources/include/footer/footer_base' ); // footer読み込み
echo '</div>'; // /#container
