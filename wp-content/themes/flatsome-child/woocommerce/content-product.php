<?php
/**
 * WooCommerce product card – WebLaptop child theme
 * Clone thiết kế laptopcugiare
 */

if ( ! defined( 'ABSPATH' ) ) exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) return;

wl_render_product_card( get_the_ID() );
