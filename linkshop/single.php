<?php
/**
 * Single post template.
 *
 * @package linkshop
 */

get_header(); ?>
<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <div class="entry-meta"><?php the_time(get_option('date_format')); ?></div>
            <div class="entry-content"><?php the_content(); ?></div>
            <?php comments_template(); ?>
        </article>
    <?php endwhile; ?>
</div>
<?php get_footer();
