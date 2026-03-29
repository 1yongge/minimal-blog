<?php
/**
 * 404 错误页面模板
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title">
                    <span class="error-code">404</span>
                    <?php _e( '页面未找到', 'minimal-blog' ); ?>
                </h1>
            </header>

            <div class="page-content">
                <p class="error-message">
                    <?php _e( '抱歉，您访问的页面不存在或已被移动。', 'minimal-blog' ); ?>
                </p>

                <div class="error-suggestions">
                    <h3><?php _e( '您可以尝试：', 'minimal-blog' ); ?></h3>
                    <ul>
                        <li>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                <?php _e( '返回首页', 'minimal-blog' ); ?>
                            </a>
                        </li>
                        <li>
                            <?php get_search_form(); ?>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
                                <?php _e( '浏览所有文章', 'minimal-blog' ); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();