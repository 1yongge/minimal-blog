# Minimal Blog WordPress 主题实施计划

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** 创建一个极简风格的 WordPress 博客主题，支持文章管理、分类标签、评论系统、搜索功能和用户注册，带有侧边栏。

**Architecture:** 标准 WordPress 主题结构，使用 PHP 模板文件、CSS 样式和少量 JavaScript 增强交互。主题继承 WordPress 核心功能，通过 template hierarchy 渲染不同页面。

**Tech Stack:** PHP 7.4+, WordPress 5.8+, MySQL 5.7+, HTML5, CSS3, 原生 JavaScript (无需构建工具)

---

## 文件结构概览

```
minimal-blog/
├── style.css                 # 主题样式和元信息
├── functions.php             # 主题功能注册
├── index.php                 # 主模板入口
├── header.php                # 页头模板
├── footer.php                # 页脚模板
├── sidebar.php               # 侧边栏模板
├── single.php                # 单篇文章
├── page.php                  # 静态页面
├── archive.php               # 归档/分类/标签页
├── search.php                # 搜索结果
├── comments.php              # 评论模板
├── 404.php                   # 404 页面
├── screenshot.png            # 主题预览图 (1200x900)
└── assets/
    ├── css/
    │   └── main.css          # 主样式文件
    └── js/
        └── main.js           # 交互脚本
```

---

### Task 1: 创建主题基础结构

**Files:**
- Create: `~/wp-themes/minimal-blog/style.css`
- Create: `~/wp-themes/minimal-blog/screenshot.png`

- [ ] **Step 1: 创建 style.css 定义主题元信息**

```css
/*
Theme Name: Minimal Blog
Theme URI: https://github.com/minimal-blog
Author: Minimal Blog Author
Author URI: https://github.com/minimal-blog
Description: 极简风格 WordPress 博客主题，支持文章管理、分类标签、评论系统、搜索功能和用户注册。
Version: 1.0.0
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: minimal-blog
Tags: blog, minimal, sidebar, custom-menu, featured-images, threaded-comments
*/

/* CSS Reset - 基础重置 */
*, *::before, *::after {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    font-size: 16px;
    line-height: 1.6;
    color: #333;
    background-color: #fff;
}
```

- [ ] **Step 2: 创建空的 screenshot.png 占位文件**

```bash
# 创建占位文件，后续替换为实际预览图
touch screenshot.png
echo "占位文件 - 需要替换为 1200x900 的主题预览图" > screenshot-placeholder.txt
```

- [ ] **Step 3: 提交**

```bash
git add style.css screenshot.png
git commit -m "feat: 添加主题基础样式和元信息"
```

---

### Task 2: 创建 functions.php 注册主题功能

**Files:**
- Create: `~/wp-themes/minimal-blog/functions.php`

- [ ] **Step 1: 创建 functions.php 注册 WordPress 主题功能**

```php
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
```

- [ ] **Step 2: 提交**

```bash
git add functions.php
git commit -m "feat: 添加主题功能注册 (侧边栏、导航、用户注册短代码)"
```

---

### Task 3: 创建 header.php 页头模板

**Files:**
- Create: `~/wp-themes/minimal-blog/header.php`

- [ ] **Step 1: 创建 header.php**

```php
<?php
/**
 * 页头模板
 *
 * @package Minimal_Blog
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php _e( '跳至主要内容', 'minimal-blog' ); ?>
    </a>

    <header id="masthead" class="site-header">
        <div class="header-inner">
            <!-- 站点 Logo / 标题 -->
            <div class="site-branding">
                <?php if ( has_custom_logo() ) : ?>
                    <div class="site-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <h1 class="site-title">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <?php bloginfo( 'name' ); ?>
                        </a>
                    </h1>
                    <?php
                    $description = get_bloginfo( 'description', 'display' );
                    if ( $description || is_customize_preview() ) :
                        ?>
                        <p class="site-description"><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- 主导航 -->
            <nav id="site-navigation" class="main-navigation">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="menu-toggle-text">
                        <?php _e( '菜单', 'minimal-blog' ); ?>
                    </span>
                    <span class="menu-toggle-icon">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                    </span>
                </button>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => false,
                ) );
                ?>
            </nav>

            <!-- 搜索表单 -->
            <div class="header-search">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label>
                        <span class="screen-reader-text">
                            <?php _e( '搜索：', 'minimal-blog' ); ?>
                        </span>
                        <input type="search" class="search-field" placeholder="<?php echo esc_attr_x( '搜索&hellip;', 'placeholder', 'minimal-blog' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                    </label>
                    <button type="submit" class="search-submit">
                        <span class="screen-reader-text">
                            <?php _e( '搜索', 'minimal-blog' ); ?>
                        </span>
                        <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div id="content" class="site-content">

```

