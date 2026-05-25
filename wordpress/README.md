# untitled-protocol (WordPress Plugin)

A WordPress plugin for declaring the ontological status of your content using the [Untitled Protocol](https://untitled.now).

## What it does

Adds `<meta name="untitled" content="STATE">` to your WordPress site's `<head>` — no code required.

- **Site-wide default** — Settings → Untitled Protocol → choose a state for all pages
- **Per-post override** — metabox in the editor sidebar, overrides the site-wide setting for that post/page
- Works with posts, pages, and all public custom post types

## Supported states

| State | Meaning |
|-------|---------|
| `now` | Radically present-tense, not a permanent record |
| `draft` | Formally incomplete, subject to change |
| `ephemeral` | Creator intends to remove without notice |
| `anonymous` | Authorship deliberately withheld |
| `collective` | Produced by a group of indeterminate membership |
| `generative` | Produced in whole or in part by a generative process |

## Installation

### Manual

1. Copy the `untitled-protocol/` folder to `wp-content/plugins/`.
2. Activate via **Plugins → Installed Plugins**.
3. Configure at **Settings → Untitled Protocol**.

### WordPress.org (coming soon)

```
wp plugin install untitled-protocol --activate
```

## Example output

```html
<!-- Set site-wide to "now", post overridden to "draft" -->
<meta name="untitled" content="draft">
```

## Security

- All inputs validated against an allowlist of known state tokens
- Nonce verification on metabox saves
- Capability checks (`manage_options` for settings, `edit_post` for metabox)
- All output escaped with `esc_attr()`

## Roadmap

- v0.2: multi-state support (`ephemeral, anonymous`)
- v0.3: X-Untitled HTTP header via `send_headers` hook
- v0.4: Gutenberg block sidebar panel (replacing classic metabox)

## Links

- Spec: [untitled.now/spec/](https://untitled.now/spec/)
- npm package: [untitled-meta](https://www.npmjs.com/package/untitled-meta)
- Tools: [untitled.now/tools/](https://untitled.now/tools/)
