=== Missionary Trips Planner ===
Contributors: sacredcanvas
Tags: missions, trips, groups, registration, church
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A mission trip registration system with group functionality, leader dashboards, and payment tracking.

== Description ==

Missionary Trips Planner provides a complete mission trip management system for churches and organizations.

**Features:**

* Custom post type for mission trips
* User registration and login system
* Group creation and management
* Group leader dashboard with member oversight
* Payment tracking (manual recording)
* Beautiful Sacred Canvas dashboard design
* Elementor-compatible shortcodes
* Mobile-responsive design

**Shortcodes:**

* `[mission_register]` — Registration form
* `[mission_login]` — Login form
* `[mission_dashboard]` — User/leader dashboard
* `[mission_join_trip id="X"]` — Trip join button

**User Roles:**

* Mission Participant — Can view own trip and payment data
* Mission Group Leader — Can manage group members and view payment statuses

== Installation ==

1. Upload the `missionary-trips-planner` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Create pages with the shortcodes: `[mission_register]`, `[mission_login]`, `[mission_dashboard]`
4. Create mission trips under Mission Trips → Add New Trip
5. Use `[mission_join_trip id="X"]` on trip pages (replace X with the trip post ID)

== Changelog ==

= 1.0.0 =
* Initial release
