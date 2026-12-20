# Med Academy · WordPress Corporate Demo

A small education website built with WordPress, Astra and the block editor. The site has a static Home page, an About Us page and a Contact page. A custom PHP plugin keeps the latest announcement on the homepage.

## Screenshots

### Homepage

![Med Academy homepage with the latest exam registration announcement](screenshots/homepage.webp)

### Announcement

![Registration details after following the homepage link](screenshots/announcement.webp)

### WordPress admin

![Med Academy Announcements enabled in the WordPress Plugins screen](screenshots/plugins.webp)

## Try it locally

1. Create a WordPress site in Local. For the demo layout, activate Astra and publish **Home**, **About Us** and **Contact**. Add them to the primary navigation.
2. In **Settings → Reading**, select **A static page** and choose **Home** as the homepage.
3. Create the **Announcements** category with the slug `announcements`. Publish a post in that category, for example **2027 Medical Exam Registration Is Now Open**.
4. Download this repository as a ZIP. In **Plugins → Add Plugin → Upload Plugin**, select the ZIP, install it and activate **Med Academy Announcements**.
5. Visit Home and select the announcement title to open the post.

## Implementation

The plugin filters `the_content` on the main loop of the static front page. It fetches one published post by category, escapes the title and URL, and prepends a linked notice. The `wp_enqueue_scripts` action loads the stylesheet on the front page. Editors can replace the notice by publishing a newer announcement without editing Home.

## Manual checks

- With no published announcements, the homepage content stays unchanged.
- A newer draft leaves the previous announcement visible. Publishing the draft replaces the link.
- About Us and Contact show no notice.
- Deactivating the plugin removes the notice and preserves the pages and posts.

The repository contains the installable plugin and site setup instructions. WordPress core, Astra, uploads, database contents and local configuration are excluded.

## License

GPL-2.0-or-later
