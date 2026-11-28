# Handoff: Saad Hashmani WordPress Theme

Written 2026-11-28 to move this work from a personal Claude Code account to a Claude Code **Team** account.
Previous cloud session: "Saad Hashmani WP Theme" (`session_01RTeRb4qAgMfoMe2cFFK6JW`, started 2026-09-28).

---

## 1. The project in one paragraph

A custom **WordPress classic theme** for **saadhashmani.com**: a dark, cinematic one-page portfolio. Seven sections (Hero, The Record/Journey, Ventures, The Playbook, The Podcast, The Receipts/testimonials, Contact) sit over **one looping background video**. The visitor steps through the sections one at a time (scroll, swipe, keys, menu, round scroll button), and each step plays a video transition. The theme also has:
- a ventures carousel, a playbook wheel, a 3D podcast ring, testimonial columns and a chat-style contact form;
- an optional GSAP motion layer;
- a full admin panel (every word and image editable);
- a demo-media importer;
- a 404 page.

The owner uploads the theme **manually as a zip** (WP Pusher and Novamira were abandoned).

| | |
|---|---|
| Live site | https://saadhashmani.com (the theme now runs here) |
| Old staging site | https://ghostwhite-alligator-628471.hostingersite.com (Hostinger) |
| Host | Hostinger, with the LiteSpeed Cache and **Solid Security** plugins |
| Current version | **3.2.0** (merged to `master`) |
| Theme folder name on the server | `saadhashmani-theme-master` (zips must use this prefix) |

---

## 2. Repositories

