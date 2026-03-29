<?php
/**
 * 页脚模板
 *
 * @package Minimal_Blog
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <!-- 页脚侧边栏 -->
        <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
            <div class="footer-widgets">
                <?php dynamic_sidebar( 'footer-1' ); ?>
            </div>
        <?php endif; ?>

        <!-- 站点信息 -->
        <div class="site-info">
            <div class="site-info-inner">
                <!-- 页脚导航 -->
                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                    <nav class="footer-navigation">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'menu_id'        => 'footer-menu',
                            'menu_class'     => 'footer-menu',
                            'depth'          => 1,
                        ) );
                        ?>
                    </nav>
                <?php endif; ?>

                <!-- 版权信息 -->
                <div class="copyright">
                    <p>
                        &copy; <?php echo date( 'Y' ); ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php bloginfo( 'name' ); ?>
                        </a>.
                        <?php _e( '保留所有权利。', 'minimal-blog' ); ?>
                    </p>
                    <p class="powered-by">
                        <?php
                        printf(
                            /* translators: WordPress link */
                            __( '自豪地由 %s 提供支持。', 'minimal-blog' ),
                            '<a href="https://wordpress.org" target="_blank" rel="noopener">WordPress</a>'
                        );
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
