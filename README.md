# UAN WordPress Theme

A headless WordPress theme for the Urban Alternative Network (UAN) - Second Life's alternative community directory.

## Description

This theme is designed to work as a headless CMS backend for the UAN React frontend application. It provides REST API endpoints for listings, events, and blog posts with custom fields and taxonomies.

## Features

- **Custom Post Types:**
  - Listings (stores, venues, creators)
  - Events (upcoming events and gatherings)

- **Custom Taxonomies:**
  - Listing Categories
  - Event Categories

- **REST API Integration:**
  - Full REST API support for all post types
  - ACF fields exposed in REST API
  - Custom endpoints for featured content
  - CORS enabled for frontend integration

- **Custom Endpoints:**
  - `/wp-json/uan/v1/featured-listings` - Featured listings
  - `/wp-json/uan/v1/upcoming-events` - Upcoming events
  - `/wp-json/uan/v1/trending` - Trending posts

- **Security Features:**
  - XML-RPC disabled
  - WordPress version hidden
  - Optimized REST API

## Installation

1. **Upload Theme:**
   - Upload the `uan` folder to `/wp-content/themes/`
   - Or install via WordPress admin: Appearance → Themes → Add New → Upload Theme

2. **Activate Theme:**
   - Go to Appearance → Themes
   - Click "Activate" on UAN theme

3. **Install Required Plugins:**
   - Advanced Custom Fields (ACF)
   - Custom Post Type UI (optional, post types are registered in theme)

4. **Configure ACF Fields:**
   Follow the setup guide in `/docs/wordpress-setup-guide.md`

5. **Set Permalinks:**
   - Go to Settings → Permalinks
   - Select "Post name" structure
   - Click "Save Changes"

6. **Configure CORS:**
   - Edit `functions.php`
   - Add your frontend domain to `$allowed_origins` array

## Required Plugins

### Essential
- **Advanced Custom Fields (ACF)** - For custom fields on listings and events

### Recommended
- **WP REST API Controller** - Better REST API control
- **JWT Authentication** - For authenticated requests (if needed)

## Custom Fields Setup

### For Listings Post Type

Create a field group "Listing Details" with:
- **SLURL** (Text) - Second Life URL
- **Category** (Select) - fashion, furniture, real-estate, events
- **Rating** (Number) - 0-5 rating
- **Views** (Number) - View count
- **Featured** (True/False) - Featured listing flag

### For Events Post Type

Create a field group "Event Details" with:
- **Event Date** (Date Picker) - Event date
- **Event Time** (Text) - Event time
- **Event Location** (Text) - Venue name
- **SLURL** (Text) - Second Life URL

## REST API Endpoints

### Standard WordPress Endpoints
- `GET /wp-json/wp/v2/posts` - Blog posts
- `GET /wp-json/wp/v2/listings` - Listings
- `GET /wp-json/wp/v2/events` - Events
- `GET /wp-json/wp/v2/categories` - Categories
- `GET /wp-json/wp/v2/users` - Users
- `GET /wp-json/wp/v2/media` - Media

### Custom UAN Endpoints
- `GET /wp-json/uan/v1/featured-listings` - Featured listings
- `GET /wp-json/uan/v1/upcoming-events` - Upcoming events (sorted by date)
- `GET /wp-json/uan/v1/trending` - Trending posts (by comments, last 7 days)

### Query Parameters
- `per_page` - Results per page (default: 20)
- `page` - Page number
- `search` - Search query
- `categories` - Filter by category ID
- `orderby` - Sort field (date, title, etc.)
- `order` - Sort direction (asc, desc)

## Frontend Integration

1. **Update React App `.env`:**
   ```
   VITE_WORDPRESS_API_URL=https://your-site.com/wp-json/wp/v2
   VITE_WORDPRESS_SITE_URL=https://your-site.com
   ```

2. **Test API Connection:**
   - Visit `https://your-site.com/wp-json/wp/v2/posts`
   - Should return JSON response

3. **Verify CORS:**
   - Check browser console for CORS errors
   - Ensure your domain is in `$allowed_origins`

## Customization

### Adding Custom Fields
1. Install ACF plugin
2. Create field group
3. Assign to post type
4. Fields automatically appear in REST API

### Adding Custom Endpoints
Edit `functions.php` and add to `uan_register_custom_endpoints()`:

```php
register_rest_route('uan/v1', '/your-endpoint', array(
  'methods' => 'GET',
  'callback' => 'your_callback_function',
  'permission_callback' => '__return_true',
));
```

### Modifying CORS Settings
Edit `uan_enable_cors()` in `functions.php`:

```php
$allowed_origins = array(
  'http://localhost:5173',
  'https://your-production-domain.com',
);
```

## Troubleshooting

### CORS Errors
- Verify domain is in `$allowed_origins`
- Check browser console for specific error
- Clear WordPress cache

### 404 on Custom Post Types
- Go to Settings → Permalinks
- Click "Save Changes" to flush rewrite rules

### ACF Fields Not Showing
- Ensure ACF plugin is activated
- Check field group location rules
- Verify REST API format is 'standard'

### Empty API Responses
- Publish some content
- Check post type visibility settings
- Verify "Show in REST API" is enabled

## Support

For issues and questions:
- Check `/docs/wordpress-setup-guide.md`
- Visit WordPress REST API documentation
- Check ACF documentation

## Changelog

### Version 1.0.0
- Initial release
- Custom post types (Listings, Events)
- REST API integration
- ACF support
- Custom endpoints
- CORS configuration
- Security enhancements

## Credits

- Theme: UAN Team
- Framework: WordPress
- Custom Fields: Advanced Custom Fields
- Frontend: React + Vite

## License

GNU General Public License v2 or later
http://www.gnu.org/licenses/gpl-2.0.html
