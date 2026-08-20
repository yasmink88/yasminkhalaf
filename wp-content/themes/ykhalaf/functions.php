<?php

/**
 * YKhalaf theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage ykhalaf
 */

/** Enqueue styles.css */

wp_enqueue_style('main-styles', get_template_directory_uri() . '/style.css', array(), filemtime(get_template_directory() . '/style.css'), false);


/** Meta Descriptions */

function add_custom_meta_description() {
    if ( is_singular() ) {
        global $post;
        $meta_desc = get_post_meta( $post->ID, 'custom_meta_description', true );
        if ( ! empty( $meta_desc ) ) {
            echo '<meta name="description" content="' . esc_attr( $meta_desc ) . '" />' . "\n";
        }
    }
}
add_action( 'wp_head', 'add_custom_meta_description', 1 );


/**
 * Register Custom Post Type: Portfolio
 */
function register_portfolio_post_type()
{
    $labels = array(

        'name'          => 'Portfolio',
        'singular_name' => 'Portfolio',
        'add_new'       => 'Add New Project',
        'add_new_item'  => 'Add New Project',
        'edit_item'     => 'Edit Project',
        'new_item'      => 'New Project',
        'all_items'     => 'All Projects',
    );

    $args = array(
        'labels'               => $labels,
        'description'         => __('Portfolio Items', 'ykhalaf'),
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'has_archive'         => true,
        'hierarchical'        => false,
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-portfolio',
        'rewrite'             => array('slug' => 'portfolio'),
    );
    register_post_type('portfolio', $args);
}
add_action('init', 'register_portfolio_post_type');

/**
 * Register Custom Taxonomy: Category for Portfolio
 */
function register_portfolio_category()
{
    $args = array(
        'label'              => __('Category', 'ykhalaf'),
        'public'             => true,
        'publicly_queryable' => true,
        'show_in_rest'       => true,
        'hierarchical'       => true,
        'rewrite'            => array('slug' => 'portfolio-category'),
    );
    register_taxonomy('portfolio_category', array('portfolio'), $args);
}
add_action('init', 'register_portfolio_category');


/// 1. Enqueue WordPress Media Uploader on Taxonomy Pages
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'edit-tags.php' === $hook || 'term.php' === $hook ) {
        wp_enqueue_media();
    }
});

// 2. Render Field on "ADD NEW" Category Form
add_action( 'portfolio_category_add_form_fields', 'cpt_add_category_image_field' );
function cpt_add_category_image_field() {
    ?>
    <div class="form-field term-group">
        <label for="cpt_term_image_id">Category Image</label>
        <input type="hidden" id="cpt_term_image_id" name="cpt_term_image_id" value="">
        <div id="cpt_term_image_wrapper" style="margin: 10px 0;"></div>
        <p>
            <input type="button" class="button button-secondary" id="cpt_media_upload_btn" value="Upload/Add Image" />
            <input type="button" class="button button-secondary" id="cpt_media_remove_btn" value="Remove Image" style="display:none;" />
        </p>
    </div>
    <?php
}

// 3. Render Field on "EDIT" Category Page
add_action( 'portfolio_category_edit_form_fields', 'cpt_edit_category_image_field', 10, 2 );
function cpt_edit_category_image_field( $term ) {
    $image_id = get_term_meta( $term->term_id, 'cpt_term_image_id', true );
    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
    ?>
    <tr class="form-field term-group-wrap">
        <th scope="row">
            <label for="cpt_term_image_id">Category Image</label>
        </th>
        <td>
            <input type="hidden" id="cpt_term_image_id" name="cpt_term_image_id" value="<?php echo esc_attr( $image_id ); ?>">
            <div id="cpt_term_image_wrapper" style="margin-bottom: 10px;">
                <?php if ( $image_url ) : ?>
                    <img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 150px; height: auto; display: block; border: 1px solid #ccc; padding: 4px; background: #fff;" />
                <?php endif; ?>
            </div>
            <p>
                <input type="button" class="button button-secondary" id="cpt_media_upload_btn" value="<?php echo $image_id ? 'Change Image' : 'Upload/Add Image'; ?>" />
                <input type="button" class="button button-secondary" id="cpt_media_remove_btn" value="Remove Image" style="<?php echo $image_id ? '' : 'display:none;'; ?>" />
            </p>
        </td>
    </tr>
    <?php
}

// 4. Save Image Meta Data when Category is Created or Updated
add_action( 'created_portfolio_category', 'cpt_save_category_image' );
add_action( 'edited_portfolio_category', 'cpt_save_category_image' );
function cpt_save_category_image( $term_id ) {
    if ( isset( $_POST['cpt_term_image_id'] ) ) {
        update_term_meta( $term_id, 'cpt_term_image_id', sanitize_text_field( $_POST['cpt_term_image_id'] ) );
    }
}

// 5. JavaScript Handler for WP Media Modal & Image Preview
add_action( 'admin_footer', 'cpt_category_image_script' );
function cpt_category_image_script() {
    $screen = get_current_screen();
    if ( ! $screen || ( $screen->base !== 'edit-tags' && $screen->base !== 'term' ) ) {
        return;
    }
    ?>
    <script>
    jQuery(document).ready(function($) {
        var mediaFrame;

        // Open WP Media Modal
        $(document).on('click', '#cpt_media_upload_btn', function(e) {
            e.preventDefault();

            if (mediaFrame) {
                mediaFrame.open();
                return;
            }

            mediaFrame = wp.media({
                title: 'Select Category Image',
                button: { text: 'Use Image' },
                multiple: false
            });

            mediaFrame.on('select', function() {
                var attachment = mediaFrame.state().get('selection').first().toJSON();
                $('#cpt_term_image_id').val(attachment.id);

                var imgUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                $('#cpt_term_image_wrapper').html('<img src="' + imgUrl + '" style="max-width: 150px; height: auto; display: block; border: 1px solid #ccc; padding: 4px; background: #fff;" />');

                $('#cpt_media_remove_btn').show();
                $('#cpt_media_upload_btn').val('Change Image');
            });

            mediaFrame.open();
        });

        // Remove Image
        $(document).on('click', '#cpt_media_remove_btn', function(e) {
            e.preventDefault();
            $('#cpt_term_image_id').val('');
            $('#cpt_term_image_wrapper').html('');
            $(this).hide();
            $('#cpt_media_upload_btn').val('Upload/Add Image');
        });
    });
    </script>
    <?php
}

add_filter( 'script_loader_tag', function ( $tag, $handle ) {
    // Target the specific Contact Form 7 JavaScript script handle
    if ( 'contact-form-7' !== $handle ) {
        return $tag;
    }
    // Inject the defer attribute into the script tag
    return str_replace( ' src', ' defer src', $tag );
}, 10, 2 );
