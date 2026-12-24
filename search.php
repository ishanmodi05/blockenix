<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="<?php echo esc_attr(get_theme_mod('blockenix_container_type', 'container')); ?>">
        <div class="content-area">
            <h1 class="page-title"><?php printf(esc_html__('Search results for: %s', 'blockenix'), esc_html(get_search_query())); ?></h1>
            <?php get_search_form(); ?>
            <?php if (have_posts()) : ?>
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('templates/content');
                endwhile;

                the_posts_pagination();
                ?>
            <?php else : ?>
                <p><?php esc_html_e('Nothing matched your search. Try another word.', 'blockenix'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