- [ ] **Step 2: 提交**

```bash
git add header.php
git commit -m "feat: 添加页头模板 (Logo、导航、搜索)"
```

---

### Task 4: 创建 footer.php 页脚模板

**Files:**
- Create: `~/wp-themes/minimal-blog/footer.php`

- [ ] **Step 1: 创建 footer.php**

```php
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
```

- [ ] **Step 2: 提交**

```bash
git add footer.php
git commit -m "feat: 添加页脚模板"
```

---

### Task 5: 创建 sidebar.php 侧边栏模板

**Files:**
- Create: `~/wp-themes/minimal-blog/sidebar.php`

- [ ] **Step 1: 创建 sidebar.php**

```php
<?php
/**
 * 侧边栏模板
 *
 * @package Minimal_Blog
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>

<aside id="secondary" class="widget-area">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- #secondary -->
```

- [ ] **Step 2: 提交**

```bash
git add sidebar.php
git commit -m "feat: 添加侧边栏模板"
```

---

### Task 6: 创建 index.php 主模板入口

**Files:**
- Create: `~/wp-themes/minimal-blog/index.php`

- [ ] **Step 1: 创建 index.php**

```php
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
```

- [ ] **Step 2: 提交**

```bash
git add index.php
git commit -m "feat: 添加主页模板 (文章列表)"
```

---

### Task 7: 创建 single.php 单篇文章模板

**Files:**
- Create: `~/wp-themes/minimal-blog/single.php`

- [ ] **Step 1: 创建 single.php**

```php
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
```

- [ ] **Step 2: 提交**

```bash
git add single.php
git commit -m "feat: 添加单篇文章模板"
```

---

### Task 8: 创建 comments.php 评论模板

**Files:**
- Create: `~/wp-themes/minimal-blog/comments.php`

- [ ] **Step 1: 创建 comments.php**

```php
<?php
/**
 * 评论模板
 *
 * @package Minimal_Blog
 */

// 保护文件不被直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
 * 如果当前文章有密码保护，则不显示评论
 */
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <!-- 评论数量标题 -->
        <h2 class="comments-title">
            <svg class="comments-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            <?php
            $comment_count = get_comments_number();
            printf(
                /* translators: %s: Number of comments */
                _n( '%s 条评论', '%s 条评论', $comment_count, 'minimal-blog' ),
                number_format_i18n( $comment_count )
            );
            ?>
        </h2>

        <!-- 评论列表 -->
        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
                'callback'    => 'minimal_blog_comment',
            ) );
            ?>
        </ol>

        <!-- 评论分页 -->
        <?php
        the_comments_pagination( array(
            'prev_text' => '&larr; ' . __( '上一页', 'minimal-blog' ),
            'next_text' => __( '下一页', 'minimal-blog' ) . ' &rarr;',
        ) );
        ?>

    <?php endif; ?>

    <!-- 评论表单 -->
    <?php if ( comments_open() ) : ?>
        <div class="comment-respond" id="respond">
            <h3 class="comment-reply-title" id="reply-title">
                <?php comment_form_title( __( '发表评论', 'minimal-blog' ), __( '回复 %s', 'minimal-blog' ) ); ?>
                <small>
                    <a href="#" id="cancel-comment-reply-link" style="display:none;">
                        <?php _e( '取消回复', 'minimal-blog' ); ?>
                    </a>
                </small>
            </h3>

            <?php if ( get_option( 'comment_registration' ) && ! is_user_logged_in() ) : ?>
                <p class="must-log-in">
                    <?php
                    printf(
                        /* translators: %s: Login URL */
                        __( '您必须 <a href="%s">登录</a> 才能发表评论。', 'minimal-blog' ),
                        wp_login_url( apply_filters( 'the_permalink', get_permalink() ) )
                    );
                    ?>
                </p>
            <?php else : ?>
                <?php
                comment_form( array(
                    'title_reply'        => __( '发表评论', 'minimal-blog' ),
                    'title_reply_to'     => __( '回复 %s', 'minimal-blog' ),
                    'cancel_reply_link'  => __( '取消回复', 'minimal-blog' ),
                    'label_submit'       => __( '提交评论', 'minimal-blog' ),
                    'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . __( '评论', 'minimal-blog' ) . ' <span class="required">*</span></label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
                    'comment_notes_before' => '<p class="comment-notes">' . __( '您的电子邮箱地址不会被公开。', 'minimal-blog' ) . '</p>',
                ) );
                ?>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <p class="comments-closed">
            <?php _e( '评论已关闭。', 'minimal-blog' ); ?>
        </p>
    <?php endif; ?>

</div><!-- #comments -->
```

