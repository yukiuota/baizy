<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// トップページ ビュー（データは TopController::data() から $args で受け取る。取得処理は書かない）

$news = $args['news'] ?? array();
$hero = $args['hero'] ?? array();
?>

<main id="main">
<!-- トップページのHTMLをここに記述 -->

<?php // ヘッダーのロゴが h1 になるため、ここは h2 にして h1 の重複を避ける ?>
<?php if ( ! empty( $hero['title'] ) ) : ?>
<h2 class="hero__title"><?php echo esc_html( $hero['title'] ); ?></h2>
<?php endif; ?>

<?php // 固定ページをトップページにしている場合は、エディターで入力した本文も表示する ?>
<?php if ( is_page() ) : ?>
<div class="post-content">
<?php while ( have_posts() ) : the_post(); ?>
<?php the_content(); ?>
<?php endwhile; ?>
</div>
<?php endif; ?>

<?php if ( $news ) : ?>
<ul class="news-list">
<?php foreach ( $news as $post ) :
    setup_postdata( $post );
    baizy_template_part( 'resources/include/components/news/item' );
endforeach;
wp_reset_postdata(); ?>
</ul>
<?php else : ?>
<p>ニュースはありません。</p>
<?php endif; ?>
</main>
