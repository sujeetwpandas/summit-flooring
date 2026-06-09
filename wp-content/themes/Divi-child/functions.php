<?php







add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );



function enqueue_parent_styles() {



    wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );

}





/*

    =============================================

      Allowing Header access control

    =============================================



*/ 





header('Access-Control-Allow-Origin: *');



/*

    ======================

      woocommerce support

    ======================

*/ 



// add_action( 'after_setup_theme', 'woocommerce_support' );



// function woocommerce_support() {

//    add_theme_support( 'woocommerce' );

// }





/*

    ==================================================

      Change add to cart text on single product page

    ==================================================



*/ 



add_filter( 'woocommerce_product_single_add_to_cart_text', 'woocommerce_add_to_cart_button_text_single' );



function woocommerce_add_to_cart_button_text_single() {



    return __( 'Add to Sample Bag', 'woocommerce' ); 



}







/*

    ==================================================

      Change add to cart text on product archives page

    ==================================================



*/ 



add_filter( 'woocommerce_product_add_to_cart_text', 'woocommerce_add_to_cart_button_text_archives' );



function woocommerce_add_to_cart_button_text_archives() {



    return __( 'Add to Sample Bag', 'woocommerce' );



}







/*

    ==========================

      Order confirmation text

    ==========================

*/





// add_filter('woocommerce_thankyou_order_received_text', 'woo_change_order_received_text', 10, 2 );



// function woo_change_order_received_text( $str, $order ) {

//     $new_str = $str . 'Your sample order has been submitted. If we have any questions, a representative will reach out shortly. You can also contact us toll-free at 1-877-496-3566 or info@summit-flooring.com';

//     return $new_str;

// }







/*

    ================================

      Removing Unncessory fields

    ================================



*/ 



add_filter( 'woocommerce_checkout_fields' , 'nabeel_remove_fields' );



function nabeel_remove_fields( $fields ) {



    //unset( $fields['billing']['billing_company'] );



    // unset( $fields['billing']['billing_address_2'] );



    unset($fields['order']['order_comments']);



    return $fields;



}











/*

    ======================================================================

      Change the 'Billing details' checkout label to 'Contact Information'

    ======================================================================



*/





function wc_billing_field_strings( $translated_text, $text, $domain ) {

    switch ( $translated_text ) {

    case 'Billing details' :

    $translated_text = __( 'Client Details', 'woocommerce' );

    break;

    }

    return $translated_text;

}





add_filter( 'gettext', 'wc_billing_field_strings', 20, 3 );





/*

    ===============================================

      Change the 'cart total' heading to 'Summary'

    ===============================================

*/



function change_cart_totals( $translated ) {

    $translated = str_ireplace('Cart Totals', 'Summary', $translated);

    return $translated;

}





add_filter('gettext', 'change_cart_totals' );





/*

    ==========================================================

      Change the 'Proceed to checkouot' to 'Proceed to order'.

    ==========================================================

*/



function woocommerce_button_proceed_to_checkout() { 

    ?>



    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button button alt wc-forward">

    

        <?php esc_html_e( 'Proceed to Order', 'woocommerce' ); ?>

    </a>



    <?php

}

   



/*

    ==============================

      Custom Thank you Page after

    ==============================

*/



// add_action('template_redirect', 'woocommerce_redirect_after_purchase');



// function woocommerce_redirect_after_purchase() {

//     global $wp;

//     if (is_checkout() && !empty($wp->query_vars['order-received'])) {

//         wp_redirect('https://summitluxuryliving.com/thank-you/');

//         exit;

//     }

// }





add_action( 'woocommerce_thankyou', 'bbloomer_redirectcustom');

  

function bbloomer_redirectcustom( $order_id ){

    $order = wc_get_order( $order_id );

    $url = 'https://summit-flooring.com/thank-you/';

    if ( ! $order->has_status( 'failed' ) ) {

        wp_safe_redirect( $url );

        exit;

    }

}





/*

    =========================

      Change View Cart text

    =========================

*/ 



add_filter( 'gettext', function( $translated_text ) {



    if ( 'View cart' === $translated_text ) {

        $translated_text = 'View Sample Bag';

    }

    return $translated_text;



} );





/*

    =========================

      Alter update cart text

    =========================

*/





function change_update_cart_text( $translated, $text, $domain ) {



    if( is_cart() && $translated == 'Update cart' ){

        $translated = 'Update Bag';

    }

    return $translated;

}





add_filter( 'gettext', 'change_update_cart_text', 20, 3 );



