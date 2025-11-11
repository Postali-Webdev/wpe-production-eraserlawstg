<?php
/**
 * Template Name: Practice Area Parent
 * @package Postali Child
 * @author Postali LLC
**/
get_header();
$background_img = get_field('p4_background_image');
?>

<div id="practice-area-parent">

    <section class="secondary-hero">
        <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner') ]); ?>
    </section>
    
    <section id="panel-1">
        <div class="container">
            <div class="columns">
                <div class="column-33">
                    <h2><?php the_field('p1_title'); ?></h2>
                    <p class="large-paragraph"><?php the_field('p1_sub_title'); ?></p>
                </div>
                <div class="column-66">
                    <div>
                        <?php the_field('p1_copy'); ?>
                    </div>
                </div>
            </div>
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

    <?php if( have_rows('p3_content_block') ) : $count = 0;?>
    <section id="panel-3">
        <div class="container">
            <!-- <div class="columns"> -->
            <?php while( have_rows('p3_content_block') ) : the_row(); $count++; ?>
            <div id="block-<?php esc_html_e($count); ?>" class="columns flexible-content-block">
                <div class="column-33">
                    <div>
                        <h2><?php the_sub_field('block_title'); ?></h2>
                        <p class="large-paragraph"><?php the_sub_field('block_sub_title'); ?></p>
                    </div>
                </div>
                <div class="column-66">
                    <div>
                        <?php the_sub_field('block_copy'); ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <!-- </div> -->
        </div>
    </section>
    <?php endif; ?>

    <?php $faq_block = get_field('p4_faq_block');  if( $faq_block['accordions'] ) : ?>
    <section id="panel-4" style="background-image: url('<?php echo checkWebpCompatibility($background_img['url']); ?>')" alt="<?php esc_html_e($background_img['alt']); ?>" title="<?php esc_html_e($background_img['title']); ?>"> 
        <div class="container">
            <div class="columns">
                <div class="column-full">
                    <div>
                        <h2><?php the_field('p4_title'); ?></h2>
                        <p class="large-paragraph"><?php the_field('p4_sub_title'); ?></p>
                        <?php get_template_part('block', 'accordion', ['data' => $faq_block]); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section id="panel-5" class="<?php echo $faq_block['accordions'] ? '' : 'grey-bg'; ?>">
            <div class="container">
                <div class="columns">
                    <div class="column-66">
                        <?php get_template_part( 'block', 'quote', ['data' => get_field('p5_testimonial')] ); ?>
                    </div>
                </div>
            </div>
    </section>
    


</div><!-- #practice-area-parent -->

<?php get_footer();?>