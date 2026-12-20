===  YMC Filter ===
Plugin Name: YMC Filter
Contributors: YMC
Version: 3.16.1
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=wss.office21@gmail.com&currency_code=USD
Tags: filter, grid, ajax, search, posts
Requires at least: 6.2
Tested up to: 7.2
Stable tag: 3.16.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://github.com/YMC-22/Filter-Grids/blob/main/LICENSE

A powerful and flexible plugin to filter and display posts, custom post types, and other content in beautifully designed grid layouts.

== Description ==

YMC Filter is a powerful and flexible WordPress plugin that allows you to easily filter and display your posts, custom post types, and other content in responsive grid layouts.
With an intuitive interface and customizable filters, you can create dynamic, engaging, and visually appealing grids without touching a single line of code.

Whether you’re building a blog, portfolio, news site, or product showcase – YMC Filter helps you display content the way you want: searchable, filterable, and optimized for all devices.

== Key Features == 

- Select one or more post types to display in a grid.
- Sort posts, taxonomies, and terms (manual sorting included).
- Different pagination options: Numeric, Load more, Infinite scroll.
- Multiple templates for filters and post cards.
- Frontend post sorting and search bar.
- Responsive grids with customizable columns, spacing, and breakpoints.
- Featured posts support (inside or outside the grid).
- Popup view for post content.
- Sliders support (post carousel and other types).
- Custom WP_Query integration to build advanced queries.
- Masonry and justified grid layouts.
- Customization options: colors, typography, icons, backgrounds.
- Preloader icon customization.
- Fine-tune terms with icons, colors, backgrounds.
- JS API & Hooks to manage asynchronous filter operations.
- Export / Import settings.
- Multilingual support (WPML, Polylang).
- Constructor for combined filters (mix multiple filter types in one grid).
- Integration with Elementor, WPBakery, and Gutenberg.
- Mobile-friendly UI/UX optimization.
- Visual Card Builder: Create unique post layouts using a drag-and-drop interface.
- Seamless Page Builder Integration: Easily add and configure smart filters within your favorite editors, including Elementor, WPBakery Page Builder, and native Gutenberg blocks.


== Installation ==

1. Upload the plugin files to `/wp-content/plugins/ymc-smart-filter/` or install directly from WordPress.
2. Activate the plugin from the *Plugins* screen.
3. Create a new Filter & Grid instance.
4. Insert the generated shortcode into any page or post.
5. Configure your grid, filters, and design options.

== Frequently Asked Questions ==

= Is YMC Filter free? =
Yes, YMC Filter is free to use.

= Where can I find the Documentation for the plugin? =
Detailed information can be found on GitHub at this <a target="_blank" href="https://github.com/YMC-22/Filter-Grids/tree/main">link</a>.

= Can I use it with custom post types? =
Yes, the plugin fully supports custom post types and taxonomies.

= Does it work with page builders? =
Yes, it integrates with Elementor, WPBakery, and Gutenberg.

= Can I export/import my settings? =
Yes, there is a built-in export/import functionality.

= How can I switch to the old version of the plugin (Legacy Mode)? =
If you prefer using the old version of YMC Filter, you can enable **Legacy Mode**:
1. Go to **YMC Filter → Settings** in your WordPress admin panel.
2. Enable the option **Legacy Mode**.
3. Click **Save settings**.

== Changelog ==

