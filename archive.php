<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="<?php echo esc_attr(get_theme_mod('blockenix_container_type', 'container')); ?>">
        <div class="content-area">
            <h1 class="page-title"><?php echo wp_kses_post(get_the_archive_title()); ?></h1>
            <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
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
