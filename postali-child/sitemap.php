<?php
/**
 * Template Name: Sitemap
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div id="post">
    <section class="secondary-hero">
        <div class="banner">
            <div class="container">
                <div class="columns">
                    <div class="column-50">
                        <div>
                            <p class="small-header">Eraser Law</p>
                            <h1 class="sub-title"><?php esc_html_e( get_the_title() ); ?></h1>
                        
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
    </section>

    <section id="content-panel">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <ul class="root">
                        <h3>Pages</h3>
                        <?php echo wp_list_pages("title_li="); ?>
                    </ul>
                </div>
                <div class="column-50">
                    <ul class="root">
                        <h3>Blogs</h3>
                        <?php echo wp_get_archives('type=postbypost'); ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer();?>