<?php
/**
 * UAN Theme Functions
 * 
 * @package UAN
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
  exit;
}

/**
 * Theme Setup
 */
function uan_theme_setup() {
  // Add theme support
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo');
  add_theme_support('html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
  ));

  // Register navigation menus
  register_nav_menus(array(
    'primary' => __('Primary Menu', 'uan'),
    'footer' => __('Footer Menu', 'uan'),
  ));

  // Set image sizes
  add_image_size('uan-thumbnail', 400, 400, true);
  add_image_size('uan-medium', 800, 600, true);
  add_image_size('uan-large', 1200, 800, true);
  add_image_size('uan-hero', 1920, 1080, true);
}
add_action('after_setup_theme', 'uan_theme_setup');

/**
 * Enable CORS for REST API
 */
function uan_enable_cors() {
  remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
  add_filter('rest_pre_serve_request', function($value) {
    $origin = get_http_origin();
    $allowed_origins = array(
      'http://localhost:5173',
      'http://localhost:3000',
      'https://uaninsl.lovable.app',
      // Add your production domain here
    );

    if (in_array($origin, $allowed_origins)) {
      header('Access-Control-Allow-Origin: ' . $origin);
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-WP-Nonce');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');

    return $value;
  });
}
add_action('rest_api_init', 'uan_enable_cors', 15);

/**
 * Register Custom Post Types
 */
function uan_register_post_types() {
  // Listings Post Type
  register_post_type('listings', array(
    'labels' => array(
      'name' => __('Listings', 'uan'),
      'singular_name' => __('Listing', 'uan'),
      'add_new' => __('Add New Listing', 'uan'),
      'add_new_item' => __('Add New Listing', 'uan'),
      'edit_item' => __('Edit Listing', 'uan'),
      'new_item' => __('New Listing', 'uan'),
      'view_item' => __('View Listing', 'uan'),
      'search_items' => __('Search Listings', 'uan'),
      'not_found' => __('No listings found', 'uan'),
      'not_found_in_trash' => __('No listings found in trash', 'uan'),
    ),
    'public' => true,
    'has_archive' => true,
    'show_in_rest' => true,
    'rest_base' => 'listings',
    'menu_icon' => 'dashicons-store',
    'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments'),
    'rewrite' => array('slug' => 'listings'),
    'taxonomies' => array('category', 'post_tag'),
  ));

  // Events Post Type
  register_post_type('events', array(
    'labels' => array(
      'name' => __('Events', 'uan'),
      'singular_name' => __('Event', 'uan'),
      'add_new' => __('Add New Event', 'uan'),
      'add_new_item' => __('Add New Event', 'uan'),
      'edit_item' => __('Edit Event', 'uan'),
      'new_item' => __('New Event', 'uan'),
      'view_item' => __('View Event', 'uan'),
      'search_items' => __('Search Events', 'uan'),
      'not_found' => __('No events found', 'uan'),
      'not_found_in_trash' => __('No events found in trash', 'uan'),
    ),
    'public' => true,
    'has_archive' => true,
    'show_in_rest' => true,
    'rest_base' => 'events',
    'menu_icon' => 'dashicons-calendar-alt',
    'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments'),
    'rewrite' => array('slug' => 'events'),
    'taxonomies' => array('category', 'post_tag'),
  ));
}
add_action('init', 'uan_register_post_types');

/**
 * Register Custom Taxonomies
 */
function uan_register_taxonomies() {
  // Listing Categories
  register_taxonomy('listing_category', 'listings', array(
    'labels' => array(
      'name' => __('Listing Categories', 'uan'),
      'singular_name' => __('Listing Category', 'uan'),
    ),
    'hierarchical' => true,
    'show_in_rest' => true,
    'rest_base' => 'listing_categories',
    'rewrite' => array('slug' => 'listing-category'),
  ));

  // Event Categories
  register_taxonomy('event_category', 'events', array(
    'labels' => array(
      'name' => __('Event Categories', 'uan'),
      'singular_name' => __('Event Category', 'uan'),
    ),
    'hierarchical' => true,
    'show_in_rest' => true,
    'rest_base' => 'event_categories',
    'rewrite' => array('slug' => 'event-category'),
  ));
}
add_action('init', 'uan_register_taxonomies');

