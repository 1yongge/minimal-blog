<?php
/**
 * 单篇文章模板
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
                <header class="entry-header">
                    <?php if ( has_category() ) : ?>
                        <div class="entry-categories">
                            <?php the_category( ', ' ); ?>
                        </div>
                    <?php endif; ?>

                    <h1 class="entry-title"><?php the_title(); ?></h1>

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
                        <span class="post-views">
                            <?php _e( '阅读：', 'minimal-blog' ); ?>
                            <span class="view-count"><?php echo get_post_meta( get_the_ID(), 'post_views_count', true ) ?: 0; ?></span>
                        </span>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="entry-thumbnail">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    the_content(
                        sprintf(
                            /* translators: %s: Post title */
                            __( '继续阅读全文 "%s"', 'minimal-blog' ),
                            get_the_title()
                        )
                    );

                    wp_link_pages( array(
                        'before'      => '<div class="page-links"><span class="page-links-title">' . __( '页面：', 'minimal-blog' ) . '</span>',
                        'after'       => '</div>',
                        'link_before' => '<span class="page-link">',
                        'link_after'  => '</span>',
                    ) );
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php if ( get_the_tags() ) : ?>
                        <div class="tags-links">
                            <span class="tag-label"><?php _e( '标签：', 'minimal-blog' ); ?></span>
                            <?php the_tags( '', '<span class="tag-link">', '</span> ' ); ?>
                        </div>
                    <?php endif; ?>

                    <!-- 文章导航 (上一篇/下一篇) -->
                    <div class="post-navigation">
                        <div class="nav-previous">
                            <?php previous_post_link( '%link', '<span class="nav-label">' . __( '上一篇', 'minimal-blog' ) . '</span><br><span class="nav-title">%title</span>' ); ?>
                        </div>
                        <div class="nav-next">
                            <?php next_post_link( '%link', '<span class="nav-label">' . __( '下一篇', 'minimal-blog' ) . '</span><br><span class="nav-title">%title</span>' ); ?>
                        </div>
                    </div>
                </footer>
            </article>

            <!-- 作者信息 -->
            <?php if ( get_the_author_meta( 'description' ) ) : ?>
                <div class="author-box">
                    <div class="author-avatar">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
                    </div>
                    <div class="author-info">
                        <h3 class="author-name">
                            <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                <?php the_author(); ?>
                            </a>
                        </h3>
                        <p class="author-description">
                            <?php echo esc_html( get_the_author_meta( 'description' ) ); ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 评论区域 -->
            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();