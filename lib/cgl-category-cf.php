<?php

/**
 * Game Category Color Picker
 */

// Add color field when creating a category
add_action('game_category_add_form_fields', function() {
    ?>
    <div class="form-field">
        <label for="category_color">Category Color</label>

        <input
            type="text"
            name="category_color"
            id="category_color"
            class="orbit-color-picker"
            value="#1e73be"
        >

        <p>Choose a color for this game category.</p>
    </div>
    <?php
});

// Add color field when editing a category
add_action('game_category_edit_form_fields', function($term) {

    $color = get_term_meta(
        $term->term_id,
        'category_color',
        true
    );

    if (!$color) {
        $color = '#1e73be';
    }

    ?>
    <tr class="form-field">
        <th scope="row">
            <label for="category_color">Category Color</label>
        </th>

        <td>
            <input
                type="text"
                name="category_color"
                id="category_color"
                class="orbit-color-picker"
                value="<?php echo esc_attr($color); ?>"
            >

            <p class="description">
                Choose a color for this game category.
            </p>
        </td>
    </tr>
    <?php
});

// Save category color
function orbit_save_game_category_color($term_id) {

    if (isset($_POST['category_color'])) {

        $color = sanitize_hex_color(
            wp_unslash($_POST['category_color'])
        );

        if ($color) {
            update_term_meta(
                $term_id,
                'category_color',
                $color
            );
        } else {
            delete_term_meta($term_id, 'category_color');
        }
    }
}

add_action('created_game_category', 'orbit_save_game_category_color');
add_action('edited_game_category', 'orbit_save_game_category_color');


// Load WordPress color picker
add_action('admin_enqueue_scripts', function($hook) {

    if (!in_array($hook, array('edit-tags.php', 'term.php'), true)) {
        return;
    }

    $screen = get_current_screen();

    if (!$screen || $screen->taxonomy !== 'game_category') {
        return;
    }

    wp_enqueue_style('wp-color-picker');

    wp_enqueue_script('wp-color-picker');

    wp_add_inline_script(
        'wp-color-picker',
        "jQuery(function($) {
            $('.orbit-color-picker').wpColorPicker();
        });"
    );

});


// Add Color column
add_filter('manage_edit-game_category_columns', function ($columns) {
    $columns['category_color'] = 'Color';
    return $columns;
});

// Display color in the column
add_filter('manage_game_category_custom_column', function ($content, $column, $term_id) {

    if ('category_color' === $column) {
        $color = get_term_meta($term_id, 'category_color', true);

        if ($color) {
            $content = '<span style="
                display:inline-block;
                width:25px;
                height:25px;
                background-color:' . esc_attr($color) . ';
                border:1px solid #ccc;
                border-radius:4px;
            "></span> ';
        } else {
            $content = '—';
        }
    }

    return $content;

}, 10, 3);

// Get category color

function get_game_category_color($term_id) {
    $color = get_term_meta($term_id, 'category_color', true);

    return $color ? $color : '#1e73be';
}