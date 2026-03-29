<?php
/**
 * Minimal Blog 主题功能定义
 *
 * @package Minimal_Blog
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 设置主题支持的功能
 */
function minimal_blog_setup() {
    // 添加默认帖子样式到编辑器
    add_theme_support( 'editor-styles' );

    // HTML5 语义化标记
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // 标题标签支持
    add_theme_support( 'title-tag' );

    // RSS 源链接
    add_theme_support( 'automatic-feed-links' );

    // 特色图片支持
    add_theme_support( 'post-thumbnails' );

    // 自定义背景
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    // 自定义 Logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // 文章摘要
    add_theme_support( 'post-formats', array( 'aside', 'gallery', 'link', 'image', 'quote', 'video', 'audio' ) );

    // 自定义导航菜单
    register_nav_menus( array(
        'primary'   => __( '主导航', 'minimal-blog' ),
        'footer'    => __( '页脚导航', 'minimal-blog' ),
        'social'    => __( '社交链接', 'minimal-blog' ),
    ) );

    // 内容宽度
    if ( ! isset( $content_width ) ) {
        $content_width = 800;
    }
}
add_action( 'after_setup_theme', 'minimal_blog_setup' );

/**
 * 注册侧边栏
 */
function minimal_blog_widgets_init() {
    register_sidebar( array(
        'name'          => __( '主侧边栏', 'minimal-blog' ),
        'id'            => 'sidebar-1',
        'description'   => __( '添加到侧边栏的部件', 'minimal-blog' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => __( '页脚侧边栏', 'minimal-blog' ),
        'id'            => 'footer-1',
        'description'   => __( '添加到页脚的部件', 'minimal-blog' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'minimal_blog_widgets_init' );

/**
 * 加载主题样式和脚本
 */
function minimal_blog_scripts() {
    // 主样式
    wp_enqueue_style( 'minimal-blog-style', get_stylesheet_uri(), array(), '1.0.0' );

    // 自定义样式
    wp_enqueue_style( 'minimal-blog-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0' );

    // 主脚本
    wp_enqueue_script( 'minimal-blog-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );

    // 评论回复脚本
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'minimal_blog_scripts' );

/**
 * 自定义评论回调函数
 */
function minimal_blog_comment( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class( 'comment' ); ?> id="comment-<?php comment_ID(); ?>">
        <article class="comment-body">
            <header class="comment-meta">
                <div class="comment-author vcard">
                    <?php echo get_avatar( $comment, 60, '', '', array( 'class' => 'avatar' ) ); ?>
                    <?php printf( '<span class="fn">%s</span>', get_comment_author_link() ); ?>
                </div>
                <div class="comment-date">
                    <time datetime="<?php echo esc_attr( get_comment_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_comment_date() ); ?>
                    </time>
                </div>
            </header>

            <div class="comment-content">
                <?php if ( $comment->comment_approved == '0' ) : ?>
                    <p class="comment-awaiting-moderation">
                        <?php _e( '您的评论正在等待审核。', 'minimal-blog' ); ?>
                    </p>
                <?php endif; ?>
                <?php comment_text(); ?>
            </div>

            <footer class="comment-actions">
                <?php
                comment_reply_link( array_merge( $args, array(
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<span class="reply-link">',
                    'after'     => '</span>',
                ) ) );
                edit_comment_link( __( '编辑', 'minimal-blog' ), '<span class="edit-link">', '</span>' );
                ?>
            </footer>
        </article>
    <?php
}

/**
 * 用户注册功能 - 自定义注册表单处理
 */
function minimal_blog_handle_registration() {
    if ( isset( $_POST['minimal_blog_register_nonce'] ) ) {
        // 验证 nonce
        if ( ! wp_verify_nonce( $_POST['minimal_blog_register_nonce'], 'minimal_blog_register_action' ) ) {
            return new WP_Error( 'invalid_nonce', __( '安全验证失败，请重试。', 'minimal-blog' ) );
        }

        // 获取表单数据
        $username = sanitize_user( $_POST['username'] );
        $email    = sanitize_email( $_POST['email'] );
        $password = $_POST['password'];

        // 验证
        if ( empty( $username ) ) {
            return new WP_Error( 'empty_username', __( '请输入用户名。', 'minimal-blog' ) );
        }

        if ( empty( $email ) ) {
            return new WP_Error( 'empty_email', __( '请输入电子邮箱地址。', 'minimal-blog' ) );
        }

        if ( empty( $password ) ) {
            return new WP_Error( 'empty_password', __( '请输入密码。', 'minimal-blog' ) );
        }

        // 创建用户
        $user_id = wp_create_user( $username, $password, $email );

        if ( is_wp_error( $user_id ) ) {
            return $user_id;
        }

        // 设置用户角色
        $user = new WP_User( $user_id );
        $user->set_role( 'subscriber' );

        // 发送通知邮件
        wp_new_user_notification( $user_id, null, 'both' );

        return true;
    }

    return false;
}
add_action( 'init', 'minimal_blog_handle_registration' );

/**
 * 注册短代码：[user_registration]
 */
function minimal_blog_registration_shortcode() {
    if ( is_user_logged_in() ) {
        return '<p class="already-logged-in">' . __( '您已经登录。', 'minimal-blog' ) . '</p>';
    }

    ob_start();
    ?>
    <form class="registration-form" method="post" action="">
        <?php wp_nonce_field( 'minimal_blog_register_action', 'minimal_blog_register_nonce' ); ?>
        <p>
            <label for="reg-username"><?php _e( '用户名', 'minimal-blog' ); ?> *</label>
            <input type="text" name="username" id="reg-username" required>
        </p>
        <p>
            <label for="reg-email"><?php _e( '电子邮箱', 'minimal-blog' ); ?> *</label>
            <input type="email" name="email" id="reg-email" required>
        </p>
        <p>
            <label for="reg-password"><?php _e( '密码', 'minimal-blog' ); ?> *</label>
            <input type="password" name="password" id="reg-password" required>
        </p>
        <p>
            <button type="submit" class="button button-primary"><?php _e( '注册', 'minimal-blog' ); ?></button>
        </p>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'user_registration', 'minimal_blog_registration_shortcode' );

/**
 * 注册短代码：[user_login]
 */
function minimal_blog_login_shortcode() {
    if ( is_user_logged_in() ) {
        return '<p class="already-logged-in">' . __( '您已经登录。', 'minimal-blog' ) . '</p>';
    }

    ob_start();
    ?>
    <form class="login-form" method="post" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>">
        <p>
            <label for="log-username"><?php _e( '用户名或邮箱', 'minimal-blog' ); ?></label>
            <input type="text" name="log" id="log-username" required>
        </p>
        <p>
            <label for="log-password"><?php _e( '密码', 'minimal-blog' ); ?></label>
            <input type="password" name="pwd" id="log-password" required>
        </p>
        <p>
            <label class="remember-me">
                <input type="checkbox" name="rememberme" value="forever">
                <?php _e( '记住我', 'minimal-blog' ); ?>
            </label>
        </p>
        <p>
            <button type="submit" class="button button-primary"><?php _e( '登录', 'minimal-blog' ); ?></button>
            <input type="hidden" name="redirect_to" value="<?php echo esc_url( $_SERVER['REQUEST_URI'] ); ?>">
        </p>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'user_login', 'minimal_blog_login_shortcode' );

/**
 * 搜索功能增强 - 只搜索文章类型
 */
function minimal_blog_search_filter( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search ) {
        $query->set( 'post_type', array( 'post' ) );
        $query->set( 'post_status', 'publish' );
    }
    return $query;
}
add_filter( 'pre_get_posts', 'minimal_blog_search_filter' );

/**
 * 分页导航
 */
function minimal_blog_pagination() {
    the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => __( '上一页', 'minimal-blog' ),
        'next_text' => __( '下一页', 'minimal-blog' ),
    ) );
}