- [ ] **Step 2: 提交**

```bash
git add comments.php
git commit -m "feat: 添加评论模板"
```

---

### Task 9: 创建其他必要模板文件

**Files:**
- Create: `~/wp-themes/minimal-blog/page.php`
- Create: `~/wp-themes/minimal-blog/archive.php`
- Create: `~/wp-themes/minimal-blog/search.php`
- Create: `~/wp-themes/minimal-blog/404.php`

- [ ] **Step 1: 创建 page.php (静态页面模板)**

```php
<?php
/**
 * 静态页面模板
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>

        <?php endwhile; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();
```

- [ ] **Step 2: 创建 archive.php (归档/分类/标签页)**

```php
<?php
/**
 * 归档模板 (分类、标签、作者、日期)
 *
 * @package Minimal_Blog
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if ( have_posts() ) : ?>

            <!-- 归档标题 -->
            <header class="page-header">
                <?php
                the_archive_title( '<h1 class="page-title">', '</h1>' );
                the_archive_description( '<div class="archive-description">', '</div>' );
                ?>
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
                        <?php _e( '暂无文章', 'minimal-blog' ); ?>
                    </h1>
                </header>
            </section>

        <?php endif; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();
```

- [ ] **Step 3: 创建 search.php (搜索结果模板)**

```php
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
```

- [ ] **Step 4: 创建 404.php (404 页面)**

```php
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
```

- [ ] **Step 5: 提交所有模板文件**

```bash
git add page.php archive.php search.php 404.php
git commit -m "feat: 添加页面、归档、搜索、404 模板"
```

---

### Task 10: 创建 assets 目录下的 CSS 和 JS 文件

**Files:**
- Create: `~/wp-themes/minimal-blog/assets/css/main.css`
- Create: `~/wp-themes/minimal-blog/assets/js/main.js`

- [ ] **Step 1: 创建 main.css 主样式文件**

