=== Post Sticky Notes ===
Contributors: gkits
Tags: sticky notes, tasks todo, admin notes, post notes
Requires at least: 6.0
Tested up to: 6.9
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage tasks and notes directly within your WordPress posts, pages, CPTs by improving your editorial workflow.

== Description ==

**Post Sticky Notes** is the ultimate editorial companion for WordPress. It adds a seamless note-taking and task management system directly into the block editor sidebar. Whether you are a solo blogger keeping track of ideas or a team managing editorial feedback, Post Sticky Notes keeps your to-dos right where you need them—attached to the content.

Stop switching between external project management tools and your content. With Post Sticky Notes, you can leave reminders, draft outlines, or list required updates specifically for the post you are editing.

### 🚀 Key Features

*   **Integrated Sidebar Panel**: Access your "Tasks" and "Notes" tabs directly in the block editor (Gutenberg) without cluttering the interface.
*   **Per-Post To-Do Lists**: Create checklist items specific to each post. Track progress with simple completed/pending toggles.
*   **Rich Text Notes**: Add detailed sticky notes with titles and descriptions to store ideas, references, or instructions.
*   **Dashboard Widget**: Stay on top of your work with the "My Pending Tasks" dashboard widget, which aggregates incomplete tasks across all your posts.
*   **Quick Preview**: View tasks and notes instantly from the "All Posts" screen via a convenient columns popup—no need to open the editor just to check a note.
*   **Role-Based Access Control**: configure exactly which user roles (e.g., Administrator, Editor, Author) can view and manage notes via the settings page.
*   **Custom Post Type Support**: Enable the plugin for Posts, Pages, or any registered Custom Post Type available on your site.
*   **Native UI**: Designed to look and feel exactly like WordPress, ensuring a smooth user experience.

== Installation ==

1.  Upload the `post-sticky-notes` folder to the `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  Go to **Settings > Post Sticky Notes** to configure enabled post types and allowed user roles.
4.  Open any post or page to see the new "Sticky Notes" icon in the top-right sidebar.

== Frequently Asked Questions ==

= Can I use this on Custom Post Types? =
Yes! You can select which post types (e.g., Products, Portfolios, etc.) should have the Sticky Notes sidebar enabled by visiting **Settings > Post Sticky Notes**.

= Who can see the notes? =
Visibility is controlled by the "Who can manage Notes" setting. By default, only Administrators can see and edit them, but you can allow Editors, Authors, or any other role.

= Where is the data stored? =
All tasks and notes are stored securely as WordPress post meta (`_psmn_tasks` and `_psmn_notes`). This ensures your data remains linked to the specific post and is cleaned up if the post is deleted.

= Does this work with the Classic Editor? =
Currently, Post Sticky Notes is designed specifically for the modern Block Editor (Gutenberg).

== Screenshots ==

1.  **Sidebar Interface**: Manage tasks and notes easily while editing.
2.  **Dashboard Widget**: See all your pending tasks at a glance.
3.  **Quick Preview**: View notes from the post list screen.
4.  **Settings Panel**: Configure permissions and post types.

== Changelog ==

= 1.0.0 =
*   Initial release.
*   Added Tasks and Notes sidebar.
*   Added Dashboard widget for pending tasks.
*   Added "Notes" column with quick preview modal.
*   Added Settings page for access control.
