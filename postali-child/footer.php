<?php
/**
 * Theme footer
 *
 * @package Postali Child
 * @author Postali LLC
**/
$background_img = get_field('pre_footer_background_image', 'options');
$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}
?>

<footer>
    <?php if( !is_page_template('page-contact.php')) : ?>
    <section id="pre-footer" style="background-image: url('<?php echo checkWebpCompatibility($background_img['url']); ?>');">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <h2><?php the_field('pre_footer_title', 'options'); ?></h2>
                    <p class="large-paragraph"><?php the_field('pre_footer_sub_title', 'options'); ?></p>
                    <?php the_field('pre_footer_copy', 'options'); ?>
                    <div class="spacer-30"></div>
                    <div>
                        <p class="footer-cta-text"><?php the_field('pre_footer_cta_text', 'options'); ?></p>
                        <a href="tel:<?php esc_html_e($phone); ?>" class="btn orange"><?php esc_html_e($readable_phone); ?></a>
                    </div>
                </div>
                <div class="column-50 footer-form"> 
                    <div class="pre-footer-awards">
                    <?php while( have_rows('awards', 'options') ) : the_row();
                    $image = get_sub_field('award');
                    if( !empty( $image ) ): ?>
                        <div class="award-img"> 
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        </div>
                    <?php endif; ?>
                    <?php endwhile; ?>
                    </div>
                    <?php echo do_shortcode(get_field('pre_footer_gravity_form_shortcode', 'options')); ?>
                </div>
            </div>
        </div>
    </section> 
    <?php endif; ?>

    <!-- Utility Footer -->
    <section id="copyright">
        <div class="container">
            <div class="columns">
                <div class="column-25">
                    <?php echo the_custom_logo(); ?>
                    <?php if( have_rows('global_social_links', 'options') ) : ?>
                    <div class="social-links">
                        <?php while( have_rows('global_social_links', 'options') ) : the_row(); 
                        $social_icon = get_sub_field('icon'); ?>
                            <a href="<?php the_sub_field('link'); ?>" target="_blank" title="social media link" style="background-image: url('<?php esc_html_e( $social_icon['url'] ); ?>');" class="social-link hide-hover"></a>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="column-25">
                    <p class="address"><a target="_blank" href="<?php the_field('global_gbp_url', 'options'); ?>"><?php the_field('global_full_address', 'options'); ?></a></p>
                </div>
                <div class="column-25 contact-links">
                    <span><span class="orange-text">P</span><a href="tel:<?php esc_html_e($phone); ?>"><?php esc_html_e($readable_phone); ?></a></span>
                    <!-- comment out for now
                    <span><span class="orange-text">E</span><a href="mailto:<?php the_field('global_email_address', 'options'); ?>"><?php the_field('global_email_address', 'options'); ?></a></span>
                    -->
                </div>
                <div class="column-25">
                    <div class="copyright-links">
                        <p class="copyright-year">Copyright &copy; <?php echo date('Y'); ?> Eraser Law Firm</p>
                        <?php if(is_page_template('front-page.php')) { ?>
                        <a href="https://www.postali.com" title="Site design and development by Postali" target="blank"><img src="https://www.postali.com/wp-content/themes/postali-site/img/postali-tag.png" alt="Postali | Results Driven Marketing" style="display:block; max-width:250px; margin:30px 0 0;"></a>
                        <?php } ?>
                    </div>
                </div>
                <div class="spacer-15"></div>
                <div class="column-full">
                    <?php wp_nav_menu( [ 'container' => false, 'theme_location' => 'footer-nav' ] ); ?> 
                </div>
            </div>
        </div>
    </section>

</footer>

<?php wp_footer(); ?>

</body>
</html>


