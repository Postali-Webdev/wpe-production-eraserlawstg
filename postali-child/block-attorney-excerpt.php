<?php
/* Attorney Excerpt Block */ 

$args = [
    'post_type'         => 'attorneys',
    'p'                 => 154,
    'post_status'       => 'publish',
    'posts_per_page'    => 1,
];
$query = new WP_Query($args);


?>
<?php if( $query->have_posts() ) : ?>
<div class="attorney">
    <?php while( $query->have_posts() ) : $query->the_post(); //var_dump($query->the_post());?>
    <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="" class="attorney_img">
        <p class="attorney_name">Attorney <?php the_field('full_name', get_the_ID()); ?></p>
        <?php if( is_front_page() && have_rows('practice_areas', get_the_ID()) ) : $count = 0; $total = count( get_field('practice_areas', get_the_ID()) ); ?>
            <p class="orange-text attorney_practice-areas">
                <?php while( have_rows('practice_areas', get_the_ID()) ) : the_row(); $count++;?>
                    <?php the_sub_field('practice_area'); echo ( $count < $total ? ',' : '' );?>
                <?php endwhile; ?>
            </p>
        <?php endif; ?>
            <p class="attorney_excerpt">
            <?php 
            if( is_front_page() ) {
                the_field('description_excerpt');
            } else {
                the_field('intro_copy');
            }
                ?>
            </p>
            <a href="<?php echo get_the_permalink(); ?>" title="attorney bio page" class="btn orange attorney_link bordered">Meet Chad</a>
    <?php endwhile; ?>
</div>
<?php endif; wp_reset_postdata(); ?>