function mytheme_add_woocommerce_support() {

    add_theme_support( 'woocommerce' );

}

add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' );





/*

    ===================================

      Adding checkbox on checkout form

    ===================================

*/



// function cw_custom_checkbox_fields( $checkout ) {



//     echo '<div class="cw_custom_class"><h3>'.__('This is also the shipping address: ').'</h3>';



//     woocommerce_form_field( 'custom_checkbox', array(

//         'type'          => 'checkbox',

//         'label'         => __('Shipping Address.'),

//         'required'  => true,

//     ), $checkout->get_value( 'custom_checkbox' ));



//     echo '</div>';

// }





// add_action('woocommerce_checkout_process', 'cw_custom_process_checkbox');



// function cw_custom_process_checkbox() {

//     global $woocommerce;



//     if (!$_POST['custom_checkbox'])

//         wc_add_notice( __( 'Notification message.' ), 'error' );

// }





// add_action('woocommerce_checkout_update_order_meta', 'cw_checkout_order_meta');



// function cw_checkout_order_meta( $order_id ) {

//     if ($_POST['custom_checkbox']) update_post_meta( $order_id, 'checkbox name', esc_attr($_POST['custom_checkbox']));

// }



// add_action('woocommerce_after_order_notes', 'cw_custom_checkbox_fields');







/*

    ===================================

      Adding checkbox on checkout form

    ===================================

*/





function webp_upload_mimes( $existing_mimes ) {

    // add webp to the list of mime types

    $existing_mimes['webp'] = 'image/webp';

	// add glb, gltf to the list of mime types

	$existing_mines['glb'] = 'model/gltf-binary';

	$exisitng_mines['gltf'] = 'model/gltf+json';

    // return the array back to the function with our added mime type

    return $existing_mimes;

}



add_filter( 'mime_types', 'webp_upload_mimes' );



//** * Enable preview / thumbnail for webp image files.*/





function webp_is_displayable($result, $path) {

    if ($result === false) {

        $displayable_image_types = array( IMAGETYPE_WEBP );

        $info = @getimagesize( $path );

        if (empty($info)) {

            $result = false;

        } elseif (!in_array($info[2], $displayable_image_types)) {

            $result = false;

        } else {

            $result = true;

        }

    }

    return $result;

}





add_filter('file_is_displayable_image', 'webp_is_displayable', 10, 2);





// add_action('woocommerce_email_customer_details','add_custom_checkout_field_to_emails_notifications', 25, 4 );

// function add_custom_checkout_field_to_emails_notifications( $order, $sent_to_admin, $plain_text, $email ) {



//     $output = '';

//     $billing_field_testing = get_post_meta( $order->id, '_billing_field_testing', true );



//     if ( !empty($billing_field_testing) )

//         $output .= '<div><strong>' . __( "Some text:", "woocommerce" ) . '</strong> <span class="text">' . $billing_field_testing . '</span></div>';



//     echo $output;

// }







add_filter( 'woocommerce_get_catalog_ordering_args', 'custom_woocommerce_get_catalog_ordering_args' );



function custom_woocommerce_get_catalog_ordering_args( $args ) {

    // Only change default sorting, don't override user's choice

    if( !isset($_GET['orderby']) ) {

        $args['orderby'] = 'title';

        $args['order'] = 'ASC'; // Use 'DESC' for Z-A sorting

    }

    return $args;

}





function remove_author_category_pages_from_sitemap($provider, $name)

{

    if ('users' === $name) {

        return false;

    }

    return $provider;

}



add_filter('wp_sitemaps_add_provider', 'remove_author_category_pages_from_sitemap', 10, 2);





add_filter('next_posts_link_attributes', 'get_next_posts_link_attributes');







if (!function_exists('get_next_posts_link_attributes')){



function get_next_posts_link_attributes($attr){



$attr = 'rel="next"';



return $attr;



}



}



add_filter('previous_posts_link_attributes', 'get_previous_posts_link_attributes');







if (!function_exists('get_previous_posts_link_attributes')){



function get_previous_posts_link_attributes($attr){



$attr = 'rel="prev"';



return $attr;



}



}



// Add custom field to WooCommerce checkout

