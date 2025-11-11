<?php
/**
 * Single Attorneys Template
 * @package Postali Child
 * @author Postali LLC
**/

$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}
get_header();?>

<div id="single-attorney">

    <div class="breadcrumb-container">
        <?php if ( function_exists('yoast_breadcrumb') ) : ?>
            <div class="container">
            <p id="breadcrumbs"><span><span><a href="/">Home</a> / <span><a href="/about/">About</a> / </span><span class="breadcrumb_last" aria-current="page">Chad Reichwald</span></span></span></p>
            </div>
        <?php endif; ?>
    </div>

    <section class="secondary-hero">
        <div class="container">
            <div class="columns">
                <div class="column-33">
                    <img src="<?php esc_html_e( get_the_post_thumbnail_url() ); ?>" alt="attorney bio picture">
                </div>
                <div class="column-66">
                    <h1 class="small-header">About <?php the_field('full_name'); ?></h1>
                    <p class="sub-title"><?php the_field('sub_title'); ?></p>
                    <p class="intro-copy"><?php esc_html_e(get_field('intro_copy')); ?></p>
                    <div class="cta-container">
                        <p>Contact Eraser Law Today</p>
                        <a href="tel:<?php esc_html_e($phone); ?>" class="btn orange bordered"><?php esc_html_e($readable_phone); ?></a>
                    </div>  
                </div>
            </div>
        </div>
    </section>

    <section id="panel-1">
        <div class="container">
            <div class="columns right">
                <div class="column-66">
                    <?php the_field('full_description'); ?>
                    <?php get_template_part('block', 'accordion', ['data' => get_field('qualifications_block')]); ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-2" class="grey">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                <?php get_template_part( 'block', 'quote' ); ?>
                </div>
            </div>
        </div>
    </section>


</div>

<?php get_footer();?>