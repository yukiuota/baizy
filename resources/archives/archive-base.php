<?php if ( !defined( 'ABSPATH' ) ) exit; ?>

<main id="main">
<h1>
    <?php
    // 検索結果と「投稿ページ」もこのテンプレートで表示するため、見出しを出し分ける
    if ( is_search() ) {
        echo esc_html( sprintf( '「%s」の検索結果', get_search_query( false ) ) );
    } elseif ( is_home() ) {
        // the_archive_title() では「アーカイブ」になってしまうため、設定した固定ページのタイトルを出す
        echo esc_html( single_post_title( '', false ) );
    } else {
        the_archive_title();
    }
    ?>
</h1>

<?php if (have_posts()) : ?>
<ul>
    <?php while (have_posts()) : the_post(); ?>
    <li>
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </li>
    <?php endwhile; ?>
</ul>
<?php else : ?>
<p>記事がありません。</p>
<?php endif; ?>

<?php
// 検索フォーム（定義は app/functions/search.php。引数でカスタマイズ可能）
baizy_custom_search_form([
    'placeholder' => 'ブログ内検索',
    'button_text' => '検索する',
    'form_class' => 'header-search-form',
]);
?>

<?php baizy_custom_pagination(); ?>
</main>