/**
 * Enable ACF fields in REST API
 */
function uan_acf_rest_api() {
  // Set ACF REST API format
  add_filter('acf/settings/rest_api_format', function() {
    return 'standard';
  });

  // Add ACF fields to listings
  register_rest_field('listings', 'acf', array(
    'get_callback' => function($object) {
      return get_fields($object['id']);
    },
    'schema' => null,
  ));

  // Add ACF fields to events
  register_rest_field('events', 'acf', array(
    'get_callback' => function($object) {
      return get_fields($object['id']);
    },
    'schema' => null,
  ));

  // Add ACF fields to posts
  register_rest_field('post', 'acf', array(
    'get_callback' => function($object) {
      return get_fields($object['id']);
    },
    'schema' => null,
  ));
}
add_action('rest_api_init', 'uan_acf_rest_api');

/**
 * Add featured image to REST API
 */
function uan_add_featured_image_to_rest($data, $post, $context) {
  $featured_image_id = get_post_thumbnail_id($post->ID);
  
  if ($featured_image_id) {
    $data->data['featured_image_url'] = wp_get_attachment_image_url($featured_image_id, 'full');
    $data->data['featured_image_sizes'] = array(
      'thumbnail' => wp_get_attachment_image_url($featured_image_id, 'uan-thumbnail'),
      'medium' => wp_get_attachment_image_url($featured_image_id, 'uan-medium'),
      'large' => wp_get_attachment_image_url($featured_image_id, 'uan-large'),
      'full' => wp_get_attachment_image_url($featured_image_id, 'full'),
    );
  }
  
  return $data;
}
add_filter('rest_prepare_post', 'uan_add_featured_image_to_rest', 10, 3);
add_filter('rest_prepare_listings', 'uan_add_featured_image_to_rest', 10, 3);
add_filter('rest_prepare_events', 'uan_add_featured_image_to_rest', 10, 3);

/**
 * Add author details to REST API
 */
function uan_add_author_to_rest($data, $post, $context) {
  $author_id = $post->post_author;
  $author = get_userdata($author_id);
  
  if ($author) {
    $data->data['author_details'] = array(
      'id' => $author->ID,
      'name' => $author->display_name,
      'slug' => $author->user_nicename,
      'avatar' => get_avatar_url($author->ID, array('size' => 96)),
      'description' => get_user_meta($author->ID, 'description', true),
    );
  }
  
  return $data;
}
add_filter('rest_prepare_post', 'uan_add_author_to_rest', 10, 3);
add_filter('rest_prepare_listings', 'uan_add_author_to_rest', 10, 3);
add_filter('rest_prepare_events', 'uan_add_author_to_rest', 10, 3);

/**
 * Increase REST API results per page
 */
function uan_rest_api_per_page($args, $request) {
  $args['posts_per_page'] = 20;
  return $args;
}
add_filter('rest_post_query', 'uan_rest_api_per_page', 10, 2);
add_filter('rest_listings_query', 'uan_rest_api_per_page', 10, 2);
add_filter('rest_events_query', 'uan_rest_api_per_page', 10, 2);

/**
 * Add custom REST API endpoints
 */
function uan_register_custom_endpoints() {
  // Featured listings endpoint
  register_rest_route('uan/v1', '/featured-listings', array(
    'methods' => 'GET',
    'callback' => 'uan_get_featured_listings',
    'permission_callback' => '__return_true',
  ));

  // Upcoming events endpoint
  register_rest_route('uan/v1', '/upcoming-events', array(
    'methods' => 'GET',
    'callback' => 'uan_get_upcoming_events',
    'permission_callback' => '__return_true',
  ));

  // Trending posts endpoint
  register_rest_route('uan/v1', '/trending', array(
    'methods' => 'GET',
    'callback' => 'uan_get_trending_posts',
    'permission_callback' => '__return_true',
  ));
}
add_action('rest_api_init', 'uan_register_custom_endpoints');

