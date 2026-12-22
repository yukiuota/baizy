<?php if ( !defined( 'ABSPATH' ) ) exit; ?>

<main id="main">
    <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-content' ); ?>>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    </article>
    <?php baizy_display_prev_next_post_links(); ?>
    <?php endwhile; ?>
</main>