```css
/**
 * Minimal Blog 主题主样式
 *
 * @package Minimal_Blog
 */

/* ==========================================================================
   布局结构
   ========================================================================== */

.site {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.site-content {
    flex: 1;
    display: flex;
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    width: 100%;
}

#primary {
    flex: 1;
    min-width: 0;
}

#secondary {
    width: 300px;
    margin-left: 2rem;
    flex-shrink: 0;
}

/* ==========================================================================
   页头样式
   ========================================================================== */

.site-header {
    background: #fff;
    border-bottom: 1px solid #e5e5e5;
    padding: 1.5rem 2rem;
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.site-title {
    font-size: 1.5rem;
    margin: 0;
}

.site-title a {
    color: #333;
    text-decoration: none;
}

.site-description {
    color: #666;
    font-size: 0.875rem;
    margin: 0.25rem 0 0;
}

/* 导航 */
.main-navigation {
    margin-left: auto;
}

.primary-menu {
    display: flex;
    list-style: none;
    gap: 1.5rem;
    margin: 0;
    padding: 0;
}

.primary-menu a {
    color: #333;
    text-decoration: none;
    padding: 0.5rem 0;
    border-bottom: 2px solid transparent;
    transition: border-color 0.2s;
}

.primary-menu a:hover,
.primary-menu .current-menu-item a {
    border-bottom-color: #333;
}

/* 搜索表单 */
.header-search {
    margin-left: 1rem;
}

.search-form {
    display: flex;
    align-items: center;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    padding: 0.25rem 0.5rem;
    transition: border-color 0.2s;
}

.search-form:focus-within {
    border-color: #333;
}

.search-field {
    border: none;
    outline: none;
    padding: 0.5rem;
    font-size: 0.875rem;
    width: 180px;
}

.search-submit {
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-submit:hover {
    color: #333;
}

/* 菜单切换按钮 (移动端) */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
}

.menu-toggle-icon {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.menu-toggle-icon .line {
    width: 20px;
    height: 2px;
    background: #333;
    transition: transform 0.2s;
}

/* ==========================================================================
   文章列表
   ========================================================================== */

.post-item {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    transition: box-shadow 0.2s;
}

.post-item:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.entry-title {
    font-size: 1.5rem;
    margin: 0 0 0.5rem;
}

.entry-title a {
    color: #333;
    text-decoration: none;
}

.entry-title a:hover {
    color: #0073aa;
}

.entry-meta {
    font-size: 0.875rem;
    color: #666;
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1rem;
}

.entry-meta a {
    color: #666;
    text-decoration: none;
}

.entry-meta a:hover {
    color: #0073aa;
}

.entry-thumbnail {
    margin: 1rem 0;
}

.entry-thumbnail img {
    width: 100%;
    height: auto;
    border-radius: 4px;
}

.entry-summary {
    color: #444;
    line-height: 1.7;
}

.tags-links {
    margin-top: 1rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag-link {
    background: #f5f5f5;
    color: #666;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    text-decoration: none;
    transition: background-color 0.2s, color 0.2s;
}

.tag-link:hover {
    background: #e5e5e5;
    color: #333;
}

/* 置顶文章标识 */
.sticky-badge {
    display: inline-flex;
    align-items: center;
    background: #0073aa;
    color: #fff;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    margin-bottom: 0.5rem;
}

.sticky-badge svg {
    width: 12px;
    height: 12px;
    margin-right: 4px;
}

/* 分页导航 */
.pagination,
.post-navigation {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin: 2rem 0;
    padding: 1rem 0;
}

.pagination a,
.pagination .current,
.post-navigation a {
    padding: 0.5rem 1rem;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
    transition: background-color 0.2s, border-color 0.2s;
}

.pagination a:hover,
.post-navigation a:hover {
    background: #f5f5f5;
    border-color: #333;
}

.pagination .current {
    background: #333;
    color: #fff;
    border-color: #333;
}

/* ==========================================================================
   单篇文章
   ========================================================================== */

.single-post {
    background: #fff;
    padding: 2rem;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
}

.single-post .entry-title {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.single-post .entry-content {
    margin: 2rem 0;
    line-height: 1.8;
}

.single-post .entry-content p {
    margin-bottom: 1.5rem;
}

.single-post .entry-content h2,
.single-post .entry-content h3,
.single-post .entry-content h4 {
    margin: 2rem 0 1rem;
    color: #333;
}

.single-post .entry-content a {
    color: #0073aa;
    text-decoration: underline;
}

.single-post .entry-content blockquote {
    border-left: 4px solid #0073aa;
    margin: 1.5rem 0;
    padding: 0.5rem 1.5rem;
    color: #666;
    font-style: italic;
}

.single-post .entry-content pre {
    background: #f5f5f5;
    padding: 1rem;
    border-radius: 4px;
    overflow-x: auto;
    font-family: "SF Mono", Monaco, "Cascadia Code", monospace;
    font-size: 0.875rem;
}

.single-post .entry-content code {
    background: #f5f5f5;
    padding: 0.125rem 0.375rem;
    border-radius: 3px;
    font-family: "SF Mono", Monaco, "Cascadia Code", monospace;
    font-size: 0.875rem;
}

/* 作者信息框 */
.author-box {
    display: flex;
    gap: 1.5rem;
    background: #f9f9f9;
    padding: 1.5rem;
    border-radius: 8px;
    margin: 2rem 0;
}

.author-avatar img {
    border-radius: 50%;
}

.author-info {
    flex: 1;
}

.author-name {
    font-size: 1.125rem;
    margin: 0 0 0.5rem;
}

.author-name a {
    color: #333;
    text-decoration: none;
}

.author-description {
    color: #666;
    font-size: 0.875rem;
    margin: 0;
}

/* ==========================================================================
   评论
   ========================================================================== */

.comments-area {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 1.5rem;
    margin-top: 2rem;
}

.comments-title {
    font-size: 1.25rem;
    margin: 0 0 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.comments-icon {
    color: #666;
}

.comment-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.comment {
    border-bottom: 1px solid #e5e5e5;
    padding: 1.5rem 0;
}

.comment:last-child {
    border-bottom: none;
}

.comment-body {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.comment-meta {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.comment-author .avatar {
    border-radius: 50%;
}

.comment-author .fn {
    font-weight: 600;
    color: #333;
}

.comment-date {
    font-size: 0.75rem;
    color: #666;
}

.comment-content {
    color: #444;
    line-height: 1.6;
}

.comment-awaiting-moderation {
    background: #fff8cd;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-size: 0.875rem;
    color: #856404;
}

.comment-actions {
    display: flex;
    gap: 1rem;
    font-size: 0.75rem;
}

.reply-link a,
.edit-link a {
    color: #0073aa;
    text-decoration: none;
}

.reply-link a:hover,
.edit-link a:hover {
    text-decoration: underline;
}

.children {
    margin-left: 2rem;
    list-style: none;
}

.comment-form {
    margin-top: 1.5rem;
}

.comment-form p {
    margin-bottom: 1rem;
}

.comment-form label {
    display: block;
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.comment-form input[type="text"],
.comment-form input[type="email"],
.comment-form input[type="url"],
.comment-form textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    font-size: 1rem;
    font-family: inherit;
}

.comment-form input:focus,
.comment-form textarea:focus {
    outline: none;
    border-color: #0073aa;
}

.comment-form .submit {
    background: #0073aa;
    color: #fff;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.2s;
}

.comment-form .submit:hover {
    background: #005a87;
}

/* ==========================================================================
   侧边栏
   ========================================================================== */

.widget-area {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 1.5rem;
    height: fit-content;
    position: sticky;
    top: 6rem;
}

.widget {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e5e5e5;
}

.widget:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.widget-title {
    font-size: 1.125rem;
    margin: 0 0 1rem;
    color: #333;
}

.widget ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.widget li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.widget li:last-child {
    border-bottom: none;
}

.widget a {
    color: #666;
    text-decoration: none;
    transition: color 0.2s;
}

.widget a:hover {
    color: #0073aa;
}

/* 搜索部件 */
.widget_search .search-form {
    width: 100%;
}

.widget_search .search-field {
    width: 100%;
}

/* ==========================================================================
   页脚
   ========================================================================== */

.site-footer {
    background: #f9f9f9;
    border-top: 1px solid #e5e5e5;
    padding: 2rem;
    margin-top: auto;
}

.footer-widgets {
    max-width: 1200px;
    margin: 0 auto 1.5rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.site-info {
    max-width: 1200px;
    margin: 0 auto;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e5e5;
}

.site-info-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.footer-menu {
    display: flex;
    list-style: none;
    gap: 1.5rem;
    margin: 0;
    padding: 0;
}

.footer-menu a {
    color: #666;
    text-decoration: none;
    font-size: 0.875rem;
}

.footer-menu a:hover {
    color: #333;
}

.copyright {
    font-size: 0.875rem;
    color: #666;
}

.copyright a {
    color: #666;
    text-decoration: none;
}

.copyright a:hover {
    color: #333;
}

.powered-by {
    margin-top: 0.5rem;
}

/* ==========================================================================
   工具类
   ========================================================================== */

.screen-reader-text {
    position: absolute !important;
    clip: rect(1px, 1px, 1px, 1px);
    width: 1px;
    height: 1px;
    overflow: hidden;
}

.skip-link {
    position: absolute;
    left: -9999px;
    top: auto;
    width: 1px;
    height: 1px;
    overflow: hidden;
}

.skip-link:focus {
    position: fixed;
    top: 0;
    left: 0;
    width: auto;
    height: auto;
    padding: 1rem;
    background: #000;
    color: #fff;
    z-index: 100001;
}

/* ==========================================================================
   响应式设计
   ========================================================================== */

@media (max-width: 768px) {
    .site-content {
        flex-direction: column;
        padding: 1rem;
    }

    #secondary {
        width: 100%;
        margin-left: 0;
        margin-top: 1.5rem;
        position: static;
    }

    .header-inner {
        justify-content: space-between;
    }

    .main-navigation {
        order: 3;
        width: 100%;
        margin-left: 0;
        margin-top: 1rem;
    }

    .menu-toggle {
        display: block;
    }

    .primary-menu {
        display: none;
        flex-direction: column;
        gap: 0;
        margin-top: 1rem;
    }

    .primary-menu.is-visible {
        display: flex;
    }

    .primary-menu li {
        padding: 0.5rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .header-search {
        margin-left: 0;
        order: 2;
        width: 100%;
        margin-top: 1rem;
    }

    .search-field {
        width: 100%;
    }

    .single-post {
        padding: 1rem;
    }

    .single-post .entry-title {
        font-size: 1.5rem;
    }

    .author-box {
        flex-direction: column;
        text-align: center;
    }

    .site-info-inner {
        flex-direction: column;
        text-align: center;
    }
}
```

