<?php
/**
 * Template Name: Blog
 * 
 * @package Postali Child
 * @author Postali LLC
 */

get_header(); ?>

<div id="posts-page">

    <section class="secondary-hero">
        <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner', 271) ]); ?>
    </section>

    <section class="posts-panel">
    <?php if( have_posts() ) : ?>
       <div class="container">
            <div class="columns">
                <div class="column-full">
                    <?php while( have_posts() ) : the_post(); ?>
                        <div class="columns post">
                            <div class="column-33">
                                <h2><?php esc_html_e( get_the_title() ); ?></h2>
                            </div>
                            <div class="column-66">
                                <div>
                                    <p class="author-date"><span><span class="orange-text">POSTED ON&nbsp;&nbsp;</span><span><?php esc_html_e( get_the_date() );?></span></span><span><span class="orange-text">AUTHOR&nbsp;&nbsp;</span><?php esc_html_e( get_the_author() );?></span> </p>
                                    <p class="excerpt"><?php echo( get_the_excerpt() ); ?></p>
                                    <a href="<?php esc_html_e( get_the_permalink() ); ?>" class="btn orange bordered">Read Article</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>            
                    <div id="pagination">
                        <?php echo get_custom_pagination(); ?>
                    </div>
                </div>
            </div>
       </div>
    <?php else : ?>
        <div class="container">
            <div class="columns">
                <div class="column-full">
                    <div>
                        <h2>No Results</h2>
                        <p>It looks like we can't find what you're looking for...</p>
                        <a href="/" class="btn orange bordered">Return To Home</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; wp_reset_postdata();?>
    </section>
</div>

<?php get_footer(); ?>
