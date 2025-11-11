<?php
/**
 * Template Name: Practice Areas Landing
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div id="practice-areas-landing">
    <section class="secondary-hero">
        <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner') ]); ?>
    </section>

    <section id="panel-1">
        <div class="container">
            <?php if( have_rows('p1_practice_areas') ) : ?>
                <div class="practice-area-container">
                    <?php while( have_rows('p1_practice_areas') ) : the_row();
                    $practice_area_id = get_sub_field('practice_area')->ID;
                    $pa_image = get_field('hero_banner', $practice_area_id);
                    $children = wp_list_pages("title_li=&child_of=" . $practice_area_id . "&echo=0");
                    
                    ?>
                    <div>
                        <div class="practice-area link-finder sheen" style="background-image: url('<?php echo checkWebpCompatibility($pa_image['hero_background_image']['url']); ?>');">
                            <div class="practice-area_wrapper">
                                <a href="<?php esc_html_e( get_the_permalink($practice_area_id) ); ?>"><h2 class="title"><?php esc_html_e(get_the_title($practice_area_id)); ?></h2></a>
                            </div>
                        </div>
                        <div class="practice-area_details">
                        <a class="mobile-title" href="<?php esc_html_e( get_the_permalink($practice_area_id) ); ?>"><h2 class="title"><?php esc_html_e(get_the_title($practice_area_id)); ?></h2></a>
                            <p><?php the_field('short_description', $practice_area_id); ?></p>
                            <?php if( $children ) : ?>
                            <ul>
                                <?php echo $children; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if( have_rows('awards', 'options')) : ?>
    <section id="panel-2" class="grey">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                    <?php get_template_part( 'block', 'awards'); ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

</div><!-- #practice-areas-landing -->

<?php get_footer();?>