<?php
/**
 * Template Name: Testimonials 
 * @package Postali Child
 * @author Postali LLC
**/
$paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
$args = [
    'post_type'         => 'testimonials',
    'post_status'       => 'publish',
    'posts_per_page'    => 4,
    'paged'             => $paged
];

$query = new WP_Query($args);

get_header();?>
<div id="testimonials">

<section class="secondary-hero">
    <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner', 300) ]); ?>
</section>

<section class="posts-panel">
<?php if( $query->have_posts() ) : ?>
   <div class="container">
        <div class="columns">
            <div class="column-full">
                <?php while( $query->have_posts() ) : $query->the_post(); ?>
                    <div class="columns post">
                        <div class="column-33">
                            <h2><?php the_field('testimonial_title', get_the_ID()); ?></h2>
                        </div>
                        <div class="column-66">
                            <div>
                                <p class="author-date"><span><span class="orange-text">POSTED ON&nbsp;&nbsp;</span><?php esc_html_e( get_the_date() );?></span><span><span class="orange-text">AUTHOR&nbsp;&nbsp;</span><?php the_field('author_name', get_the_ID()); ?></span> </p>
                                <p><?php the_field('full_testimonial', get_the_ID()); ?></p>
                                <a href="<?php esc_html_e( get_the_permalink() ); ?>" class="btn orange bordered">Read Testimonial</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>            
                <div id="pagination">
                <?php echo paginate_links( array(
                            'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                            'total'        => $query->max_num_pages,
                            'current'      => max( 1, get_query_var( 'paged' ) ),
                            'format'       => '?paged=%#%',
                            'show_all'     => false,
                            'type'         => 'plain',
                            'end_size'     => 2,
                            'mid_size'     => 1,
                            'prev_next'    => true,
                            'prev_text'    => __( '<span></span>', 'textdomain' ),
                            'next_text'    => __( '<span></span>', 'textdomain' ),
                            'add_args'     => false,
                            'add_fragment' => '',
                        ) ); ?>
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
