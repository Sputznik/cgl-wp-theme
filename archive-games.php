
<?php
/**
 * Games Archive Template
 */

get_header();
?>

<div id="content" class="container games-archive">

    <!-- Page Hero -->
    <section class="page-hero">

        <p class="kicker">Civic Games Lab</p>

        <h1 class="page-h1">
            Games &amp;<br>Playable<br>Environments
        </h1>

        <p class="page-sub">
            A catalogue of playable systems designed and deployed across governance, climate, digital transformation, and public health — each one a field-tested research framework.
        </p>

        <div class="hero-stats">

            <div class="hs">
                <div class="hs-n" id="countDisplay">20<em>+</em></div>
                <div class="hs-l">Environments built</div>
            </div>

            <div class="hs">
                <div class="hs-n">2015</div>
                <div class="hs-l">First game</div>
            </div>

            <div class="hs">
                <div class="hs-n">700K</div>
                <div class="hs-l">People reached</div>
            </div>

            <div class="hs">
                <div class="hs-n">7</div>
                <div class="hs-l">Indian states</div>
            </div>

        </div>

    </section>


    <!-- Games Filters and Results -->
    <?php echo do_shortcode( '[games_filters]' ); ?>

</div>

<?php get_footer(); ?>
