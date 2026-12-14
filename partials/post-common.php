
<?php
$game_id = get_the_ID();

// Game title
$game_title = get_the_title();

// Game subtitle
$game_subtitle = get_post_meta( $game_id, 'game_subtitle', true );

// Game excerpt
$game_excerpt = get_the_excerpt();

// Description fallback
$game_description = ! empty( $game_excerpt )
    ? $game_excerpt
    : $game_subtitle;

// Release year
$game_year = get_post_meta( $game_id, 'game_year', true );

// Featured image
$thumbnail = wp_get_attachment_image_src(
    get_post_thumbnail_id( $game_id ),
    'post-thumbnail'
);

// Game categories
$categories = get_the_terms( $game_id, 'game_category' );

// Game tags
$tags = get_the_terms( $game_id, 'game_tag' );

// Primary category
$primary_category = (
    ! empty( $categories ) &&
    ! is_wp_error( $categories )
) ? $categories[0] : null;

// Primary category slug
$category_slug = $primary_category
    ? $primary_category->slug
    : '';

// Primary category name
$category_name = $primary_category
    ? $primary_category->name
    : '';

// Primary category color
$category_color = $primary_category
    ? get_game_category_color( $primary_category->term_id )
    : '';
?>

<article
    class="game-card"
    data-domain="<?php echo esc_attr( $category_slug ); ?>"
    data-title="<?php echo esc_attr( strtolower( $game_title ) ); ?>"
    role="listitem"
>
    <a href="<?php echo esc_url( get_permalink( $game_id ) ); ?>">

        <div class="game-cover">
            <?php if ( ! empty( $thumbnail[0] ) ) : ?>
                <img
                    src="<?php echo esc_url( $thumbnail[0] ); ?>"
                    alt="<?php echo esc_attr( $game_title ); ?>"
                    loading="lazy"
                >
            <?php endif; ?>
        </div>

        <div
            class="game-domain-bar <?php echo esc_attr( $category_slug ); ?>"
            <?php if ( $category_color ) : ?>
                style="background-color: <?php echo esc_attr( $category_color ); ?>;"
            <?php endif; ?>
        ></div>

        <div class="game-body">

            <div class="game-name">
                <?php echo esc_html( $game_title ); ?>
            </div>

            <?php if ( $game_description ) : ?>
                <p class="game-desc">
                    <?php echo esc_html( $game_description ); ?>
                </p>
            <?php endif; ?>

            


<?php
$game_labels = array();

// Primary category
if ( $primary_category ) {
    $game_labels[] = array(
        'name'  => $primary_category->name,
        'class' => 'game-tag domain ' . $category_slug,
        'style' => $category_color
            ? 'border-color: ' . $category_color . ';'
            : ''
    );
}

// Game tags
if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
    foreach ( $tags as $tag ) {
        $game_labels[] = array(
            'name'  => $tag->name,
            'class' => 'game-tag',
            'style' => ''
        );
    }
}
?>

<?php if ( ! empty( $game_labels ) ) : ?>
    <div class="game-tags"><?php
        foreach ( $game_labels as $label ) {
            echo '<span class="' . esc_attr( $label['class'] ) . '"';

            if ( $label['style'] ) {
                echo ' style="' . esc_attr( $label['style'] ) . '"';
            }

            echo '>' . esc_html( $label['name'] ) . '</span>';
        }
    ?></div>
<?php endif; ?>




            <?php if ( $game_year ) : ?>
                <div class="game-year">
                    <?php echo esc_html( $game_year ); ?>
                </div>
            <?php endif; ?>

        </div>

    </a>
</article>
