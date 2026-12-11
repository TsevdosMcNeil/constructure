# Environment Colours for Statamic

A small Statamic addon that makes the current environment obvious in the Control Panel, so nobody edits the live site thinking it is staging. It is the Statamic version of the Codigo Environment Colours WordPress plugin.

[![version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://semver.org)

| Environment | Top bar | Badge | Tab title |
| --- | --- | --- | --- |
| Production | Red `#b32d2e` | ● LIVE | `[LIVE] …` |
| Staging | Gold `#947000` | ● STAGING | `[STAGING] …` |
| Unrecognised (e.g. local) | Normal | None | Normal |

A coloured stripe also runs along the top of every CP page, including the login screen.

## Requirements

- Statamic 5 or 6 (tested on 5.74 and 6.44)
- PHP 8.1+

## Installation

The addon is not on Packagist. Install it from a git repository or from a folder in the site.

**From a git repository** (e.g. once it is pushed to GitHub). In the site's `composer.json`:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/<owner>/statamic-environment-colours" }
]
```

```bash
composer require codigo/statamic-environment-colours
```

**From a folder in the site** (Statamic's convention for local addons):

```bash
mkdir -p addons/codigo
cp -r statamic-environment-colours addons/codigo/
composer config repositories.environment-colours path "addons/codigo/statamic-environment-colours"
composer require codigo/statamic-environment-colours:"*"
```

Commit the `addons/` folder so it is deployed with the site. Laravel finds the addon by itself, nothing to register.

## Configuration

Set the site URLs in `.env` on **each** server (the same two lines everywhere is fine):

```dotenv
ENVIRONMENT_COLOURS_PRODUCTION_URL=https://example.com
ENVIRONMENT_COLOURS_STAGING_URL=https://staging.example.com
```

Check it on the server:

```bash
php please environment-colours:status
php please environment-colours:status --url=https://staging.example.com   # try another URL
```

If a server's config is cached, run `php artisan config:cache` (or `config:clear`) after changing `.env`.

### How the environment is found

`ENVIRONMENT_COLOURS_DETECT` (default `auto`):

- `auto`: the URL the Control Panel is opened on is compared with the configured URLs. If none matches, `APP_ENV` is used (`production` → production, `staging` → staging).
- `url`: URLs only.
- `app_env`: `APP_ENV` only, no URLs needed.

URLs are compared like the WordPress plugin does: on host, port and path. `http` and `https` count as the same, as do a trailing slash and the host's case. `www.example.com` and `example.com` are different, so list both if the CP opens on both (comma-separated):

```dotenv
ENVIRONMENT_COLOURS_PRODUCTION_URL=https://example.com,https://www.example.com
```

URLs come first because staging servers often run with `APP_ENV=production`.

### Other settings

| `.env` | Default | |
| --- | --- | --- |
| `ENVIRONMENT_COLOURS_ENABLED` | `true` | `false` switches everything off on that server |
| `ENVIRONMENT_COLOURS_HEADER` | `true` | Tint the CP top bar |
| `ENVIRONMENT_COLOURS_STRIPE` | `4` | Height in px of the top stripe, `0` for none |
| `ENVIRONMENT_COLOURS_BADGE` | `true` | Show the badge |
| `ENVIRONMENT_COLOURS_BADGE_POSITION` | `bottom-left` | `bottom-left`, `bottom-right`, `top-left` or `top-right` |
| `ENVIRONMENT_COLOURS_TITLE_PREFIX` | `true` | `[LABEL]` in front of the tab title |

To change labels or colours, or add environments (e.g. `local` or `uat`), publish the config:

```bash
php artisan vendor:publish --tag=environment-colours-config
```

and edit `config/environment-colours.php`. Each environment has `url`, `app_env`, `label`, `description` (badge tooltip), `colour` and `colour_text` (top bar), and `accent` and `accent_text` (badge). The first one that matches wins.

## How it works

- A view composer on Statamic's CP `<head>` partial (`statamic::partials.head`, used by every CP page and the login screen in Statamic 5 and 6) pushes a `<style>` block and a short script to its `head` stack. No assets to publish or build.
- Statamic 6: the top bar colour comes from the theme variable `--theme-color-global-header-bg`, which the addon overrides (light and dark mode). Statamic 5: the `.global-header` bar is recoloured directly.
- The script adds the badge and keeps the tab title prefix when Statamic 6 changes the title between pages.
- The front end of the site is not touched.

## Limitations

- A visual aid only: it does not stop anyone editing production or protect staging.
- A Statamic Pro custom CP theme in Statamic 6 still gets its top bar overridden on recognised environments. Turn that off with `ENVIRONMENT_COLOURS_HEADER=false`.
- Future Statamic versions may rename the top bar; the stripe, badge and title keep working regardless.

## Changelog

[CHANGELOG.md](CHANGELOG.md)

## License

MIT. Copyright 2026 Pablo Rica.
