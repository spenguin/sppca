<?php
/**
 * Add To Order shortcode to handle adding adding products to Cart-like presentation
 */

add_shortcode( 'addToOrder', 'addToOrder' );


function addToOrder( $atts = [], $content = null, $tag = '' )
{
    echo '<p>Add To Order</p>';
}