function custom_checkout_field($fields) {

/*    $fields['billing']['company_name'] = array(

        'label'     => __('Company Name', 'woocommerce'),

        'placeholder'   => _x('Enter your Company Name', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    => 25,

    );*/

    $fields['billing']['job_title'] = array(

        'label'     => __('Job Title', 'woocommerce'),

        'placeholder'   => _x('Enter your Job Title', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    =>95,

    );

    $fields['billing']['project_name'] = array(

        'label'     => __('Project Name', 'woocommerce'),

        'placeholder'   => _x('Project Name', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    =>96,

    );

    // $fields['billing']['hear_about_us'] = array(

    //     'label'     => __('How did you hear about us?', 'woocommerce'),

    //     'placeholder'   => _x('Enter your How did you hear about us?', 'placeholder', 'woocommerce'),

    //     'required'  => true,

    //     'class'     => array('form-row-wide'),

    //     'clear'     => true,

    //     'priority'    =>97,

    // );

    $fields['shipping']['ship_job_title'] = array(

        'label'     => __('Job Title', 'woocommerce'),

        'placeholder'   => _x('Enter your Job Title', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    =>95,

    );

    $fields['shipping']['ship_project_name'] = array(

        'label'     => __('Project Name', 'woocommerce'),

        'placeholder'   => _x('Project Name', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    =>96,

    );

    // $fields['shipping']['ship_hear_about_us'] = array(

    //     'label'     => __('How did you hear about us?', 'woocommerce'),

    //     'placeholder'   => _x('Enter your How did you hear about us?', 'placeholder', 'woocommerce'),

    //     'required'  => true,

    //     'class'     => array('form-row-wide'),

    //     'clear'     => true,

    //     'priority'    =>97,

    // );

    $fields['shipping']['ship_phone'] = array(

        'label'     => __('Phone', 'woocommerce'),

        'placeholder'   => _x('Enter your Phone Number', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'clear'     => true,

        'priority'    =>98,

    );

    $fields['shipping']['ship_email'] = array(

        'label'     => __('Email address', 'woocommerce'),

        'placeholder'   => _x('Enter your Email', 'placeholder', 'woocommerce'),

        'required'  => true,

        'class'     => array('form-row-wide'),

        'type'      => 'email',

        'clear'     => true,

        'priority'    =>99,

    );



    return $fields;

}

add_filter('woocommerce_checkout_fields', 'custom_checkout_field');



// Save custom field value to order meta

function save_custom_checkout_field($order_id) {

    /*if ($_POST['company_name']) {

        update_post_meta($order_id, 'Company Name', sanitize_text_field($_POST['company_name']));

    }*/

    if ($_POST['project_name']) {

        update_post_meta($order_id, 'Project Name', sanitize_text_field($_POST['project_name']));

    }

    if ($_POST['job_title']) {

        update_post_meta($order_id, 'Job Title', sanitize_text_field($_POST['job_title']));

    }

    if ($_POST['hear_about_us']) {

        update_post_meta($order_id, 'How did you hear about us?', sanitize_text_field($_POST['hear_about_us']));

    }



    if ($_POST['ship_project_name']) {

        update_post_meta($order_id, 'Project Name', sanitize_text_field($_POST['ship_project_name']));

    }

    if ($_POST['ship_job_title']) {

        update_post_meta($order_id, 'Job Title', sanitize_text_field($_POST['ship_job_title']));

    }

    if ($_POST['ship_hear_about_us']) {

        update_post_meta($order_id, 'How did you hear about us?', sanitize_text_field($_POST['ship_hear_about_us']));

    }

    if ($_POST['ship_phone']) {

        update_post_meta($order_id, 'Shipping Phone', sanitize_text_field($_POST['ship_phone']));

    }

    if ($_POST['ship_email']) {

        update_post_meta($order_id, 'Shipping Email', sanitize_text_field($_POST['ship_email']));

    }

}

add_action('woocommerce_checkout_update_order_meta', 'save_custom_checkout_field');



/**

 * Add a custom field (in an order) to the emails

 */

add_filter( 'woocommerce_email_order_meta_fields', 'custom_woocommerce_email_order_meta_fields', 10, 3 );



function custom_woocommerce_email_order_meta_fields( $fields, $sent_to_admin, $order ) {

    $fields['project_name'] = array(

        'label' => __( 'Job Title' ),

        'value' => get_post_meta( $order->id, 'Job Title', true ),

    );

    $fields['job_title'] = array(

        'label' => __( 'Project Name' ),

        'value' => get_post_meta( $order->id, 'Project Name', true ),

    );

    $fields['hear_about_us'] = array(

        'label' => __( 'How did you hear about us?' ),

        'value' => get_post_meta( $order->id, 'How did you hear about us?', true ),

    );

    return $fields;

}



/*add_action( 'woocommerce_email_order_meta', 'add_custom_order_meta_to_email', 10, 3 );

function add_custom_order_meta_to_email( $order, $sent_to_admin, $plain_text ){



    $project_name = get_post_meta( $order->get_order_number(), '_project_name', true );

    $job_title = get_post_meta( $order->get_order_number(), '_job_title', true );

    $hear_about_us = get_post_meta( $order->get_order_number(), '_hear_about_us', true );

    // Don't display anything if it is empty

    if( empty( $collection_date ) )

        return;

    

    if ( $plain_text === false ) {

        echo '<ul>

                <li><strong>Project Name: </strong>' . $project_name . '</li>

                <li><strong>Job Title: </strong>' . $job_title . '</li>

                <li><strong>How did you hear about us? : </strong>' . $hear_about_us . '</li>

            </ul>';

    } else {

        echo "Project Name: ". $project_name; 

        echo "Job Title: ". $job_title; 

        echo "How did you hear about us? : ". $hear_about_us; 

    }

    

}*/

/**

 * @snippet       Display Product Categories @ WooCommerce Cart, Checkout

 * @how-to        Get CustomizeWoo.com FREE

 * @author        Rodolfo Melogli

 * @testedwith    WooCommerce 7

 * @community     https://businessbloomer.com/club/

 */

 

add_filter( 'woocommerce_cart_item_name', 'wppandas_cart_item_category', 9999, 3 );

 

function wppandas_cart_item_category( $name, $cart_item, $cart_item_key ) {

 

   $product = $cart_item['data'];

   if ( $product->is_type( 'variation' ) ) {

      $product = wc_get_product( $product->get_parent_id() );

   }

 

   $cat_ids = $product->get_category_ids();

 

   if ( $cat_ids ) $name .= '<br>' . wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . _n( 'Category:', 'Categories:', count( $cat_ids ), 'woocommerce' ) . ' ', '</span>' );

 

   return $name;

 

}




add_filter( 'woocommerce_form_field', 'remove_billing_prefix_from_labels', 10, 4 );
function remove_billing_prefix_from_labels( $field, $key, $args, $value ) {
    if ( strpos( $key, 'billing_' ) === 0 && isset( $args['label'] ) ) {
        $clean_label = str_replace( 'Billing ', '', $args['label'] );
        $field = str_replace( $args['label'], $clean_label, $field );
    }
    return $field;
}

// Remove "Billing" from error messages
add_filter( 'woocommerce_add_error', 'remove_billing_from_error_messages' );
function remove_billing_from_error_messages( $error ) {
    return str_replace( 'Billing ', '', $error );
}


// **************************************************************************************Start--


// 1. REMOVE existing 'hear_about_us' field if added elsewhere
add_filter('woocommerce_checkout_fields', 'remove_default_hear_about_us_field');
function remove_default_hear_about_us_field($fields) {
    if (isset($fields['billing']['billing_hear_about_us'])) {
        unset($fields['billing']['billing_hear_about_us']);
    }
    return $fields;
}

// 2. ADD new dropdown + conditional text field
add_filter('woocommerce_checkout_fields', 'custom_checkout_hear_about_us_field');
function custom_checkout_hear_about_us_field($fields) {
    // Dropdown field
    $fields['billing']['billing_hear_about_us'] = array(
        'type'     => 'select',
        'label'    => __('How did you hear about us?', 'woocommerce'),
        'required' => true,
        'class'    => array('form-row-wide'),
        'options'  => array(
            ''                             => 'Select an option',
            'Google/Internet Search'      => 'Google/Internet Search',
            'Previously Worked Together'  => 'Previously Worked Together',
            'Recommendation'              => 'Recommendation',
            'Design Specification'        => 'Design Specification',
            'Instagram'                   => 'Instagram',
            'LinkedIn'                    => 'LinkedIn',
            'YouTube'                     => 'YouTube',
            'Library Collection'          => 'Library Collection',
            'Other'                       => 'Other'
        )
    );

    // Text field for "Other"
    $fields['billing']['billing_hear_about_us_other'] = array(
        'type'        => 'text',
        'label'       => __('Please specify', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 999,
    );

    return $fields;
}

// 3. JS to show/hide text input for "Other"
add_action('wp_footer', 'custom_checkout_hear_about_us_script');
function custom_checkout_hear_about_us_script() {
    if ( ! is_checkout() ) return;
    ?>
    <script>
    jQuery(function($) {
        function toggleOtherField() {
            var selected = $('#billing_hear_about_us').val();
            if (selected === 'Other') {
                $('#billing_hear_about_us_other_field').slideDown();
            } else {
                $('#billing_hear_about_us_other_field').slideUp();
                $('#billing_hear_about_us_other').val('');
            }
        }
        toggleOtherField();
        $('#billing_hear_about_us').change(function() {
            toggleOtherField();
        });
    });
    </script>
    <style>
        #billing_hear_about_us_other_field {
            display: none;
        }
    </style>
    <?php
}

// 4. Save both fields to order meta
add_action('woocommerce_checkout_update_order_meta', 'save_hear_about_us_fields');
function save_hear_about_us_fields($order_id) {
    if (isset($_POST['billing_hear_about_us'])) {
        update_post_meta($order_id, 'hear_about_us', sanitize_text_field($_POST['billing_hear_about_us']));
    }
    if (isset($_POST['billing_hear_about_us_other'])) {
        update_post_meta($order_id, 'hear_about_us_other', sanitize_text_field($_POST['billing_hear_about_us_other']));
    }
}

// 5. Display in admin order page
add_action('woocommerce_admin_order_data_after_billing_address', 'display_hear_about_us_admin', 10, 1);
function display_hear_about_us_admin($order){
    $hear_about_us = get_post_meta($order->get_id(), 'hear_about_us', true);
    $hear_about_us_other = get_post_meta($order->get_id(), 'hear_about_us_other', true);

    if ($hear_about_us) {
        echo '<p><strong>Heard About Us:</strong> ' . esc_html($hear_about_us) . '</p>';
    }

    if ($hear_about_us === 'Other' && $hear_about_us_other) {
        echo '<p><strong>Please specify:</strong> ' . esc_html($hear_about_us_other) . '</p>';
    }
}

// 6. Show in order emails
add_filter('woocommerce_email_order_meta_fields', 'add_hear_about_us_to_emails', 10, 3);
function add_hear_about_us_to_emails($fields, $sent_to_admin, $order) {
    $hear_about_us = get_post_meta($order->get_id(), 'hear_about_us', true);
    $hear_about_us_other = get_post_meta($order->get_id(), 'hear_about_us_other', true);

    if ($hear_about_us) {
        $fields['hear_about_us'] = array(
            'label' => 'How did you hear about us?',
            'value' => $hear_about_us
        );
    }

    if ($hear_about_us === 'Other' && $hear_about_us_other) {
        $fields['hear_about_us_other'] = array(
            'label' => 'Please specify',
            'value' => $hear_about_us_other
        );
    }

    return $fields;
}

function custom_assets_enqueue() {

    // Main CSS
    wp_enqueue_style(
        'custom-main-css',
        get_stylesheet_directory_uri() . '/lp-parts/main.css',
        array(),
        filemtime(get_stylesheet_directory() . '/lp-parts/main.css')
    );

    // Main JS
    wp_enqueue_script(
        'custom-main-js',
        get_stylesheet_directory_uri() . '/lp-parts/mainjs.js',
        array('jquery'),
        filemtime(get_stylesheet_directory() . '/lp-parts/mainjs.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'custom_assets_enqueue');

function logo_carousel_row($atts) {
    $atts = shortcode_atts(array(
        'ids' => '', // comma separated image IDs
    ), $atts);

    $ids = explode(',', $atts['ids']);

    $logos = [];
    foreach ($ids as $id) {
        $img = wp_get_attachment_image($id, 'medium');
        if ($img) $logos[] = $img;
    }

    ob_start();
    ?>

    <div class="logo-carousel-row slick-logo">
        <div class="logo-track">
            <?php foreach ($logos as $logo) : ?>
                <div class="logo"><?php echo $logo; ?></div>
            <?php endforeach; ?>
            <?php /* foreach ($logos as $logo) : // duplicate for infinite scroll ?>
                <div class="logo"><?php echo $logo; ?></div>
            <?php endforeach; */ ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('logo_carousel_row', 'logo_carousel_row');

function add_slick_carousel() {
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'add_slick_carousel');


add_filter( 'woocommerce_checkout_fields', 'remove_default_state_selection', 20 );

function remove_default_state_selection( $fields ) {

    $fields['billing']['billing_state']['default'] = '';
    $fields['shipping']['shipping_state']['default'] = '';

    return $fields;
}


add_filter( 'woocommerce_states', function( $states ) {
    foreach ( $states as $country => $state_list ) {
        $states[$country] = array( '' => 'Select State' ) + $state_list;
    }
    return $states;
});

add_action( 'wp_footer', function() {
    if ( is_checkout() ) {
?>
<script>
jQuery(function($){
    $('#billing_state').val('').trigger('change');
    $('#shipping_state').val('').trigger('change');
});
</script>
<?php
    }
});
// ***************************************************************************************End--