- [ ] **Step 2: 创建 main.js 主脚本文件**

```javascript
/**
 * Minimal Blog 主题主脚本
 *
 * @package Minimal_Blog
 */

(function() {
    'use strict';

    /**
     * 移动端菜单切换
     */
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenu = document.querySelector('.primary-menu');

    if (menuToggle && primaryMenu) {
        menuToggle.addEventListener('click', function() {
            primaryMenu.classList.toggle('is-visible');

            const expanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
            menuToggle.setAttribute('aria-expanded', !expanded);
        });
    }

    /**
     * 搜索表单增强
     */
    const searchForms = document.querySelectorAll('.search-form');

    searchForms.forEach(function(form) {
        const searchInput = form.querySelector('.search-field');

        if (searchInput) {
            // 聚焦时添加高亮
            searchInput.addEventListener('focus', function() {
                form.classList.add('is-focused');
            });

            searchInput.addEventListener('blur', function() {
                form.classList.remove('is-focused');
            });
        }
    });

    /**
     * 平滑滚动到锚点
     */
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');

            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    /**
     * 图片懒加载 (如果浏览器不支持原生 lazy-loading)
     */
    if ('loading' in HTMLImageElement.prototype) {
        // 浏览器支持原生懒加载
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(function(img) {
            if (!img.complete) {
                img.classList.add('loading');
            }
        });
    }

    /**
     * 评论回复按钮增强
     */
    const replyLinks = document.querySelectorAll('.comment-reply-link');

    replyLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            // 隐藏其他回复表单
            document.querySelectorAll('.comment-reply-form').forEach(function(form) {
                if (form !== this) {
                    form.style.display = 'none';
                }
            }.bind(this));
        });
    });

    /**
     * 表单验证增强
     */
    const commentForm = document.querySelector('#commentform');

    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            const commentTextarea = this.querySelector('#comment');

            if (commentTextarea && commentTextarea.value.trim() === '') {
                e.preventDefault();
                commentTextarea.focus();
                commentTextarea.classList.add('error');
            }
        });
    }

    /**
     * 阅读时间估算 (可选功能)
     */
    function estimateReadingTime(content) {
        const wordsPerMinute = 200;
        const words = content.trim().split(/\s+/).length;
        const minutes = Math.ceil(words / wordsPerMinute);
        return minutes;
    }

    const entryContent = document.querySelector('.entry-content');

    if (entryContent) {
        const readingTime = estimateReadingTime(entryContent.textContent);

        if (readingTime > 1) {
            const readingTimeBadge = document.createElement('span');
            readingTimeBadge.className = 'reading-time';
            readingTimeBadge.textContent = readingTime + ' 分钟阅读';

            const entryMeta = entryContent.closest('article').querySelector('.entry-meta');
            if (entryMeta) {
                entryMeta.appendChild(readingTimeBadge);
            }
        }
    }

})();
```

