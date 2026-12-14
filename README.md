# GhostChat for Joomla

Adds [GhostChat](https://ghostchat.dev) live chat to your Joomla site. Paste your Site ID, enable the plugin, and the chat appears on your pages.

GhostChat is lightweight, privacy-first live chat for small businesses and small teams. The widget sets no cookies, stores nothing in the visitor's browser until they open the chat, and adds about 20 KB to a page load. You answer from the GhostChat dashboard, the Android app or your email, and every site on your account shares one inbox.

An optional AI assistant add-on can answer visitors around the clock and hand off to you when it can't.

This plugin needs a GhostChat account.

## Requirements

- Joomla 5 or 6.
- PHP 8.1 or later (Joomla 6 itself needs PHP 8.3).
- A GhostChat account.

## Installation

1. Download [plg_system_ghostchat.zip](https://github.com/ghostchat-dev/joomla-ghostchat/releases/latest/download/plg_system_ghostchat.zip), the latest release.
2. In Joomla, open **System › Install › Extensions** and upload the file.

Updates arrive through Joomla's own updater (**System › Update › Extensions**).

## Setup

1. Sign up at [ghostchat.dev](https://ghostchat.dev) and add your website.
2. In the GhostChat dashboard, open **Sites**, choose your site and copy its **Site ID**.
3. In Joomla, open **System › Manage › Plugins** and choose **System - GhostChat**.
4. Paste the Site ID (or the whole installation code; only the Site ID is kept), set **Status** to **Enabled** and save.

The chat now shows on your site's pages. If you pasted the GhostChat code into your template before, remove it so the page loads the chat only once.

**More than one language.** One Site ID covers every language of your site, and all chats land in one inbox.

## What the plugin does

It adds one script tag to your site's pages:

```html
<script src="https://api.ghostchat.dev/widget.js" data-site="YOUR_SITE_ID" data-source="joomla-0.1.0" data-api="https://api.ghostchat.dev" data-no-optimize="1" defer></script>
```

This is the same tag the GhostChat dashboard gives you, plus `data-source` (the plugin version) and `data-api` (pins the API address). Joomla's Web Asset Manager adds it with your template's other scripts, once per page. It's never added in the administrator, in modal windows or print views (`tmpl=component`), or to non-HTML responses.

**Caching.** If you use page caching, clear the cache after saving the Site ID so cached pages pick up the chat, and again after you disable or uninstall the plugin so they drop it.

**Consent tools.** If a cookie-consent tool blocks the chat, the script to categorize is `https://api.ghostchat.dev/widget.js`; file it under your own policy.

**Optimizers.** The tag carries `data-no-optimize`, and JCH Optimize's default settings leave it alone. If your optimizer delays or combines scripts, exclude `api.ghostchat.dev/widget.js`.

**Content Security Policy.** Joomla's CSP is off by default. If you turn it on in the **HTTP Headers** plugin, add these directives:

- `script-src https://api.ghostchat.dev`. With the nonce option on, Joomla also adds its nonce to the tag.
- `connect-src https://api.ghostchat.dev wss://api.ghostchat.dev`
- `img-src https: blob:`
- `style-src-elem 'unsafe-inline'`, `style-src-attr 'unsafe-inline'` and `script-src-attr 'unsafe-inline'`

The chat window uses inline styles and a few inline event handlers. Joomla's nonce option puts a nonce on `script-src` and `style-src`, and browsers then ignore `'unsafe-inline'` in those two. The three narrower directives above don't get the nonce, so the chat keeps its styling.

## Privacy

The widget loads from GhostChat's servers and talks to them to run the chat. What GhostChat collects, and why, is in its [privacy policy](https://ghostchat.dev/privacy). Mention GhostChat in your own privacy notice, as you would for any chat on your site.

The plugin stores nothing but its one setting, adds no database tables, and Joomla sends nothing to GhostChat.

## Support

- Problems with this plugin: [open an issue](https://github.com/ghostchat-dev/joomla-ghostchat/issues)
- Anything else: [ghostchat.dev/contact](https://ghostchat.dev/contact)

## License

GNU General Public License version 2 or later. See [LICENSE.txt](LICENSE.txt).