= 3.16.1 =
Security: Hardened `date_query` and `meta_query` sanitization in AJAX and REST post filtering endpoints.
= 3.16.0 =
- Removed the Legacy Mode switching option from plugin settings.
- The modern REST API-based architecture is now used by default and cannot be switched back to Legacy Mode.
- Existing Legacy Mode code is preserved for backward compatibility with older installations.
= 3.15.0 =
Added: Filter Summary sidebar widget displaying an overview of active filter settings across Query & Content, Display & Layout, and Features & Placement sections.
= 3.14.2 =
Security: Fixed an authorization check issue for non-public post statuses in frontend post queries.
= 3.14.1 =
Added: Live search functionality for taxonomy terms in admin settings, supporting both flat and hierarchical display modes.
= 3.14.0 =
Added: New Hierarchical "Tree" display mode for terms in admin settings, allowing nested management of hierarchical taxonomies.
= 3.13.2 =
Added: Support for searching and selecting posts with non-public statuses (Draft, Future, Pending) in the admin settings.
= 3.13.0 =
Added: "Include Children" option for individual taxonomies. Improved hierarchical filter logic to manage sub-term post visibility.
= 3.12.24 =
Fixed: Resolved numeric pagination link issues when using Plain Permalinks or REST API.
= 3.12.23 =
Tweak: Optimized carousel layout performance and reorganized template logic.
= 3.12.22 =
Added: Conditional rendering for Swiper navigation, pagination, and scrollbar based on carousel settings.
= 3.12.21 =
Security: Fixed a stored DOM-based XSS in search autocomplete.
Fixed: Improved SQL query logic to correctly respect post statuses and exclude revisions.
= 3.12.20 =
Security: Fixed a stored DOM-based XSS in autocomplete search and improved query logic to respect post statuses.
= 3.12.19 =
Fixed: Resolved HTML entity encoding issues when saving and rendering Custom CSS and Custom JS.
= 3.12.18 =
Fixed: Output escaping in layout renderer and missing i18n translator comments.
= 3.12.17 =
Fixed: Resolved REST API TypeErrors when processing taxonomy parameters.
= 3.12.15 =
Fixed a server error when lazy loading dropdown terms.
= 3.12.12 =
Fixed: Security Layout Render.
= 3.12.10 =
Security improvements.
= 3.12.9 =
Security: Improved SVG upload validation.
= 3.12.8 =
Security: Fixed privilege escalation in Layout Builder schema saving by enforcing per-filter capability checks.
= 3.12.7 =
Security: Improved access validation for post statuses in Grid and Popup. Added a developer filter to customize guest popup access.
= 3.12.6 =
Security: Improved access validation for the popup REST API endpoint.
= 3.12.3 =
Fixed: WPML compatibility for taxonomy term post counts in filters.
= 3.12.0 =
Added native Gutenberg block support for seamless filter integration.
Enhanced compatibility and dedicated elements for Elementor and WPBakery Page Builders.
= 3.11.6 =
Fixed an SQL Injection vulnerability in the search functionality.
= 3.11.5 =
Tweak: Improved Taxonomy modal UX (conditional visibility for the "All" button and updated text copy).
= 3.11.4 =
Refactored settings saving logic for improved code maintainability.
= 3.11.2 = 
Fixed a REST API issues.
= 3.11.1 =
Added DateTime Picker support for date and time filtering.
= 3.11.0 =
Added Flatpickr Date Picker filter. Improved date filtering performance and stability.
= 3.10.0 =
Major refactor: migrated core frontend AJAX requests to REST API endpoints for improved architecture.
= 3.9.5 =
Added new JavaScript API methods to YMCFilterGrid.
= 3.9.3 =
Added new JavaScript API methods to YMCFilterGrid (internal improvements).
= 3.9.0 =
Optimized asset management; scripts and styles are now enqueued conditionally per shortcode to prevent global duplication.
= 3.8.11 =
Optimization: Implemented conditional loading for Datepicker scripts and styles.
= 3.8.10 =
Added support for selecting multiple post statuses (e.g., Publish, Draft, Pending).
= 3.8.8 =
Added support for the `extra_args` parameter in query modification callbacks.
= 3.8.6 =
Added option to display post count next to each term in filter.
= 3.8.0 =
Term counting and display issues for shared taxonomies. 
= 3.7.0 =
Security improvements: Fixed escaping and sanitization in frontend and admin templates.
= 3.6.7 =
Added new elements to Structural Layout Builder.
= 3.6.3 =
Added available drag and drop elements in Structural Layout Builder.
= 3.6.1 =
Added: New styling options for numeric pagination (Leading Zero, Roman Numerals, Lower Alpha).
= 3.6.0 =
Added Structural Layout Builder.
= 3.5.2 =
Fixed query security bugs.
= 3.5.0 =
Added Usage tab for filters, allowing administrators to see a list of pages and posts where each filter is used.
= 3.4.1 =
Improved recursive sanitization function to safely handle both arrays and strings.
= 3.4.0 =
Added Filter Alphabetical.
= 3.3.4 =
Refactored Data Store.
= 3.3.3 =
New installations now use the latest plugin version (v3.x) by default.
= 3.3.0 =
Added: New option "Show post types visible only in admin" to allow selecting custom post types that are not public but still visible in the WordPress admin area.
= 3.2.3 =
Fixed Custom Swiper bug.
= 3.2.2 =
Guaranteed initialization with retries, MutationObserver support, WeakSet deduplication, and cache handling.
= 3.2.1 =
Fixed Security.
= 3.2.0 =
Improved Dropdown filter:
- Added search field with live term lookup.
= 3.1.6 =
Fixed translations of components for WPML.
= 3.1.5 =
Fixed a bug updated terms.
= 3.1.4 =
Added post view counter feature.
= 3.1.3 =
Added Category element to post card.
= 3.1.2 =
Fixed a bug with the Truncate Post Excerpt.
= 3.1.1 =
Fixed a bug JS popup.
= 3.1.0 =
Added new **Dependent Filter** (linked dropdowns).
= 3.0.2 =
Added new option for the number of filtered posts to display.
= 3.0.1 =
Fixed a bug related to the `ymc_grid` filter.
= 3.0.0 =
Major release. Improved stability and performance.
Added new features, updated grid layouts, and enhanced page builder integration.

== Video ==
https://www.youtube.com/watch?v=nzyeC6jeMHo&ab_channel=YMC




