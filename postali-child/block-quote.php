<?php 
    /* Quote Block */
    
if( $args['data'] ) {
    $single_quote = $args['data'];
    $single_quote_id = $single_quote->ID;
} else {
    $single_quote_id = get_field('default_testimonial', 'options')->ID;
}

?>
<div class="quote-block">
    <img src="/wp-content/uploads/2022/07/icon-quote.svg" alt="quote icon" class="quote-icon">
    <h2><?php the_field('testimonial_title', $single_quote_id); ?></h2>
    <p class="large-paragraph"><?php the_field('testimonial_excerpt', $single_quote_id); ?></p>
    <p class="author"><?php the_field('author_name', $single_quote_id);  ?> <span class="star-rating">★ ★ ★ ★ ★</span></p>
</div>