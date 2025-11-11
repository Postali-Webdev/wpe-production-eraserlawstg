<?php 
/* Secondary Banner Block */
$banner = $args['data'];
$fallback_img = '/wp-content/uploads/2022/07/bg-banner-blog.jpg';
$background_img = $banner['hero_background_image'];
$primary_img = $background_img['url'] ? $background_img['url'] : $fallback_img;
$mobile_background_img = $banner['hero_mobile_background_image'];
$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}

$mobile_bg = $mobile_background_img['url'] ? $mobile_background_img['url']  : $primary_img;

?>
<!-- preloading banner image -->
<link rel="preload" as="image" href="<?php echo checkWebpCompatibility( $mobile_bg ); ?>">
<!-- /preloading banner image -->

<!-- Mobile & Desktop Banner -->
<style>
    .banner {
        background-image:url('<?php echo checkWebpCompatibility( $primary_img  ); ?>');
    }
    @media screen and (max-width: 667px) {
        .banner {
            background-image:url('<?php echo checkWebpCompatibility( $mobile_bg );  ?>');
        }
    }
</style>
<!-- /Mobile & Desktop Banner -->

<div class="banner">
    <div class="container">
        <div class="columns">
            <div class="column-50">
                <div>
                    <?php if( is_single() ) : ?>
                        <p class="small-header"><?php esc_html_e( $banner['hero_sub_title'] ); ?></p>
                        <h1 class="sub-title"><?php esc_html_e( get_the_title() ); ?></h1>
                    <?php elseif( is_search() ) : ?> 
                        <h1 class="small-header">You Searched For:</h1>
                        <p class="sub-title"><?php esc_html_e( get_search_query() ); ?></p>  
                    <?php else : ?> 
                        <h1 class="small-header"><?php esc_html_e( $banner['hero_title'] ); ?></h1>
                        <p class="sub-title"><?php esc_html_e( $banner['hero_sub_title'] ); ?></p>    
                    <?php endif; ?>
                   
                    <?php if( $banner['hero_intro_copy'] && !is_search() ) : ?>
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
    <?php if ( function_exists('yoast_breadcrumb') ) : ?>
        <div class="container">
            <?php if( is_page_template('page-testimonials.php') ) : ?>
                <p id="breadcrumbs"><span><span><a href="/">Home</a> / <span><a href="/about/">About</a> / </span><span class="breadcrumb_last" aria-current="page">Testimonials</span></span></span></p>
            <?php else : ?>
                <?php yoast_breadcrumb('<p id="breadcrumbs">','</p>');  ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>