<?php
/**
 * Single Blog Post Template
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div id="post">
    <section class="secondary-hero">
        <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner') ]); ?>
    </section>

    <section id="content-panel">
        <div class="container">
            <div class="columns">
                <div class="column-66 block">
                    <p class="author-date"><span><span class="orange-text">POSTED ON&nbsp;&nbsp;</span><?php esc_html_e( get_the_date() );?></span><span><span class="orange-text">AUTHOR&nbsp;&nbsp;</span><?php esc_html_e( get_the_author() );?></span></p>
                    <div class="spacer-30"></div>
                    <?php the_content(); ?>
                </div>
                <div class="column-33">
                    <?php get_template_part('block', 'sidebar-contact'); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer();?>