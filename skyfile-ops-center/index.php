<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <section class="card">
            <h1><?php bloginfo('name'); ?> Bulletin</h1>
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article style="margin-bottom:1.2rem;">
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div><?php the_excerpt(); ?></div>
                    </article>
                <?php endwhile; ?>
                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <p>No operational posts available.</p>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php
get_footer();
