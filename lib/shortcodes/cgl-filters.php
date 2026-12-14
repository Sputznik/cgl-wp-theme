<?php
function games_filters_shortcode( $atts ) {

    // Shortcode defaults
    $atts = shortcode_atts(
        array(
            'style'             => 'grid3',
            'posts_per_page'    => '-1',
            'pagination'        => '0',
            'pagination_style'  => 'default',
        ),
        $atts,
        'games_filters'
    );

    // Selected category from URL
    $selected_category = isset( $_GET['game_filter'] )
    ? sanitize_text_field( wp_unslash( $_GET['game_filter'] ) )
    : '';

    // Fetch game categories
    $game_categories = get_terms( array(
        'taxonomy'   => 'game_category',
        'hide_empty' => true,
    ) );

    // Validate selected category
    $selected_term = null;

    if ( $selected_category ) {
        $selected_term = get_term_by(
            'slug',
            $selected_category,
            'game_category'
        );

        if ( ! $selected_term ) {
            $selected_category = '';
        }
    }

    // Build Orbit taxonomy query
    $tax_query_string = '';

    if ( $selected_category ) {
        $tax_query_string = 'game_category:' . $selected_category;
    }

    // Build Orbit query shortcode
    $shortcode = '[orbit_query';

    $shortcode .= ' post_type="games"';
    $shortcode .= ' style="' . esc_attr( $atts['style'] ) . '"';
    $shortcode .= ' posts_per_page="' . esc_attr( $atts['posts_per_page'] ) . '"';
    $shortcode .= ' pagination="' . esc_attr( $atts['pagination'] ) . '"';
    $shortcode .= ' pagination_style="' . esc_attr( $atts['pagination_style'] ) . '"';

    if ( $tax_query_string ) {
        $shortcode .= ' tax_query="' . esc_attr( $tax_query_string ) . '"';
    }

    $shortcode .= ']';

    // Execute Orbit query
    $orbit_output = do_shortcode( $shortcode );

    // Get total game count
    if ( $selected_term ) {
        $total_games = (int) $selected_term->count;
    } else {
        $game_counts = wp_count_posts( 'games' );
        $total_games = isset( $game_counts->publish )
            ? (int) $game_counts->publish
            : 0;
    }

    // Archive URL
    $archive_url = get_post_type_archive_link( 'games' );

    ob_start();
    ?>

    <div class="games-filters-wrapper">

        <!-- FILTER BAR -->
        <form
            method="GET"
            action="<?php echo esc_url( $archive_url ); ?>"
            class="games-filters-form"
        >

                    
        <div class="filter-bar" role="toolbar" aria-label="Filter games by domain">

            <span class="filter-label">Filter</span>

            <div class="filter-chips">

                <button
                    class="chip <?php echo empty( $selected_category ) ? 'is-active' : ''; ?>"
                    type="submit"
                    name="game_filter"
                    value=""
                >
                    All
                </button>

                <?php if ( ! empty( $game_categories ) && ! is_wp_error( $game_categories ) ) : ?>

                    <?php foreach ( $game_categories as $category ) :

                        $category_color = get_game_category_color( $category->term_id );

                        $is_active = $selected_category === $category->slug;

                        $button_style = $category_color
                            ? ( $is_active
                                ? 'background-color: ' . $category_color . '; border-color: ' . $category_color . ';'
                                : 'border-color: ' . $category_color . ';'
                            )
                            : '';

                    ?>

                        <button
                            class="chip <?php echo $is_active ? 'is-active' : ''; ?>"
                            type="submit"
                            name="game_filter"
                            value="<?php echo esc_attr( $category->slug ); ?>"
                            style="<?php echo esc_attr( $button_style ); ?>"
                        >
                            <?php echo esc_html( $category->name ); ?>
                        </button>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <div class="filter-count" aria-live="polite">
                <?php
                echo esc_html(
                    $total_games . ' ' . ( $total_games === 1 ? 'game' : 'games' )
                );
                ?>
            </div>

        </div>


        </form>


        <!-- ORBIT QUERY OUTPUT -->
        <div class="orbit-query-output" style="margin-top: 20px;">

            <?php
            if ( trim( (string) $orbit_output ) === '' ) {
                echo '<p class="no-results-message">No games found for the selected filter.</p>';
            } else {
                echo $orbit_output; // Orbit-generated shortcode output
            }
            ?>

        </div>

    </div>

    <?php

    return ob_get_clean();
}

add_shortcode( 'games_filters', 'games_filters_shortcode' );