- [ ] **Step 3: 提交资源文件**

```bash
git add assets/css/main.css assets/js/main.js
git commit -m "feat: 添加主样式和脚本文件"
```

---

### Task 11: 创建主题预览图和文档

**Files:**
- Create: `~/wp-themes/minimal-blog/screenshot.png`
- Create: `~/wp-themes/minimal-blog/README.md`

- [ ] **Step 1: 创建 README.md 文档**

```markdown
# Minimal Blog - WordPress 主题

一个极简风格的 WordPress 博客主题，专注于内容展示。

## 功能特性

- ✅ 极简设计，专注内容
- ✅ 响应式布局，适配移动设备
- ✅ 侧边栏支持小部件
- ✅ 文章分类和标签
- ✅ 评论系统支持
- ✅ 搜索功能
- ✅ 用户注册/登录短代码
- ✅ SEO 友好
- ✅ 快速加载

## 安装方法

### 方法一：后台上传

1. 将主题文件夹压缩为 `minimal-blog.zip`
2. 登录 WordPress 后台
3. 进入「外观」>「主题」>「安装主题」>「上传主题」
4. 选择 zip 文件并安装
5. 启用主题

### 方法二：FTP 上传

1. 将 `minimal-blog` 文件夹上传到 `/wp-content/themes/` 目录
2. 登录 WordPress 后台
3. 进入「外观」>「主题」
4. 启用 Minimal Blog 主题

## 短代码使用

### 用户注册表单

```
[user_registration]
```

### 用户登录表单

```
[user_login]
```

## 侧边栏小部件

主题支持以下默认小部件：

- 搜索
- 分类目录
- 标签云
- 近期文章
- 近期评论
- 归档

## 自定义

### 自定义 Logo

进入「外观」>「自定义」>「站点身份」上传 Logo。

### 自定义颜色

进入「外观」>「自定义」>「颜色」修改主题色。

### 导航菜单

主题支持三个菜单位置：

- 主导航 (顶部)
- 页脚导航
- 社交链接

## 浏览器支持

- Chrome (最新版)
- Firefox (最新版)
- Safari (最新版)
- Edge (最新版)

## 更新日志

### 1.0.0

- 初始版本
- 基础主题功能
- 极简设计风格

## 许可证

GPL v2 or later

## 支持

如有问题请提交 Issue。
```

