<?php /* Accordion Block */ 
$accordion = $args['data'];

if( $accordion["accordions"] ) : 
    $is_two_column = $accordion['two_column'];
    $accordion_data = $accordion['accordions'];
    $accordion_count = 0;
    $total_accordions = count($accordion_data);
?>

<div class="columns">
    <?php foreach( $accordion_data as $accordion) : $accordion_count++;
        $single_accordion = $accordion['accordion'];?>
        <?php if( $is_two_column === TRUE && $total_accordions > 4 && $accordion_count === 1) :  ?>
            <div class="column-50">
        <?php endif; ?>
        <div class="accordions">
            <div class="accordions_title">
                <h3><?php echo $single_accordion['title']; ?></h3><span class="icon"></span></div>
            <div class="accordions_content">
                <?php echo $single_accordion['description']; ?>
            </div>
        </div>
        <?php if( $is_two_column === TRUE && $total_accordions > 4 && $accordion_count === 3) :  ?>
            </div>
            <div class="column-50">
        <?php endif; if ( $is_two_column === TRUE && $total_accordions > 4 && $accordion_count == $total_accordions ) : ?>
            </div>
        <?php endif;?> 
    <?php endforeach; ?>
    </div>

<?php endif; ?>