/**
 * Get featured listings
 */
function uan_get_featured_listings($request) {
  $args = array(
    'post_type' => 'listings',
    'posts_per_page' => 6,
    'meta_key' => 'featured',
    'meta_value' => '1',
    'orderby' => 'date',
    'order' => 'DESC',
  );

  $query = new WP_Query($args);
  $listings = array();

  if ($query->have_posts()) {
    while ($query->have_posts()) {
      $query->the_post();
      $listings[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'slug' => get_post_field('post_name', get_the_ID()),
        'excerpt' => get_the_excerpt(),
        'featured_image' => get_the_post_thumbnail_url(get_the_ID(), 'uan-medium'),
        'acf' => get_fields(get_the_ID()),
      );
    }
    wp_reset_postdata();
  }

  return rest_ensure_response($listings);
}

/**
 * Get upcoming events
 */
function uan_get_upcoming_events($request) {
  $args = array(
    'post_type' => 'events',
    'posts_per_page' => 10,
    'meta_key' => 'event_date',
    'orderby' => 'meta_value',
    'order' => 'ASC',
    'meta_query' => array(
      array(
        'key' => 'event_date',
        'value' => date('Y-m-d'),
        'compare' => '>=',
        'type' => 'DATE',
      ),
    ),
  );

  $query = new WP_Query($args);
  $events = array();

  if ($query->have_posts()) {
    while ($query->have_posts()) {
      $query->the_post();
      $events[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'slug' => get_post_field('post_name', get_the_ID()),
        'excerpt' => get_the_excerpt(),
        'featured_image' => get_the_post_thumbnail_url(get_the_ID(), 'uan-medium'),
        'acf' => get_fields(get_the_ID()),
      );
    }
    wp_reset_postdata();
  }

  return rest_ensure_response($events);
}

/**
 * Get trending posts
 */
function uan_get_trending_posts($request) {
  $args = array(
    'post_type' => array('post', 'listings', 'events'),
    'posts_per_page' => 10,
    'orderby' => 'comment_count',
    'order' => 'DESC',
    'date_query' => array(
      array(
        'after' => '7 days ago',
      ),
    ),
  );

  $query = new WP_Query($args);
  $posts = array();

  if ($query->have_posts()) {
    while ($query->have_posts()) {
      $query->the_post();
      $posts[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'slug' => get_post_field('post_name', get_the_ID()),
        'type' => get_post_type(),
        'excerpt' => get_the_excerpt(),
        'featured_image' => get_the_post_thumbnail_url(get_the_ID(), 'uan-thumbnail'),
        'comment_count' => get_comments_number(),
      );
    }
    wp_reset_postdata();
  }

  return rest_ensure_response($posts);
}

/**
 * Add view counter
 */
function uan_set_post_views($post_id) {
  $count_key = 'post_views_count';
  $count = get_post_meta($post_id, $count_key, true);
  
  if ($count == '') {
    $count = 0;
    delete_post_meta($post_id, $count_key);
    add_post_meta($post_id, $count_key, '0');
  } else {
    $count++;
    update_post_meta($post_id, $count_key, $count);
  }
}

/**
 * Track post views via REST API
 */
function uan_track_post_view($data, $post, $context) {
  if ($context === 'view') {
    uan_set_post_views($post->ID);
  }
  return $data;
}
add_filter('rest_prepare_post', 'uan_track_post_view', 10, 3);
add_filter('rest_prepare_listings', 'uan_track_post_view', 10, 3);
add_filter('rest_prepare_events', 'uan_track_post_view', 10, 3);

/**
 * Security: Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Security: Remove WordPress version
 */
remove_action('wp_head', 'wp_generator');

/**
 * Optimize REST API performance
 */
function uan_optimize_rest_api() {
  // Remove unnecessary REST API links
  remove_action('wp_head', 'rest_output_link_wp_head');
  remove_action('wp_head', 'wp_oembed_add_discovery_links');
  remove_action('template_redirect', 'rest_output_link_header', 11);
}
add_action('after_setup_theme', 'uan_optimize_rest_api');
