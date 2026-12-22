<?php if ( !defined( 'ABSPATH' ) ) exit; ?>
<!-- header -->
<header class="header">
    <div class="header__inner">
        <?php $tag = is_front_page() ? 'h1' : 'p'; // 「投稿ページ」（is_home）は一覧の見出しが h1 になるため含めない ?>
        <<?php echo esc_attr( $tag ); ?> class="header__logo"><a href="<?php echo esc_url( home_url() ); ?>"></a></<?php echo esc_attr( $tag ); ?>>

        <!-- header-btn -->
        <div class="header-btn">
            <button type="button" id="js-menu-trigger" class="menu" aria-label="メニュー" aria-expanded="false" aria-controls="js-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <!-- /header-btn -->

        <nav id="js-menu" class="header-menu">
            <?php //ヘッダーメニューウィジェットエリアの表示
            if (is_active_sidebar('header-menu')) :
                dynamic_sidebar('header-menu');
            endif;
            ?>
        </nav>
    </div>
</header>
<!-- /header -->