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
