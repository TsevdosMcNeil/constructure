
# Change Log
All notable changes to this project will be documented in this file.
 
The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).


---

## TODO

---

## [0.13.6] - 2026-12-21

### Added
 - Separator component



## [0.13.5] - 2026-12-11

### Changed
 - Environment Colours addon 1.2.0: also supports Statamic 4 (header logo and icons recoloured there), PHP `^8.0`. README: how to install on older sites when Composer blocks packages with security advisories. No change in Constructure's behaviour.

## [0.13.4] - 2026-12-11

### Added
 - Environment Colours addon README: "Checking it's working" section, with `composer show codigo/statamic-environment-colours`, `php please environment-colours:status` (example output and what each result means), Docker versions, the browser check and where it shows in CP > Addons.

## [0.13.3] - 2026-12-11

### Added
 - Environment Colours addon 1.1.0: green Control Panel ("● LOCAL" badge, "[LOCAL]" tab title) on local machines, found by `APP_ENV=local`. Added to the addon and to `config/environment-colours.php`; `.env.example` mentions the optional `ENVIRONMENT_COLOURS_LOCAL_URL`.

## [0.13.2] - 2026-12-11

### Added
 - Environment Colours addon: `PUBLISHING.md` with the steps to publish it on GitHub, Packagist and the Statamic Marketplace, so CP > Addons shows it as a card with a details page instead of under "Unlisted Addons". Linked from the addon's README.

## [0.13.1] - 2026-12-11

### Added
 - Environment Colours addon README: "In Docker" (`docker compose exec statamic composer install`, `... php please environment-colours:status`, `config:clear`) and "On a remote server, from the zip on your computer" (scp, unzip into `addons/codigo/`, composer, `.env`, check; also updating and removing).

### Fixed
 - README Quick start: `docker compose exec statamic ...` instead of `app`. `exec` takes the service name from `docker-compose.yml` (`statamic`), not the container name (`statamic_app`).

## [0.13.0] - 2026-12-11

