# Thehuniversity.com revamp

Workspace for the Thehuniversity.com redesign. It is separate from the Saad Hashmani theme in the repo root, which this folder does not modify.

**Build approach:** build on a temporary Hostinger site with Elementor Pro, then migrate to the live WordPress site once approved.

## Folders

| Folder | Purpose |
|---|---|
| `content/` | Copy, offers, pricing, links and page structure, one Markdown file per page |
| `elementor-custom/` | Custom CSS / JS / PHP snippets pasted into Elementor, Custom CSS or a code-snippets plugin |
| `assets/` | Logos, images and brand files for upload to the Media Library |
| `docs/` | Sitemap, design decisions, migration and deploy checklist |

## Status

- [ ] Paste the current site's content into `content/` (waiting on Saad)
- [ ] Sitemap and page structure (`docs/sitemap.md`)
- [ ] Design tokens: colours, fonts, spacing (`elementor-custom/tokens.css`)
- [ ] Build on the Hostinger staging site
- [ ] Migration to live (`docs/migration-checklist.md`)
