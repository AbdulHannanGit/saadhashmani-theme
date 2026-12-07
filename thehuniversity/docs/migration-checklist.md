# Migration checklist: staging to live

1. Back up the live site (files and database) and keep a restore point.
2. Match PHP, WordPress and Elementor / Elementor Pro versions on staging and live.
3. Export Elementor templates and Theme Builder parts (Elementor > Tools > Export Kit) from staging.
4. On live, import the kit into a **draft** state first; do not overwrite live pages.
5. Copy the custom CSS/JS from `elementor-custom/`.
6. Re-upload media and check image sizes and alt text.
7. Check forms, email delivery, analytics and tracking IDs.
8. Keep existing URLs, or add 301 redirects for any that change; check SEO titles and meta.
9. Test mobile and tablet layouts and run PageSpeed.
10. Switch over off-peak, then re-check the site and clear caches.
