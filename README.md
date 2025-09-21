# Simple Login Customizer

Customize the default WordPress login page with your own logo and brand colors. Includes a live preview inside the WP Admin so you can see changes before saving.

- Version: 1.1
- Requires: WordPress 5.0+
- Tested up to: 6.x
- PHP: 7.4+
- Author: Kehinde Egunjobi

## Features
- Upload and display a custom logo on the login screen.
- Change background, primary button, and text colors.
- Live preview panel in the settings page (no page reload required).
- Uses core WordPress hooks/filters (safe and future‑friendly).

## How it works
This plugin registers a new admin page under "Login Customizer" and stores settings in the `slc_settings` option. On the front-end login page, it injects CSS that reflects your selections.

Key files:
- `login-customizer.php` – Main plugin file (admin page, settings, sanitization, and front-end CSS injection)
- `css/admin.css` – Admin UI styles for the settings and preview pane
- `js/preview.js` – Live preview logic for color pickers and logo

## Installation
1. Download or clone this plugin into:
   `wp-content/plugins/login-customizer/`
2. In WordPress Admin, go to Plugins and activate “Simple Login Customizer”.
3. Navigate to: Settings page at `Login Customizer` in the admin sidebar (top‑level menu).

Alternatively, zip the folder and upload via Plugins > Add New > Upload Plugin.

## Usage
1. Open `Login Customizer` from the WP Admin left menu.
2. In the “Upload Logo” field, choose a logo image (ideally a transparent PNG/SVG). Save to store it in Media Library.
3. Pick your preferred:
   - Background color (applies to the login page background)
   - Button color (applies to the primary login button)
   - Text color (applies to labels and helper text)
4. Use the live preview on the right to see changes instantly.
5. Click “Save Changes”. Visit `/wp-login.php` (or `/wp-admin` while logged out) to see the customized screen.

## Settings storage
- Option name: `slc_settings`
- Structure:
  ```json
  {
    "logo": "<image URL>",
    "background_color": "#f1f1f1",
    "button_color": "#2271b1",
    "text_color": "#3c434a"
  }
  ```

## Security and sanitization
- Settings registered via `register_setting('login_customizer', 'slc_settings', ...)`.
- Sanitization performed in `slc_sanitize_settings()`:
  - Colors sanitized with `sanitize_hex_color()`
  - Logo uploaded through WordPress `media_handle_upload()`
- Direct access to the plugin file is blocked with an `ABSPATH` check.

## Hooks & filters used
- `admin_menu` → adds the top‑level “Login Customizer” menu.
- `admin_print_styles-{$page}` → enqueues admin CSS/JS on the settings screen.
- `admin_init` → registers settings (`slc_settings`).
- `login_enqueue_scripts` → injects CSS on the login page based on saved settings.
- `login_headerurl` → changes login logo link to the site home URL.
- `login_headertext` → changes login logo title to the site name.

## Programmatic access
Read the option in your code:
```php
$settings = get_option('slc_settings', [
    'logo' => '',
    'background_color' => '#f1f1f1',
    'button_color' => '#2271b1',
    'text_color' => '#3c434a',
]);
```

## Compatibility notes
- Works on the core WP login page (`/wp-login.php`). If a security plugin changes the login URL, this plugin’s CSS will still apply there as long as it enqueues `login_enqueue_scripts`.
- Some themes/plugins that dramatically alter login markup may override visual results.

## FAQ
- Q: Does it support SVG logos?
  - A: Yes, if your WordPress allows SVG uploads. Otherwise, use PNG.
- Q: Where are files stored?
  - A: The uploaded logo is stored in the Media Library. Admin CSS/JS are written to this plugin’s `css/` and `js/` folders on activation if they don’t already exist.
- Q: Can I reset to defaults?
  - A: Remove the logo and pick the default colors, then save.

## Uninstall
This version does not remove the `slc_settings` option on uninstall to avoid accidental data loss. If you need a full cleanup, delete the option manually:
```php
delete_option('slc_settings');
```

## Changelog
- 1.1
  - Added live preview for colors and logo
  - Wrote admin CSS/JS on activation if missing
  - Improved sanitization and documentation
- 1.0
  - Initial release (basic logo & color customization)

## License
GPL-2.0-or-later. See https://www.gnu.org/licenses/gpl-2.0.html