### Added
 - Environment Colours addon (`codigo/statamic-environment-colours` 1.0.0) in `statamic/addons/codigo/statamic-environment-colours`, installed from a composer path repository (`addons/*/*`). The Control Panel gets a red top bar and a "● LIVE" badge on production, and a gold top bar and a "● STAGING" badge on staging, plus a coloured stripe on the login screen and "[LIVE]" / "[STAGING]" in the tab title. Local stays normal. Same idea as the Codigo Environment Colours WordPress plugin, and reusable on any Statamic 5 or 6 site (see the addon's README).
 - `config/environment-colours.php` (the addon's config, published) with the staging URL `https://beta.constructure.tm-studio.co.uk` as default, so staging needs no `.env` change. Production is found by `APP_ENV=production` until `ENVIRONMENT_COLOURS_PRODUCTION_URL` is set.
 - `.env.example`: the optional `ENVIRONMENT_COLOURS_*` settings.
 - README: link to the addon's README.

## [0.12.1] - 2026-12-10

### Added
 - `docs/DEPLOY.md`: "Deploying by hand" (the steps `deploy.py` runs, without the script), "Deploying with git on the server" (one-time setup, credentials with a read-only deploy key instead of a token in the pull URL, each deploy, rollback) and the shared "Server steps".

## [0.12.0] - 2026-12-10

### Added
 - `deploy.py`: deploys the project to staging or production over SSH and rsync. It builds the assets locally, uploads the code to a copy on the server, previews the changes, backs up, syncs with sudo, sets owner and permissions, runs `composer install --no-dev` and the cache commands, and checks the site responds. Never touches content, users, uploads, storage or `.env` files. `--rollback` restores a backup.
 - `deploy.ini.example` with Constructure's settings: staging folder `/data/webs/constructure`, health check on `https://beta.constructure.tm-studio.co.uk/`, the server-only `docker-compose.override.yml`, and local folders to leave out. `deploy.py` copies it to `deploy.ini` on its first run.
 - `docs/DEPLOY.md`, linked from the README.
 - `deploy.ini` in `.gitignore`.

### Changed
 - `deploy.py` (from the generic Statamic/Docker version): `server_compose` setting for the server's compose file. A committed one is uploaded and must be in `COMPOSE_FILE`. A git-ignored one, like Constructure's `docker-compose.override.yml`, stays on the server and Compose loads it by itself. Settings in `[DEFAULT]` apply to every environment, and `extra_excludes` are also left out of the server backups.

## [0.11.2] - 2026-12-10

### Added
 - Globals > Related Projects: "Show previous projects when none are selected" toggle (`related_show_previous`, on by default). Off: projects with no Related Entries show no block. A set saved before this option existed counts as on.
 - Project: "Hide Related Projects" toggle (`related_hide`) in the Related Projects section. It hides the block on that project in every case.
 - Project edit page: Related Entries instructions say what happens with none selected, following the global toggle.

## [0.11.1] - 2026-12-10

### Added
 - Project edit page shows the current "Related Projects" global defaults next to Related Title (also as its placeholder) and Related Background Colour, e.g. "Globals: **Related Projects**". Done in `app/Providers/AppServiceProvider.php` with an `EntryBlueprintFound` listener, CP only.

### Changed
 - Hide scrollbar in all elements


## [0.11.0] - 2026-12-10

### Added
 - "Related Projects" global set (`resources/blueprints/globals/related_projects.yaml`) with the block's default Title ("Related Projects") and Background Colour (blue). Create the set once in the CP: Globals > Create Global Set, handle `related_projects`.
 - Per-project Title and Background Colour for the block (`related_title`, `related_background_colour`), new "Related Projects" section at the bottom of the Project's Main tab. Empty fields fall back to the global set, then to "Related Projects" on blue.

### Changed
 - Related Projects block redesigned: coloured background, centred title and up to 3 cards (image, title, location and architect for projects; title and date for news). New partials `projects/_related`, `_related_section` and `_related_card`.
 - Project "Related Entry" field (`bottom_entry`) now takes up to 3 projects or news entries and moved from the Sidebar to the Main tab. Existing single values keep working, no content migration needed.
 - With no related entries selected, the block shows the 3 previous projects instead of 1.

## [0.10.2] - 2026-11-25

### Updated
 - Show Related Content block in Projects
 - Hide scrollbar

## [0.10.1] - 2026-11-25

### Added
 - New `.md` files in `docs/`

## [0.10.0] - 2026-11-25

### Added

- Constructure "Indicative Sizing" tool (the client's installable web app) hosted as static files at `/sizing/` (`statamic/public/sizing/`). Its service worker is scoped to `/sizing/` only, so it does not affect the rest of the site.
- `.gitignore` now tracks `statamic/public/sizing/`.
- Route redirecting `/sizing` and `/sizing/` to `/sizing/index.html`, for servers that don't serve a folder's `index.html` (e.g. the local Caddy setup).

## [0.9.0] - 2026-11-25

### Added

- Projects filters (Sectors and Expertise) now work client-side with Alpine: all projects are loaded once and the filters show/hide them without a server request. Terms in the same taxonomy are combined with OR, and the two taxonomies with AND.
- The selected filters are kept in the URL (e.g. `/projects?sectors=residential`), so going back from a project keeps them.
- A "no results" message shows when no project matches the filters.

### Removed

- Livewire `ShowProjects` component and its view (`livewire/projects/show-projects`), replaced by `projects/_listing`.

## [0.8.5] - 2026-11-25

### Fixed

- Taxonomy titles in the projects filter list and footer now come from the taxonomy config instead of the handle (e.g. "Expertises" is now "Expertise")

## [0.8.4] - 2026-08-06

### Fixed

- [Constructure Footer – Practice page](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1217146292057023)
- 

## [0.8.3] - 2026-08-01

### Updated

- Mobile: Lottie animations


## [0.8.2] - 2026-08-01

### Updated

- [Constructure Mobile – Project Images](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1216652981615531)



## [0.8.1] - 2026-08-01

### Updated

- [Constructure Mobile – Menu](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1216652981615529)


## [0.8.0] - 2026-08-01

### Added

- Mobile version


## [0.7.1] - 2026-08-01

### Updated

- Dependabots alerts: Files renamed to remove them from repository
  - statamic/composer.json --> statamic/composer.json.orig
  - statamic/package.json --> statamic/package.json.orig

## [0.7.0] - 2026-08-01

### Added

- Mobile version


## [0.6.8] - 2026-06-19

### Updated

- [Project Captions](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1215797400829041) - Remove Architect reference

## [0.6.7] - 2026-06-17

### Updated

- [Team Listing](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1215750729569867) - Team field updated from textfield to textarea




## [0.6.6] - 2026-05-14

### Updated

- [Project Details](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1214525808850910) - Extra comma


## [0.6.5] - 2026-05-09

### Updated

- [Project Details](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1214525808850910)


## [0.6.4] - 2026-04-23

### Updated

- [Submenu - Tools for Architects](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1214174918972134)


## [0.6.3] - 2026-04-08

### Fixed

- [Project Page: Grid](https://app.asana.com/1/355454733208534/project/1205622176938607/task/1213969238465128)


### Added

 - Compiled files

## [0.6.2] - 2026-03-27

### Added

- Imagick to Docker PHP image

## [0.6.1] - 2026-03-27

### Updated

- Statamic and add-ons

## [0.6.0] - 2026-03-26

### Added

- First push to new repository
- Removed example files

## [0.5.3] - 2024-09-27

### Fixed

- Glide issues

## [0.5.2] - 2024-09-27

### Fixed

- [Project Text Alignment](https://app.asana.com/0/1208406730513176/1208406730513182) Fix text alignment in projects

- [Compilation Error](https://app.asana.com/0/1208406730513176/1208406730513186) Syntax error in styles defined in tailwind.config

## [0.5.1] - 2024-09-23

### Updated

Laravel updated to `11.24`

Livewire updated to `3.5.8`


## [0.5.0] - 2024-09-23

### Updated

Statamic updated to `5.25`