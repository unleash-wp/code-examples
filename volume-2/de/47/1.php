<?php
/**
 * Plugin Name: Kein E-Mail-Versand auf Staging
 */

add_filter( 'pre_wp_mail', '__return_false' );