| Repo | Role | Default branch | State |
|---|---|---|---|
| `AbdulHannanGit/saadhashmani-theme` | **The theme (main work)** | `master` | 3.2.0, everything merged (last PR #8) |
| `AbdulHannanGit/saadhashmani-demo-media` | Demo images and videos plus `manifest.json` read by the theme's Demo Media Importer (52 MB, no Git LFS) | `main` | Up to date (PR #2 merged: re-encoded videos) |
| `AbdulHannanGit/claude` | Session scratch repo (this handoff file); no code | `main` | `HANDOFF.md` only |

Working branch used in all three: `claude/brave-dirac-iqodte`. Every theme PR from it has been merged. For new work, **restart the branch from the latest `master`** (or use a new branch name). Don't stack commits on merged history.

### Theme PR history (all merged)
| PR | Version | What |
|---|---|---|
| #1–#4 | 3.0–3.1.0 | WordPress conversion of the clone build, smoothness, preloader |
| #5 | 3.1.1–3.1.4 | Mobile `svh` layout fixes, playbook text direction, mobile arrow tuck, per-topic "Show on mobile", PageSpeed fixes (CLS, render-blocking, srcset, aria) |
| #6 | 3.1.5 | Testimonial cards toggle; contact form forwards to CF7 or Fluent Forms; reCAPTCHA v3; honeypot; rate limit |
| #7 | 3.1.6–3.1.7 | YouTube error 153 fix (referrerpolicy plus origin), menu CTA scrolls to the form, attachment label colour |
| #8 | 3.2.0 | Designed `404.php` over the hero still, `css/404.css`, `noindex`, `/#contact` deep link |

---

## 3. Theme architecture (what a new agent must know)

### Files
```
style.css            Version header + base CSS (inlined on the front page)
functions.php        SH_VERSION constant, includes inc/*
front-page.php       renders template-parts/* in order
404.php              not-found page (hero still, back home, /#contact)
index.php            fallback for posts/archives
css/mobile.css       ≤768px rules (selects elements by their inline style text!)
css/404.css          404 only
css/admin.css
js/app.js (+app.min.js)          page engine (sections, video, carousels, wheel, ring, chat form)
js/gsap-motion.js (+min)         optional GSAP layer
js/admin.js (+min)
inc/defaults.php     all default settings
inc/helpers.php      sh_get/sh_settings/sh_img/sh_srcset/sh_width_at/sh_view_data/sh_js_data/sh_social_links/sh_pb_on_mobile
inc/enqueue.php      inline CSS on front page, async fonts, dequeues CF7/reCAPTCHA on front page, 404.css on 404
inc/contact.php      AJAX contact pipeline (CF7 / Fluent Forms / theme-only), reCAPTCHA v3, honeypot, rate limit, attachments
inc/seo.php          title/meta/OG/JSON-LD (off when an SEO plugin is active), noindex on 404
inc/tab-*.php        admin tabs (Options, Sections, Contact, JSON)
inc/demo-import.php  Demo Media Importer (reads demo-media manifest.json)
inc/migrate.php      2.x → 3.x settings migration
template-parts/*.php one file per section + header/overlays
```

### Conventions and gotchas
- **All settings live in one option, `sh_settings`.** Use `sh_get('group.key')`. Defaults in `inc/defaults.php` drive sanitising: `sh_sanitize_value` goes by each default value's type.
- **Templates receive the full view-data array as `$args`.** Section data sits under its own key, e.g. `$v['receipts']['show_cards']`, not `$v['show_cards']`; that exact mistake caused a bug once.
- Admin field helpers: `sh_field_check` (hidden 0 + checkbox 1), `sh_field_select`, `sh_field_text`.
- **Inline styles are load-bearing.** Markup keeps the design build's inline styles in `property: value;` form, and `css/mobile.css` and `gsap-motion.js` select elements by that style text. Edit those strings carefully.
- **Viewport units.** Use `calc(N*var(--vh,1vh))`, never raw `vh`. `--vh` is `1svh` where supported, which fixes Chrome Android's address bar.
- **After any JS edit, rebuild the minified file.** The site loads `*.min.js`:
  `npx terser js/app.js -c -m --comments '/^!/' -o js/app.min.js` (same for gsap-motion and admin).
- **Version bump:** change the version in 3 places: `style.css` header, `SH_VERSION` in `functions.php`, and `README.md` ("Version x.y.z").
- **Release zip** (what the owner uploads):
  `git archive --format=zip --prefix=saadhashmani-theme-master/ -o saadhashmani-theme-master-X.Y.Z.zip HEAD`

### Contact form pipeline (3.1.5+)
The theme's chat UI posts to `admin-ajax.php` (`sh_contact_submit`). The checks run in this order:
1. nonce (logged-in users only)
2. honeypot (`website`)
3. validation and type whitelist
4. rate limit (5 per 10 min per IP, filter `sh_contact_rate_limit`)
5. reCAPTCHA v3 (score, action `contact`, hostname)
6. dispatch

reCAPTCHA **fails closed**; the `sh_recaptcha_fail_open` filter can change that.

Dispatch targets, set in admin under "Send to":
- **CF7:** `wpcf7_contact_form($id)->submit()`. The plugin's own reCAPTCHA check is skipped because the theme already verified it.
- **Fluent Forms:** `SubmissionHandlerService::handleSubmission`, with an in-process AJAX fallback.
- **Theme only:** email, plus the theme's own table `wp_sh_submissions`.

Attachments:
- They're saved to `uploads/sh-submissions/` with random names, a `.htaccess` and an `index.php`. They are **not** added to the Media Library.
- CF7 `[file]` uploads go to CF7's temporary folder and only reach the email.
- CF7 keeps no database copy by itself. Recommend **Flamingo** for that.

reCAPTCHA keys come from the theme's settings or are reused from the selected plugin (CF7 `WPCF7::get_option('recaptcha')`; FF `_fluentform_reCaptcha_details`, v3 invisible). The script lazy-loads on the first interaction with the form.

### Performance work already done
- Front-page CSS is inlined (cached in a transient).
- Font stylesheet loads async (`media=print` onload) with a noscript fallback.
- CF7 and reCAPTCHA scripts are dequeued on the front page.
- Responsive images via `sh_srcset()`.
- CLS fixes: fixed letter cells in the preloader; name hidden until fonts are ready; scroll arrow moves by transform.
- Background videos are re-encoded with keyframes at clip boundaries.
- Work for hidden sections is skipped each frame.
- Mobile-first preloader, background warm-up, `fetchpriority` on the hero still.

### Embeds
YouTube and Instagram iframes use `referrerpolicy="strict-origin-when-cross-origin"`. YouTube URLs are built by `ytEmbed()` with `origin` and `playsinline`; this fixed **YouTube error 153**. If 153 comes back, look for a `Referrer-Policy: no-referrer` header from Solid Security, LiteSpeed or `.htaccess`.

---

## 4. Local test setup (rebuild it in the new session)

The old session tested on local WordPress plus SQLite, served by the PHP built-in server, with Playwright and Lighthouse. That container is gone, so recreate it:

```bash
# PHP 8.x + php-sqlite3 are needed; Chromium is pre-installed for Playwright at /opt/pw-browsers
mkdir -p ~/wp && cd ~/wp
curl -sO https://wordpress.org/latest.tar.gz && tar xzf latest.tar.gz
curl -sLO https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
# SQLite: install the "sqlite-database-integration" plugin into wp-content/plugins and copy its db.copy to wp-content/db.php
ln -s /home/user/saadhashmani-theme wordpress/wp-content/themes/saadhashmani-theme
cd wordpress && PHP_CLI_SERVER_WORKERS=4 nohup php -S localhost:8099 >/dev/null 2>&1 &
php ../wp-cli.phar --allow-root core install --url=http://localhost:8099 --title="Saad Hashmani" --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
php ../wp-cli.phar --allow-root theme activate saadhashmani-theme
# then run Saad Hashmani > Theme Options > Demo Media Importer (or wp eval the importer)
```

- With plain permalinks, test the 404 page at `/?p=999999`.
- The "Zodiak" and "General Sans" fonts may be blocked; stand-ins are young-serif and dm-sans (from npm `@fontsource`).
- The old environment's proxy blocked wordpress.org, google.com, youtube.com, pagespeed.web.dev and the live site. The **"Cloud" environment now has unrestricted network**, so these may work. PageSpeed API quota was exhausted before; the owner can save the PSI report as `.mht` and upload it.

---

## 5. Cloud environment of the old session

| | |
|---|---|
| Environment | **"Cloud"** (personal), network **unrestricted** |
| Other env | "Default" |
| Env variable **names** (values are secret, re-enter them yourself) | `ACCORDO_KEY`, `OPENROUTER_API_KEY` (not used by this project) |
| Attached repos | `AbdulHannanGit/claude`, `AbdulHannanGit/saadhashmani-theme`, `AbdulHannanGit/saadhashmani-demo-media` |
| Model / mode | Opus-class model, effort medium, permission mode **auto** |

Setup script on the "Cloud" environment (summary; it's not needed for this project):
1. **Markhora kit:** runs `*/plugin/scripts/session-setup.py --search $PWD` if a Markhora kit repo is attached (installs its skills, agents and hooks).
2. **Markhora-AIS-OS hub:** if the `Markhora-AIS-OS` repo is attached, copies its `hub-find`/`hub-run`/`hub-manage` skills, any hub-wrapper skills, and the imported read-only agents into `~/.claude/skills` and `~/.claude/agents`.
3. **Cache Keeper plugin:** `claude plugin marketplace add nateherkai/claude-code-mods && claude plugin install cache-keeper@nateherk-mods`.

**Minimum setup for this project on the Team account:**
- Attach `saadhashmani-theme` and `saadhashmani-demo-media`.
- Network: the default allowlist plus `wordpress.org`, `downloads.wordpress.org`, `raw.githubusercontent.com` and `github.com`; or unrestricted.
- Optional setup script:
  ```bash
  apt-get install -y php-cli php-sqlite3 php-gd php-mbstring php-xml php-curl unzip || true
  npm i -g terser || true
  ```

---

## 6. Skills, plugins, MCP connectors and agents in the old session

None of these are required for the theme itself, which only needs git, PHP, Node and terser. They are listed here so you can mirror the setup.

### Plugins
- **cache-keeper@nateherk-mods** v1.0.0 (marketplace `nateherkai/claude-code-mods`). Gives the skill `cache-keeper:session-handoff`. Configured in `~/.claude/settings.json` (`extraKnownMarketplaces` + `enabledPlugins`).

### Skills used in this project
- `artifact-design`
- `run`
- `code-review`
- `simplify`
- `security-review`

### Other skills available
**Built-in:**
- `session-start-hook`, `update-config`, `keybindings-help`
- `fewer-permission-prompts`, `loop`, `claude-api`
- `init`, `plugin-authoring`, `dataviz`
- `artifact-design`, `artifact-diagramming`, `artifact-capabilities`

**Account-synced (`anthropic-skills:*`):**
- Design: `brand-guidelines`, `brandkit`, `canvas-design`, `design-taste-frontend`, `hallmark`, `redesign-existing-projects`, `ui-ux-pro-max`, `web-artifacts-builder`
- Documents: `docs`, `docx`, `google-workspace`, `pdf`, `pptx`, `xlsx`
- SEO: `seo-audit`, `seo-geo-aeo`
- Other: `import-memory`, `mcp-builder`, `morning`, `skill-creator`, `task-observer`, `deep-research`, `artifact-emulator`, `built-in-browser`, `chrome-browser`, `computer-use`

Account-synced skills follow the **account**. Re-enable them in Team org settings (Skills) if your Team admin allows.

### MCP servers / connectors
| Connector | Used for this project? |
|---|---|
| **GitHub** (`mcp__github__*`) | Yes: PRs and merges (create_pull_request, merge_pull_request) |
| **Claude Code Remote** (sessions, environments, triggers, add_repo) | Yes: session and environment info |
| Claude Docs | No |
| Google Drive | No |
| Canva | No |
| OpenArt (image/video gen) | No |
| OpenSEO (SEO audits, rank tracking, GSC/GA) | No, but useful later for the live site |
| Higgsfield | No (disconnected) |
| Novamira (WordPress MCP/CLI) | Tried; the installer was blocked and it was abandoned. Don't retry the `curl \| sh` installer. |

Connectors are per account. On the Team account, reconnect the ones you want under claude.ai → Settings → Connectors. GitHub needs the Claude GitHub App installed on the `AbdulHannanGit` repos.

### Agents
- Agent types used: `general-purpose`, `Explore`, `Plan` (built-in).
- No custom agents in `~/.claude/agents`. The Markhora hub agents install only if the `Markhora-AIS-OS` repo is attached.

---

## 7. Open items and owner to-dos

**Owner (on the live site):**
1. Upload the **3.2.0** zip if not done yet. Purge the LiteSpeed/Hostinger cache. Test a missing URL to see the 404.
2. Settings → Reading: untick **"Discourage search engines"**.
3. Settings → Permalinks: set **Post name**, then Save.
4. If the site was migrated from the staging domain, replace `hostingersite.com` URLs (Better Search Replace).
5. reCAPTCHA admin: add `saadhashmani.com` to the key's domains.
6. Test YouTube (podcast and review). If error 153 shows, check the response headers for `Referrer-Policy: no-referrer` (Solid Security / LiteSpeed / `.htaccess`).
7. Solid Security: if the form fails, check its firewall and query-string rules and the lockout logs.
8. Send one real contact message through the chosen plugin (CF7 + Flamingo recommended, or Fluent Forms).
9. Video quality: 720p desktop, 480p mobile.
10. Re-run PageSpeed on saadhashmani.com and share the report.
11. Turn on Force HTTPS in hPanel.

**Offered, not yet requested:**
- Save every message to the theme table as a backup when using CF7/FF.
- Login-protected download links for attachments.
- Editable 404 text in Theme Settings.

---

## 8. Owner's working preferences
- Short answers. They often say **"push and merge"** or **"merge"**: open a PR, merge it, and send the release zip with the `saadhashmani-theme-master/` prefix.
- Develop on a `claude/...` branch. Never push straight to `master`. Don't open PRs unless asked (they usually ask).
- Test on a phone (Pixel 8, Chrome) and desktop. Mobile issues are usually caused by the address bar: use `--vh`.
- Keep the owner's email private: never send it to any service.
- No model names in commits or PRs.

---

## 9. Prompt for the new session (Team account)

Attach `AbdulHannanGit/saadhashmani-theme` and `AbdulHannanGit/saadhashmani-demo-media` (plus `AbdulHannanGit/claude` if you want this file), then paste:

```
You are continuing work on the Saad Hashmani WordPress theme (live at saadhashmani.com).
Before doing anything, read HANDOFF.md from AbdulHannanGit/claude, branch claude/brave-dirac-iqodte (a copy is at docs/HANDOFF.md on the same branch of AbdulHannanGit/saadhashmani-theme; fetch that branch if it isn't merged). It covers the architecture, conventions, release process, test setup and open items.

Key rules:
- Theme repo: AbdulHannanGit/saadhashmani-theme (default branch master, currently v3.2.0). Demo media repo: AbdulHannanGit/saadhashmani-demo-media (main).
- Work on a fresh claude/* branch from the latest master. Never push to master directly.
- After any JS change, rebuild the .min.js with terser. Bump the version in style.css, functions.php (SH_VERSION) and README.md.
- When I say "merge" or "push and merge": open a PR, merge it, then build the release zip with
  git archive --format=zip --prefix=saadhashmani-theme-master/ -o saadhashmani-theme-master-X.Y.Z.zip HEAD
  and send it to me. I upload the theme manually.
- Use calc(N*var(--vh,1vh)), not raw vh. Template data lives under section keys ($v['receipts'][...]). Inline style strings are selectors for mobile.css and gsap-motion.js.
- Test changes on a local WordPress (section 4 of the handoff) with Playwright at desktop and 412px mobile widths before pushing.

First: confirm you can read both repos. Then give me a 5-line status summary and the open to-do list from the handoff, and wait for my next request.
```
