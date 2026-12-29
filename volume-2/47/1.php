<?php
/**
 * Plugin Name: No emails from staging
 */

add_filter( 'pre_wp_mail', '__return_false' );
