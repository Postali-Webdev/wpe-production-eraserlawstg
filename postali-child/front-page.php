<?php
/**
 * Template Name: Landing Page
 * @package Postali Child
 * @author Postali LLC
**/

// ACF
$background_img = get_field('hero_background_image') ? get_field('hero_background_image') : '/wp-content/uploads/2022/07/bg-banner-home.jpg';
$mobile_background_img = get_field('hero_mobile_background_image');
$default_testimonial = get_field('default_testimonial', 'options');
$review_img = get_field('hero_review_image');
$p1_learn_more_link = get_field('p1_cta_link');
$monogram = get_field('default_monogram', 'options');
$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}
// pass in hero images for desktop and mobile
get_header('', ['banner_images' => ['desktop' => $background_img['url'], 'mobile' => $mobile_background_img['url'] ]]);
?>
<!-- preloading banner image -->
<link rel="preload" as="image" href="<?php echo checkWebpCompatibility($mobile_background_img['url']); ?>">
<!-- /preloading banner image -->

<div id="front-page">
    <section class="hero" id="home-hero">
        <div class="container">
            <div class="columns">
                <div class="column-full">
                    <div class="monogram-container">
                        <img src="<?php esc_html_e($monogram['url']); ?>" alt="<?php esc_html_e($monogram['alt']); ?>" class="monogram">
                        <h1 class="small-header"><?php the_field('hero_title'); ?></h1>
                    </div>
                </div>
            </div>
            <div class="columns copy-container">
                <div class="column-50">
                    <p class="sub-title"><?php the_field('hero_sub_title'); ?></p>
                </div>
                <div class="vertical-divide"></div>
                <div class="column-50 intro-copy">
                    <?php the_field('hero_intro_copy'); ?>
                </div>
            </div>
            <div class="columns">
                <div class="column-full">
                    <div class="cta-container">
                        <p class="cta-text"><?php the_field('hero_cta_text'); ?></p>
                        <a href="tel:<?php esc_html_e($phone); ?>" class="btn orange"><?php esc_html_e($readable_phone); ?></a>
                        <div class="spacer-30"></div>
                    </div>
                    <div class="review-container">
                        <span class="star-rating">★ ★ ★ ★ ★</span>
                        <a href="/about/testimonials/" class="hide-hover">
                            <div class="review-logo-row"><span class="rating">5.0</span><img src="<?php esc_html_e($review_img['url']); ?>" alt="<?php esc_html_e($review_img['alt']); ?>" class="review-logo"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-1">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <h2><?php the_field('p1_title'); ?></h2>
                    <p class="large-paragraph"><?php the_field('p1_sub_title'); ?></p>
                    <div class="spacer-30"></div>
                    <a href="<?php esc_html_e($p1_learn_more_link['url']); ?>" class="link-text"><?php esc_html_e($p1_learn_more_link['title']); ?></a>
                </div>
                <div class="column-50 block">
                    <?php the_field('p1_copy'); ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-2-new" class="grey">
        <div class="container">
            <div class="columns">
                <div class="column-full block">
                    <p class="small-title"><?php the_field('p4_small_title'); ?></p>
                    <h2><?php the_field('p4_large_title'); ?></h2>
                    <p class="large-paragraph"><?php the_field('p4_intro_copy'); ?></p>
                </div>
            </div>
                
            <div class="spacer-30"></div>
                
            <div class="columns practice-areas">
            <?php if( have_rows('p4_practice_areas') ): ?>
            <?php while( have_rows('p4_practice_areas') ): the_row(); ?>

                <?php
                $featured_post = get_sub_field('practice_area_page');
                if( $featured_post ):
                    $hero = get_field('hero_banner', $featured_post->ID);
                    if($hero) {
                        $bg_img = $hero[ 'hero_background_image' ]['url'];
                    }
                    $permalink = get_permalink( $featured_post->ID );
                endif; ?>

                <div class="column-33">
                    <div class="pa-img">
                        <img src="<?php echo $bg_img; ?>" alt="">
                    </div>
                    <div class="pa-content">
                        <p class="title"><?php the_sub_field('practice_area_title'); ?></p>
                        <p class="description"><?php the_sub_field('short_description'); ?></p>
                    </div>
                    <a href="<?php echo esc_html( $permalink ) ?>" class="btn white"> <?php the_sub_field('button_text'); ?></a>
                </div>

            <?php endwhile; ?>
            <?php endif; ?>
            </div>

            <div class="spacer-60"></div>
                
            <div class="columns practice-areas-others">

                <div class="column-full block">
                    <h3><?php the_field('p4_large_title_other'); ?></h3>
                    <p class="large-paragraph"><?php the_field('p4_other_copy'); ?></p>
                </div>


            <?php if( have_rows('p4_practice_areas_other') ): ?>
            <?php while( have_rows('p4_practice_areas_other') ): the_row(); ?>

                <?php
                $featured_post = get_sub_field('practice_area_page');
                if( $featured_post ):
                    $hero = get_field('hero_banner', $featured_post->ID);
                    if($hero) {
                        $bg_img = $hero[ 'hero_background_image' ]['url'];
                    }
                    $permalink = get_permalink( $featured_post->ID );
                endif; ?>

                <div class="column-50">
                    <div class="pa-content">
                        <p class="title"><?php the_sub_field('practice_area_title'); ?></p>
                        <p class="description"><?php the_sub_field('short_description'); ?></p>
                        <a href="<?php echo esc_html( $permalink ) ?>" class="arrow"><span class="icon-arrow-right2"></span></a>
                    </div>
                </div>

            <?php endwhile; ?>
            <?php endif; ?>
            </div>

        </div>
    </section>

    <section id="panel-3-new">
        <div class="container">
            <div class="columns skinny">
                <div class="column-50">
                    <h2><?php the_field('p3_title_new'); ?></h2>
                </div>
                <div class="column-50">
                    <p class="large-paragraph"><?php the_field('p3_copy_new'); ?></p>
                </div>
            </div>
            <div class="spacer-30"></div>
            <div class="columns">
                <div class="column-66 process">
                <?php $n=1 ?>
                <?php if( have_rows('p3_process') ): ?>
                <?php while( have_rows('p3_process') ): the_row(); ?>  
                    <div class="process-block">
                        <div class="title">
                            <div class="number"><?php echo $n; ?></div> <span class="text"><?php the_sub_field('step'); ?></span>
                        </div>
                        <div class="copy">
                            <p><?php the_sub_field('copy'); ?></p>
                        </div>
                    </div>
                    <?php $n++; ?>
                <?php endwhile; ?>
                <?php endif; ?> 
                </div>
            </div>
        </div>
    </section>


    <section id="panel-2" class="monogram-panel">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                <?php 
                $image = get_field('monogram_image');
                if( !empty( $image ) ): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="monogram"/>
                <?php endif; ?>
                    <?php the_field('p2_copy'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="courts">
        <div class="container">
            <div class="columns">
                <div class="column-50 image">
                <?php 
                $image = get_field('courts_left_panel_image');
                if( !empty( $image ) ): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>"/>
                <?php endif; ?>
                </div>
                <div class="column-50 padded">
                    <?php the_field('courts_copy'); ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-3">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                    <h2><?php the_field('p3_title'); ?></h2>
                    <?php the_field('p3_copy'); ?>
                </div>
                <?php if( have_rows('p3_icon_cards') ) : ?>
                <div class="column-full">
                    <div class="support-cards-list">
                        <?php while( have_rows('p3_icon_cards') ) : the_row();
                        $icon = get_sub_field('icon'); ?>
                            <div class="support-card">
                                <div class="support-icon" style="background-image: url('<?php esc_html_e($icon['url']); ?>');"></div>
                                <?php the_sub_field('copy'); ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <!-- hide for now
                <div class="column-66">
                    <?php // get_template_part('block', 'attorney-excerpt'); ?>
                </div>
                -->
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="faqs">
        <div class="container">
            <div class="columns">
                <div class="column-66 centered center">

                <h2><?php the_field('faq_panel_headline'); ?></h2>

                <?php if( have_rows('faqs') ): ?>
                    <div class="accordions">
                    <?php while( have_rows('faqs') ): the_row(); ?>  
                    
                        <div class="accordions_title">
                            <h3><?php the_sub_field('question'); ?></h3><span></span>
                        </div>
                        <div class="accordions_content">
                            <p><?php the_sub_field('answer'); ?></p>
                        </div>
                    
                    <?php endwhile; ?>
                    </div>
                <?php endif; ?> 
                </div>
            </div>
        </div>
    </section>


</div><!-- #front-page -->

<?php get_footer();?>