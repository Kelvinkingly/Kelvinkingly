# Verification — 1 December 2026

AfriScholar and Civic Atlas were installed as separate local Drupal 11.4.14 applications using PHP 8.4.28 and SQLite. Each public portal returned HTTP 200; each had three published nodes with en/fr/pt/ar translations. Changing a node title was reflected in the portal response. Unpublishing a node removed its title from the response. Anonymous /admin/content returned HTTP 403. Changes made during verification were restored.

The public portfolio is a static deployment. Permanent Drupal CMS hosting is still outstanding and needs a compatible PHP/database server. Settings, database files and administrator credentials are excluded from this release. Composer dependency resolution contacted a blocked Drupal package endpoint after the core code was installed; no contributed module installation is claimed. Composer's generated lockfile is provided for the verified Drupal core runtime.

Desktop browser checks: portfolio rendered; Civic Atlas Arabic RTL switch, catalogue search and details dialog worked. Responsive CSS supplied; no comprehensive mobile, security or WCAG audit claimed.

GlobalBridge WordPress and Meridian Next.js have source and static portfolio views; native hosting remains outstanding. Independent projects do not establish commissioned-client history.
