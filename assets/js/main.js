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
     * 评论回复按钮增强
     */
    const replyLinks = document.querySelectorAll('.comment-reply-link');

    replyLinks.forEach(function(link) {
        link.addEventListener('click', function() {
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
     * 阅读时间估算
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
