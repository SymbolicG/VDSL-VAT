<?php
/**
 * Main Template File
 * 
 * This theme is designed as a headless CMS backend.
 * The frontend is handled by the React application.
 * 
 * @package UAN
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
  exit;
}

get_header();
?>

<div class="uan-headless-notice">
  <div class="container">
    <h1><?php _e('UAN - Urban Alternative Network', 'uan'); ?></h1>
    <p><?php _e('This WordPress installation serves as a headless CMS backend.', 'uan'); ?></p>
    <p><?php _e('Please visit the React frontend application to view the site.', 'uan'); ?></p>
    
    <div class="api-links">
      <h2><?php _e('REST API Endpoints:', 'uan'); ?></h2>
      <ul>
        <li><a href="<?php echo rest_url('wp/v2/posts'); ?>" target="_blank">Posts</a></li>
        <li><a href="<?php echo rest_url('wp/v2/listings'); ?>" target="_blank">Listings</a></li>
        <li><a href="<?php echo rest_url('wp/v2/events'); ?>" target="_blank">Events</a></li>
        <li><a href="<?php echo rest_url('wp/v2/categories'); ?>" target="_blank">Categories</a></li>
        <li><a href="<?php echo rest_url('uan/v1/featured-listings'); ?>" target="_blank">Featured Listings</a></li>
        <li><a href="<?php echo rest_url('uan/v1/upcoming-events'); ?>" target="_blank">Upcoming Events</a></li>
        <li><a href="<?php echo rest_url('uan/v1/trending'); ?>" target="_blank">Trending</a></li>
      </ul>
    </div>
  </div>
</div>

<style>
  body {
    background: #05080F;
    color: #F8F9FA;
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
  }
  
  .uan-headless-notice {
    max-width: 800px;
    margin: 100px auto;
    padding: 40px;
    background: rgba(8, 8, 12, 0.8);
    border: 1px solid #8D9196;
    border-radius: 8px;
  }
  
  .uan-headless-notice h1 {
    color: #F9C107;
    font-size: 36px;
    margin-bottom: 20px;
    text-shadow: 0 0 20px #F9C107;
  }
  
  .uan-headless-notice h2 {
    color: #F9C107;
    font-size: 24px;
    margin-top: 40px;
    margin-bottom: 20px;
  }
  
  .uan-headless-notice p {
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 15px;
  }
  
  .api-links ul {
    list-style: none;
    padding: 0;
  }
  
  .api-links li {
    margin: 10px 0;
  }
  
  .api-links a {
    color: #00A8A8;
    text-decoration: none;
    font-size: 16px;
    transition: color 0.3s;
  }
  
  .api-links a:hover {
    color: #F9C107;
  }
</style>

<?php
get_footer();
