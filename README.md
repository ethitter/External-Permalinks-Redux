# External Permalinks Redux #
**Contributors:** [ethitter](https://profiles.wordpress.org/ethitter/), [thinkoomph](https://profiles.wordpress.org/thinkoomph/)  
**Donate link:** http://www.thinkoomph.com/plugins-modules/external-permalinks-redux/  
**Tags:** link, redirect, external link, permalink  
**Requires at least:** 3.0  
**Tested up to:** 7.2  
**Stable tag:** 1.4.0  
**Requires PHP:** 5.2  
**License:** GPLv2 or later  
**License URI:** http://www.gnu.org/licenses/gpl-2.0.html  

Allows you to point WordPress objects (posts, pages, custom post types) to a URL of your choosing.

## Description ##

Allows users to point WordPress objects (posts, pages, custom post types) to a URL of their choosing, which is particularly useful for injecting non-WordPress content into loops. The object appears normally in any loop output, but visitors to the object will be redirected to the specified URL. The plugin also allows you to choose the type of redirect, either temporary (302), or permanent (301).

Through a filter, the External Permalinks Redux meta box can easily be added to custom post types. There is also a function available for use with WordPress' `add_meta_box` function.

This plugin was originally written for use on WordPress.com VIP. It is inspired by and backwards-compatible with Mark Jaquith's Page Links To plugin, meaning users can switch between plugins without risk of losing any existing external links.

This plugin is translation-ready.

## Installation ##

1. Upload external-permalinks-redux.php to /wp-content/plugins/.
2. Activate plugin through the WordPress Plugins menu.

## Frequently Asked Questions ##

### How can I add support for my custom post type? ###
Using the `epr_post_types` filter, one can modify the default array of object types (`post` and `page`) to include additional custom post types or remove the plugin from one of the default post types.

### What other filters does this plugin include? ###
* `epr_meta_key_target` - modify the meta key associated with the external URL
* `epr_meta_key_type` - modify the meta key associated with the redirect type
* `epr_status_codes` - modify array of available status codes used when redirect is issued

## Changelog ##

### 1.4.0 ###
* Restore editing in the block editor for WordPress 5.0 through 5.3, where neither the sidebar panel nor the meta box appeared.
* Show the meta box in the block editor for post types that do not support custom fields, where the sidebar panel cannot work.
* Show the meta box in the classic editor when a post type also supports the block editor.
* Only show the sidebar panel for supported post types.
* Only load the block-editor script in the post and site editors.
* Use the current location of the sidebar panel component in WordPress 6.6 and later, and display the panel in the site editor.
* Resolve deprecation notices from block-editor components.

### 1.3.2 ###
* Fix translations when plugin is used with older WordPress versions.

### 1.3.1 ###
* Fix translations in block editor.

### 1.3 ###
* Introduce block-editor (Gutenberg) sidebar component for supported post types..

### 1.2 ###
* Introduce `get_redirect_data()` method to look up a post ID's redirect.
* Introduce PHPUnit tests
* Conform to current VIP Go Coding Standards.

### 1.1 ###
* Introduce a filter to change the metabox title for clarity. Does break translation for that string if used.
* Add additional HTML classes in the metabox to aid customization.
* Coding standards and PHPDoc cleanup.

### 1.0.4 ###
* Implement singleton pattern for instantiation. Thanks batmoo.

### 1.0.3 ###
* Increase priority of `init` action to ensure that the filters it contains are available to other plugins. Thanks batmoo.

### 1.0.2 ###
* Add status codes filter. Thanks [danielbachhuber](http://wordpress.org/support/topic/plugin-external-permalinks-redux-support-custom-status-codes).
* Correct translation string implementation, removing variable name.
* Miscellaneous cleanup, such as whitespace removal.

### 1.0.1 ###
* Add shortcut function for registering meta box on custom post types. This is included as an alternative to the `epr_post_types` filter discussed in the FAQ.

### 1.0 ###
* Initial release in WordPress.org repository.
* Rewrote original WordPress.com VIP plugin into a class and added support for custom post types.

## Upgrade Notice ##

### 1.4.0 ###
Improves block-editor compatibility across WordPress versions, from 5.0 through 7.2.

### 1.3.2 ###
Fixes translations when plugin is used with older WordPress versions.

### 1.3.1 ###
Fixes translations in block editor.

### 1.3 ###
Introduces block-editor (Gutenberg) sidebar component for supported post types.

### 1.2 ###
Introduces `get_redirect_data()` method along with unit tests and PHPCS cleanup.

### 1.0.4 ###
Implements singleton pattern for instantiation. No functional changes are included in this release.

### 1.0.3 ###
Ensures that filters are available to plugins and themes. Recommended for anyone trying to hook to those filters.

## Screenshots ##

### 1. The metabox provided for the Classic Editor. ###
![The metabox provided for the Classic Editor.](https://git-cdn.e15r.co/wp-plugins/external-permalinks-redux/-/raw/master/.wordpress-org/screenshot-1.png)

### 2. The sidebar plugin provided for the Block Editor. ###
![The sidebar plugin provided for the Block Editor.](https://git-cdn.e15r.co/wp-plugins/external-permalinks-redux/-/raw/master/.wordpress-org/screenshot-2.png)

