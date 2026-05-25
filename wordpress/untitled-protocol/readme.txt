=== Untitled Protocol ===
Contributors: untitlednow
Tags: meta, content, status, protocol, draft, ephemeral
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.2
Stable tag: 0.1.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Declare the ontological status of your content — now, draft, ephemeral, anonymous, collective, or generative — via the Untitled Protocol.

== Description ==

The **Untitled Protocol** is a lightweight, machine-readable standard for declaring the status of web content. This plugin lets you add the `<meta name="untitled">` tag to your WordPress site with no code required.

**Site-wide setting:** choose a default state for all pages via Settings → Untitled Protocol.

**Per-post override:** each post, page, or custom post type has a metabox in the editor sidebar where you can override the site-wide setting for that specific piece of content.

**Supported states:**

* `now` — radically present-tense content, not a permanent record
* `draft` — formally incomplete, subject to change
* `ephemeral` — creator intends to remove without notice
* `anonymous` — authorship deliberately withheld
* `collective` — produced by a group of indeterminate membership
* `generative` — produced in whole or in part by a generative process

Learn more at [untitled.now](https://untitled.now) and read the [full specification](https://untitled.now/spec/).

== Installation ==

1. Upload the `untitled-protocol` folder to `/wp-content/plugins/`.
2. Activate the plugin via **Plugins → Installed Plugins**.
3. Go to **Settings → Untitled Protocol** to set the site-wide state (optional).
4. Edit any post or page and use the **Untitled Protocol** metabox in the sidebar to set a per-post state.

== Frequently Asked Questions ==

= What does the meta tag look like? =

```html
<meta name="untitled" content="now">
```

= Can I set multiple states at once? =

The settings dropdown supports single states for v0.1. Multi-value support (e.g. `ephemeral, anonymous`) is planned for v0.2.

= Does this add any HTTP headers? =

Not in v0.1. X-Untitled header support requires server-level configuration and will be added in a future release.

= Does it slow down my site? =

No. The plugin adds one database read per request (cached by WordPress's object cache if available) and outputs a single `<meta>` tag. There are no external HTTP requests, no JavaScript, and no CSS.

== Changelog ==

= 0.1.0 =
* Initial release.
* Site-wide state setting (Settings → Untitled Protocol).
* Per-post / per-page metabox override.
* Outputs `<meta name="untitled">` via `wp_head`.
