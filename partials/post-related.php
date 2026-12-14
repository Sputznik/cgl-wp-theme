
<?php
global $post;

// Featured image
$thumbnail = wp_get_attachment_image_src(
    get_post_thumbnail_id( $post->ID ),
    'post-thumbnail'
);

// Post title
$post_title = get_the_title( $post->ID );

// Post permalink
$post_link = get_permalink( $post->ID );

// Post description
$post_description = get_the_excerpt( $post->ID );

// Fallback if excerpt is empty
if ( empty( $post_description ) ) {
    $post_description = wp_trim_words(
        wp_strip_all_tags( get_the_content( null, false, $post->ID ) ),
        25
    );
}
?>

<a class="rel-card" href="<?php echo esc_url( $post_link ); ?>">

    <div class="rel-img">
        <?php if ( !empty( $thumbnail[0] ) ) : ?>
            <img
                src="<?php echo esc_url( $thumbnail[0] ); ?>"
                alt="<?php echo esc_attr( $post_title ); ?>"
                loading="lazy"
            >
        <?php endif; ?>
    </div>

    <div class="rel-name">
        <?php echo esc_html( $post_title ); ?>
    </div>

    <p class="rel-desc">
        <?php echo esc_html( $post_description ); ?>
    </p>

</a>
