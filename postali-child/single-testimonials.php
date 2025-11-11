<?php
/**
 * Single Testimonials Template
 * @package Postali Child
 * @author Postali LLC
**/

$background_img = '/wp-content/uploads/2022/07/bg-banner-blog.jpg';
$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}

get_header();?>

<div id="single-testimonial">

    <section class="secondary-hero">
        <div class="banner" style="background-image: url('<?php echo checkWebpCompatibility($background_img); ?>')">
            <div class="container">
                <div class="columns">
                    <div class="column-50">
                        <div>
                            <p class="small-header">Testimonial</p>
                            <h1 class="sub-title"><?php esc_html_e( get_the_title() ); ?></h1>
                            <?php if( $banner['hero_intro_copy'] ) : ?>
                                <p class="intro-copy"><?php esc_html_e($banner['hero_intro_copy']); ?></p>
                            <?php endif; ?>
                            <?php if( $banner['hero_cta_text'] ) : ?>
                                <div class="cta-container">
                                    <p><?php esc_html_e( $banner['hero_cta_text'] ); ?></p>
                                    <a href="tel:<?php esc_html_e($phone); ?>" class="btn orange"><?php esc_html_e($readable_phone); ?></a>
                                </div>        
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="breadcrumb-container">
            <div class="container">
                <p id="breadcrumbs"><span><span><a href="/">Home</a> / <span><a href="/about/testimonials/">Testimonials</a> / <span class="breadcrumb_last" aria-current="page"><?php esc_html_e( get_the_title() ); ?></span></span></span></span></p>
            </div>
        </div>
    </section>

    <section id="panel-1">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                    <div>
                        <h2><?php the_field('testimonial_title'); ?></h2>
                        <p><?php the_field('full_testimonial'); ?></p>
                        <p class="author">- <?php the_field('author_name', $single_quote_id);  ?> <span class="star-rating">★ ★ ★ ★ ★</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer();?>