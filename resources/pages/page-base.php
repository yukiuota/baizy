<?php if ( !defined( 'ABSPATH' ) ) exit; ?>

<?php
// トップページではヘッダーのロゴが h1 になるため、ページタイトルは h2 にして h1 の重複を避ける
$title_tag = is_front_page() ? 'h2' : 'h1';
?>

<main id="main">
    <?php while ( have_posts() ) : the_post(); ?>
    <<?php echo esc_attr( $title_tag ); ?>><?php the_title(); ?></<?php echo esc_attr( $title_tag ); ?>>
    <?php the_content(); ?>
    <?php endwhile; ?>
</main>
