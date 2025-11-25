<?php
/**
 * Main template file.
 *
 * @package linkshop
 */

get_header(); ?>
<div class="container">
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
            <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="entry-summary"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
<?php else : ?>
    <p><?php esc_html_e('مطلبی یافت نشد.', 'linkshop'); ?></p>
<?php endif; ?>
</div>
<?php get_footer();
