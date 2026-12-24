<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="<?php echo esc_attr(get_theme_mod('blockenix_container_type', 'container')); ?>">
        <div class="content-area">
            <h1 class="page-title"><?php echo esc_html(is_home() && !is_front_page() ? single_post_title('', false) : __('Latest Posts', 'blockenix')); ?></h1>

            <?php if (have_posts()) : ?>
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('templates/content');
                endwhile;

                the_posts_pagination();
                ?>
            <?php else : ?>
                <p><?php esc_html_e('No posts found.', 'blockenix'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
