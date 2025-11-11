<?php
/**
 * Template Name: Practice Area Interior
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div id="practice-area-interior">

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

<section id="panel-2" class="grey">
    <div class="container">
        <div class="columns">
            <div class="column-66">
                <?php get_template_part( 'block', 'awards'); ?>
            </div>
        </div>
    </div>
</section>

<section id="panel-3">
    <div class="container">
        <div class="columns">
            <div class="column-66">
                <?php get_template_part( 'block', 'quote', ['data' => get_field('p5_testimonial')] ); ?>
            </div>
        </div>
    </div>
</section>

</div><!-- #practice-area-interior -->

<?php get_footer();?>