- [ ] **Step 2: 生成主题预览图**

```bash
# 注意：需要手动创建 1200x900 的 screenshot.png
# 可以使用以下方法:
# 1. 使用 Photoshop/ Sketch / Figma 设计
# 2. 使用在线工具生成
# 3. 使用 ImageMagick 创建占位图
convert -size 1200x900 xc:#f5f5f5 screenshot.png
```

- [ ] **Step 3: 提交文档**

```bash
git add README.md screenshot.png
git commit -m "docs: 添加主题文档和预览图"
```

---

## 自检验证

### 1. Spec 覆盖检查

| 需求 | 实现 Task |
|------|----------|
| 文章发布与管理 | Task 6 (index.php), Task 7 (single.php) |
| 分类和标签 | Task 6, Task 7, Task 8 (archive.php) |
| 评论系统 | Task 8 (comments.php) |
| 搜索功能 | Task 3 (header.php), Task 9 (search.php) |
| 用户注册 | Task 2 (functions.php 短代码) |
| 极简风格 | Task 10 (main.css) |
| 侧边栏 | Task 5 (sidebar.php), Task 10 (CSS) |
| MySQL 数据库 | WordPress 核心处理 |

### 2. 占位符扫描

- ✅ 无 "TBD", "TODO", "implement later"
- ✅ 所有代码步骤都包含实际代码
- ✅ 所有文件路径都是精确的

### 3. 类型一致性

- ✅ 所有函数名一致 (`minimal_blog_*`)
- ✅ 所有文本域使用 `minimal-blog`

---

## 执行选择

**计划完成并保存到：** `~/wp-themes/minimal-blog/docs/superpowers/plans/2026-03-30-minimal-blog-wordpress-theme.md`

**两个执行选项：**

**1. 子代理驱动 (推荐)** - 我为每个任务调度一个全新的子代理，在任务之间进行审查，快速迭代

**2. 内联执行** - 使用 executing-plans 在此会话中批量执行任务，设置检查点审查

**选择哪种方式？**
