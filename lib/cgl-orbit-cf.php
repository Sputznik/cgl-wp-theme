<?php
add_filter('orbit_post_type_vars', function($post_types) {

    $post_types['games'] = array(

        'label' => 'Games',
        'slug'  => 'games',

        'labels' => array(
        'name'                  => 'Games',
        'singular_name'         => 'Game',
        'menu_name'             => 'Games',
        'add_new'               => 'Add Game',
        'add_new_item'          => 'Add New Game',
        'edit_item'             => 'Edit Game',
        'new_item'              => 'New Game',
        'view_item'             => 'View Game',
        'search_items'          => 'Search Games',
        'not_found'             => 'No games found',
        'not_found_in_trash'    => 'No games found in Trash',
        'all_items'             => 'All Games',
        ),

        'supports' => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ),

        'public'       => true,
        'show_in_rest' => true,

    );

    return $post_types;

});



/**
 * Register Game Categories and Game Tags
 */
add_filter('orbit_taxonomy_vars', function($orbit_tax) {

    // Game Categories
    $orbit_tax['game_category'] = array(
        'label'        => 'Game Categories',
        'slug'         => 'game_category',
        'hierarchical' => true,
        'post_types'   => array('games'),
        'show_in_rest' => true,
    );

    // Game Tags
    $orbit_tax['game_tag'] = array(
        'label'        => 'Game Tags',
        'slug'         => 'game_tag',
        'hierarchical' => false,
        'post_types'   => array('games'),
        'show_in_rest' => true,
    );

    return $orbit_tax;

});




/**
 * Game Details Meta Box
 */
add_filter('orbit_meta_box_vars', function($meta_box) {

    global $post_type;

    if ('games' !== $post_type) {
        return $meta_box;
    }

    $meta_box['games'] = array(

        array(
            'id'     => 'game-details',
            'title'  => 'Game Details',

            'fields' => array(

                'game_year' => array(
                    'type' => 'text',
                    'text' => 'Release Year'
                ),
                // 'game_year' => array(
                //     'type' => 'date',
                //     'text' => 'Release Year'
                // ),

            )
        )

    );

    return $meta_box;

});