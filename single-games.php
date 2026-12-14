
<?php
/**
 * Single Game Template
 */

get_header();
?>

<div id="content" class="container-fluids single-game-page">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <?php
        $game_id = get_the_ID();

        // Game subtitle
        $game_subtitle = get_post_meta( $game_id, 'game_subtitle', true );

        // Game excerpt
        $game_excerpt = get_the_excerpt();

        // Release year
        $game_year = get_post_meta( $game_id, 'game_year', true );

        // Game categories
        $categories = get_the_terms( $game_id, 'game_category' );

        // Game tags
        $tags = get_the_terms( $game_id, 'game_tag' );

        // Primary category
        $primary_category = (
            ! empty( $categories ) &&
            ! is_wp_error( $categories )
        ) ? $categories[0] : null;

        // Primary category color
        $category_color = $primary_category
            ? get_game_category_color( $primary_category->term_id )
            : '';

        // Commission page URL
        $commission_page = get_page_by_path( 'work-with-us' );

        $commission_url = $commission_page
            ? get_permalink( $commission_page )
            : home_url( '/work-with-us/' );

        // Primary category URL
        $category_url = $primary_category
            ? get_term_link( $primary_category )
            : '';

        ?>

        <article class="single-game" role="main">

            <!-- Breadcrumb goes here -->
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span class="bc-sep">›</span>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'games' ) ); ?>">Games</a>
                <span class="bc-sep">›</span>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>

            <!-- Game Hero Section -->
            <section class="game-hero">

                <div class="hero-text">

                    <!-- Domain Tag -->
                    <?php
                    $domain_labels = array();

                    if ( $primary_category ) {
                        $domain_labels[] = $primary_category->name;
                    }

                    if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
                        foreach ( array_slice( $tags, 0, 2 ) as $tag ) {
                            $domain_labels[] = $tag->name;
                        }
                    }
                    ?>

                    <?php if ( ! empty( $domain_labels ) ) : ?>

                        <div class="domain-tag">
                            <span class="domain-dot"></span>
                            <?php echo esc_html( implode( ' · ', $domain_labels ) ); ?>
                        </div>

                    <?php endif; ?>


                    <!-- Game Title -->
                    <h1 class="game-title">
                        <?php the_title(); ?>
                    </h1>


                    <!-- Custom Subtitle -->
                    <?php if ( $game_subtitle ) : ?>

                        <p class="game-subtitle">
                            <?php echo esc_html( $game_subtitle ); ?>
                        </p>

                    <?php endif; ?>


                    <!-- Game Excerpt -->
                    <?php if ( $game_excerpt ) : ?>

                        <p class="game-sub">
                            <?php echo esc_html( $game_excerpt ); ?>
                        </p>

                    <?php endif; ?>


                    <!-- Metadata -->
                    <div class="meta-row">

                        <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>

                            <?php foreach ( $categories as $category ) :

                                $color = get_game_category_color( $category->term_id );

                                $style = $color
                                    ? 'border: 0.5px solid ' . $color . ';'
                                    : '';

                            ?>

                                <span class="meta-tag domain-t"
                                      style="<?php echo esc_attr( $style ); ?>">

                                    <?php echo esc_html( $category->name ); ?>

                                </span>

                            <?php endforeach; ?>

                        <?php endif; ?>


                        <?php if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) : ?>

                            <?php foreach ( $tags as $tag ) : ?>

                                <span class="meta-tag">
                                    <?php echo esc_html( $tag->name ); ?>
                                </span>

                            <?php endforeach; ?>

                        <?php endif; ?>


                        <?php if ( $game_year ) : ?>

                            <span class="meta-tag">
                                <?php echo esc_html( $game_year ); ?>
                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- Hero Buttons -->
                    <div class="hero-ctas">

                        <a class="btn-p" href="<?php echo esc_url( $commission_url ); ?>">
                            Commission this game →
                        </a>

                        <?php if ( $primary_category && ! is_wp_error( $category_url ) ) : ?>

                            <a class="btn-o" href="<?php echo esc_url( $category_url ); ?>">
                                See <?php echo esc_html( $primary_category->name ); ?> domain →
                            </a>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- Featured Image -->
                <?php if ( has_post_thumbnail() ) : ?>

                    <div class="hero-image">

                        <?php
                        the_post_thumbnail(
                            'full',
                            array(
                                'alt' => esc_attr( get_the_title() ),
                            )
                        );
                        ?>

                        <div
                            class="domain-stripe"
                            style="background: <?php echo esc_attr( $category_color ); ?>;">
                        </div>

                    </div>

                <?php endif; ?>

            </section>


            <!-- SiteOrigin Page Builder Content -->
            <div class="game-content">

                <?php the_content(); ?>

            </div>

            <!-- Related Content -->
            <div style="background: <?php echo esc_attr( $category_color ); ?>;">
                <?php
                    get_template_part(
                        'partials/post/related-posts',
                        null,
                        array(
                            'category_id' => $primary_category ? $primary_category->term_id : null,
                            'game_id' => $game_id,
                            'category_name' => $primary_category->name,
                            'category_color' => $category_color
                        )
                    );
                    ?>

            </div>

        </article>

    <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>
