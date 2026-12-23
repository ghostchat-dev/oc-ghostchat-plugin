# GhostChat for October CMS

Adds [GhostChat](https://ghostchat.dev) live chat to your October CMS site. Paste your Site ID, save, and the chat appears on your pages.

GhostChat is lightweight, privacy-first live chat for small businesses and small teams. The widget sets no cookies, stores nothing in the visitor's browser until they open the chat, and adds under 18 KB to a page load. You answer from the GhostChat dashboard, the Android app or your email, and every site on your account shares one inbox.

An optional AI assistant add-on can answer visitors around the clock and hand off to you when it can't.

## Why a plugin

You could paste the GhostChat code into a layout yourself. With the plugin:

- There's no template to edit. You paste your Site ID on a settings page.
- The chat is on every layout of your theme, and it stays when you update the theme or switch to another one.
- You decide who can change it, with its own permission: **Manage GhostChat settings**.

## Requirements

- October CMS 4, PHP 8.2 or later.
- A GhostChat account.

## Installation

In the October CMS backend, open **Settings › Software Updates › Install Packages**, search for **GhostChat** and install it.

Or, from the command line:

```bash
php artisan plugin:install GhostChat.LiveChat
```

## Setup

1. Sign up at [ghostchat.dev](https://ghostchat.dev) and add your website.
2. In the GhostChat dashboard, open **Sites**, choose your site and copy its **Site ID**.
3. In October CMS, open **Settings › GhostChat**, paste the Site ID (or the whole installation code; only the Site ID is kept) and save.

The chat now shows on the front end of your site. To turn it off, empty the field and save.

If the GhostChat code is already in your theme, the plugin adds nothing to those pages, so the chat loads only once. Remove that code to let the plugin take over.

**More than one site.** One Site ID covers every site in your October CMS install, and all chats land in one inbox.

## What the plugin does

It adds one script tag before `</body>` on your site's pages:

```html
<script src="https://api.ghostchat.dev/widget.js" data-site="YOUR_SITE_ID" data-source="october-1.0.0" data-api="https://api.ghostchat.dev" data-no-optimize="1" defer></script>
```

This is the same tag the GhostChat dashboard gives you, plus `data-source` (the plugin version) and `data-api` (pins the API address). It's added once per page, and never in the backend or on AJAX requests.

October CMS adds it to pages that contain a `</body>` tag. On a headless setup, paste the installation code into your front end instead.

If you use page caching, clear the cache after saving the Site ID so cached pages pick up the chat.

## Privacy

The widget loads from GhostChat's servers and talks to them to run the chat. What GhostChat collects, and why, is in its [privacy policy](https://ghostchat.dev/privacy). Mention GhostChat in your own privacy notice, as you would for any chat on your site.

The plugin stores nothing but its one setting, adds no database tables, and October CMS sends nothing to GhostChat.

## Support

- Problems with this plugin: [open an issue](https://github.com/ghostchat-dev/oc-ghostchat-plugin/issues)
- Anything else: [ghostchat.dev/contact](https://ghostchat.dev/contact)

## License

MIT. See [LICENSE.md](LICENSE.md).
