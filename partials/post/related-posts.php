<?php
/*
*
 * The template for displaying related posts based on custom meta fields.
 */

    
    $category_id = $args['category_id'] ?? 0;
    $game_id = $args['game_id'] ?? 0;
    $category_name = $args['category_name'] ?? 'Games';
    $category_color = $args['category_color'] ?? '#fff';
    $shortcode_str = do_shortcode("[orbit_query style='related' post_type='games' tax_query='game_category:{$category_name}' post__not_in='{$game_id}' posts_per_page='3' orderby='date' order='DESC']");

    if (!empty($shortcode_str)) : ?>
        <div class="related-posts">
            <div class="container">
                <div class="row" style="display: flex; align-items: center; justify-content: space-between; padding-left:27px; padding-right:27px;">
                    <div style="flex:1;">
                        <div class="rel-ey mt-2">Also in the <?php echo esc_html( $category_name ); ?> domain</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <?php echo $shortcode_str; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif;

?>
