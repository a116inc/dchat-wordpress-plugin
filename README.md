# dChat Webchat — WordPress Plugin

Embeds the [dChat](https://dchat.com.br) webchat widget on any WordPress site, so your visitors can chat with you without editing theme files.

## What it does

dChat already serves an embeddable widget at `https://sistema.dchat.com.br/webchat/widget.js`. To add it to a site, you'd normally paste a snippet like this into your theme:

```html
<script src="https://sistema.dchat.com.br/webchat/widget.js" data-channel="your-channel-slug"></script>
```

This plugin lets you configure the one piece that varies — your channel slug — from a normal wp-admin settings screen, and injects that exact snippet into the footer of every page on your site. No theme editing, no build step, no extra JS/CSS beyond the widget itself.

## Installation

1. Download or clone this repository.
2. Copy the `dchat-webchat` folder into your site's `wp-content/plugins/` directory (so the plugin's main file ends up at `wp-content/plugins/dchat-webchat/dchat-webchat.php`).
3. In wp-admin, go to **Plugins** and activate **dChat Webchat**.
4. Go to **Settings → dChat Webchat** and enter your channel slug (see below).
5. Save Changes. The widget will now load on every front-end page.

## Where to find your channel slug

In dChat, open the channel you want to embed and go to its settings screen. dChat shows an embed snippet there of the form:

```html
<script src="https://sistema.dchat.com.br/webchat/widget.js" data-channel="{slug}"></script>
```

Copy just the `data-channel` value (`{slug}`) into the plugin's settings field — the plugin builds the rest of the snippet for you.

## Uninstalling

Deleting the plugin from wp-admin removes its stored setting (`dchat_webchat_slug`) automatically; no manual cleanup is needed.

## Translations

The plugin's admin-facing strings are translatable via the standard WordPress i18n functions (text domain `dchat-webchat`). A Brazilian Portuguese (`pt_BR`) translation ships in `dchat-webchat/languages/`, so if your site's admin language is set to Português do Brasil, the settings screen is already translated automatically.

To add another language:

1. Use the `dchat-webchat/languages/dchat-webchat.pot` template as a starting point.
2. Translate it into a `dchat-webchat-{locale}.po` file (e.g. `dchat-webchat-pt_PT.po`), where `{locale}` matches a WordPress locale code.
3. Compile it to `dchat-webchat-{locale}.mo` (e.g. with `msgfmt` or Poedit) and place both files in `dchat-webchat/languages/`.

WordPress will pick up the matching translation automatically based on the site's configured language.
