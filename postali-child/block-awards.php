<?php /* Awards Block */ ?>
<div class="awards-container">
    <?php while( have_rows('awards', 'options') ) : the_row();
    $award_img = get_sub_field('award'); ?>
    <div class="award-wrap">
        <div class="award" style="background-image: url('<?php echo checkWebpCompatibility( $award_img['url'] ); ?>');"></div>
    </div>
    <?php endwhile; ?>
</div>