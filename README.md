# Awesome Custom Environment (ACE)

Customise the WordPress admin colour scheme, with day and night modes and a React-based colour theme editor. The plugin header name is "Custom Admin Color Options".

By Shane Rounce / AceMedia.

## Features

- Custom colour palettes for the admin interface, created in a React-based settings UI.
- Day and night modes, switchable from the admin bar.
- Per-user preferences: day, night and default colour schemes are stored per user.
- Day and night scheme options on each user's profile screen.
- Admin bar colour control.

## Requirements

- WordPress (no minimum stated in the plugin header; `readme.txt` lists tested up to 6.7)
- PHP 7.4 or later (as stated in `readme.txt`)

## Installation

### From a release (recommended)

1. Download the zip from the [latest GitHub Release](https://github.com/AceMedia/Awesome-Custom-Environment/releases/latest).
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the zip and click **Install Now**.
3. Click **Activate**.

### From source

```bash
git clone https://github.com/AceMedia/Awesome-Custom-Environment.git ace-custom-environment
cd ace-custom-environment
npm install
npm run build
npm run plugin-zip
```

Upload the generated zip, or copy the folder into `wp-content/plugins/` and activate it.

## Usage

1. Open **Color Options** in the admin menu (requires `manage_options`) to create and preview palettes.
2. Use the day and night switch in the admin bar to change mode.
3. Each user can set their day and night schemes on their own profile screen.

## Configuration

Colour choices are saved per user in user meta (`admin_color`, `day_color_scheme`, `night_color_scheme`, `default_color_scheme`). The settings UI reads and writes through a `wp/v2/color-options` REST route, where writes require `manage_options`.

## Development

```bash
npm install
npm start          # watch JavaScript and Sass
npm run build      # clean, then build JavaScript and Sass
npm run build-js
npm run build-css
npm run lint:js
npm run lint:css
npm run format
npm run plugin-zip
```

## Licence

GPL-2.0-or-later. See [LICENSE](LICENSE) and <https://www.gnu.org/licenses/gpl-2.0.html>.

Author: Shane Rounce / AceMedia. Repository: <https://github.com/AceMedia/Awesome-Custom-Environment>
