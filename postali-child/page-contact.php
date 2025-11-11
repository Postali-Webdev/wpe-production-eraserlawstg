<?php
/**
 * Template Name: Contact 
 * @package Postali Child
 * @author Postali LLC
**/
$phone = get_field('global_phone_number', 'options');
if(  preg_match( '/^(\d{3})(\d{3})(\d{4})$/', $phone,  $matches ) ) {
    $readable_phone = '(' .  $matches[1] . ') ' .$matches[2] . '-' . $matches[3];
}
get_header();?>

<div id="contact">
    <section class="secondary-hero">
        <?php get_template_part('block', 'secondary-banner', [ 'data' => get_field('hero_banner') ]); ?>
    </section>

    <section id="panel-1">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <?php the_field('p1_copy'); ?>
                    <div class="spacer-15"></div>
                    <p class="address"><?php the_field('global_full_address', 'options'); ?></p>
                    <div class="spacer-15"></div>
                    <a href="<?php the_field('global_gbp_url', 'options'); ?>" target="_blank" class="directions-link">Driving Directions</a>
                    <div class="spacer-15"></div>
                    <div class="contact">
                        <div><span class="orange-text">P </span><a href="tel:<?php esc_html_e($phone); ?>"><?php esc_html_e($readable_phone); ?></a></div>
                        <!-- comment out for now
                        <div><span class="orange-text">E </span><a href="mailto:<?php the_field('global_email_address', 'options'); ?>"><?php the_field('global_email_address', 'options'); ?></a></div>
                        -->
                    </div>
                </div>
                <div class="column-50">
                    <?php echo do_shortcode( get_field('p1_gravity_forms_shortcode') ); ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-2">
        <div class="iframe">
            <iframe src="<?php the_field('global_map_embed', 'options'); ?>" width="600" height="270" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <section id="panel-3" class="grey">
        <div class="container">
            <div class="columns">
                <div class="column-66">
                    <?php get_template_part( 'block', 'quote', ['data' => get_field('p4_testimonial')] ); ?>
                </div>
            </div>
        </div>
    </section>

</div><!-- #contact -->

<?php get_footer();?>