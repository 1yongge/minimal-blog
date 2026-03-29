<?php
/**
 * 搜索结果模板
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if ( have_posts() ) : ?>

            <!-- 搜索标题 -->
            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    printf(
                        /* translators: %s: Search query */
                        __( '搜索结果：%s', 'minimal-blog' ),
                        '<span>' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>

            <!-- 文章列表 -->
            <div class="posts-list">
                <?php while ( have_posts() ) : ?>
                    <?php the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item' ); ?>>
                        <header class="entry-header">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="entry-meta">
                                <span class="posted-on">
                                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                </span>
                                <span class="byline">
                                    <?php _e( '作者：', 'minimal-blog' ); ?>
                                    <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                        <?php the_author(); ?>
                                    </a>
                                </span>
                            </div>
                        </header>
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

            <!-- 分页导航 -->
            <?php minimal_blog_pagination(); ?>

        <?php else : ?>

            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title">
                        <?php _e( '未找到相关文章', 'minimal-blog' ); ?>
                    </h1>
                </header>
                <div class="page-content">
                    <p>
                        <?php
                        printf(
                            /* translators: %s: Search query */
                            __( '没有找到与 "%s" 相关的文章。请尝试其他关键词。', 'minimal-blog' ),
                            get_search_query()
                        );
                        ?>
                    </p>
                    <?php get_search_form(); ?>
                </div>
            </section>

        <?php endif; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();