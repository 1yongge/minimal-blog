<?php
/**
 * 主模板入口
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if ( have_posts() ) : ?>

            <!-- 文章列表 -->
            <div class="posts-list">
                <?php while ( have_posts() ) : ?>
                    <?php the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item' ); ?>>
                        <header class="entry-header">
                            <?php if ( is_sticky() ) : ?>
                                <span class="sticky-badge">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M5 3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5zm0 4V5h2v2H5zm12-4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-2zm0 4V5h2v2h-2zM5 13a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2H5zm0 4v-2h2v2H5zm12-4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-2zm0 4v-2h2v2h-2z"/>
                                    </svg>
                                </span>
                            <?php endif; ?>

                            <?php if ( has_post_format() ) : ?>
                                <span class="post-format-badge">
                                    <?php echo esc_html( get_post_format() ); ?>
                                </span>
                            <?php endif; ?>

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
                                <?php if ( has_category() ) : ?>
                                    <span class="cat-links">
                                        <?php _e( '分类：', 'minimal-blog' ); ?>
                                        <?php the_category( ', ' ); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( comments_open() ) : ?>
                                    <span class="comments-link">
                                        <?php
                                        comments_popup_link(
                                            __( '发表评论', 'minimal-blog' ),
                                            __( '1 条评论', 'minimal-blog' ),
                                            __( '% 条评论', 'minimal-blog' )
                                        );
                                        ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </header>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="entry-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'large' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>

                        <footer class="entry-footer">
                            <?php
                            $tags_list = get_the_tag_list( '', '<span class="tag-link">', '</span> ' );
                            if ( $tags_list ) :
                                ?>
                                <div class="tags-links">
                                    <?php echo $tags_list; ?>
                                </div>
                            <?php endif; ?>
                        </footer>
                    </article>

                <?php endwhile; ?>
            </div>

            <!-- 分页导航 -->
            <?php minimal_blog_pagination(); ?>

        <?php else : ?>

            <!-- 无文章时显示 -->
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title">
                        <?php _e( '暂无文章', 'minimal-blog' ); ?>
                    </h1>
                </header>
                <div class="page-content">
                    <p>
                        <?php _e( '好像还没有文章。', 'minimal-blog' ); ?>
                    </p>
                    <?php if ( current_user_can( 'publish_posts' ) ) : ?>
                        <p>
                            <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">
                                <?php _e( '发布第一篇文章', 'minimal-blog' ); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </section>

        <?php endif; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();