# CODESRIA — A new digital chapter

Fresh, independent Drupal 11 concept by KnowEdge. Not a commissioned CODESRIA website or endorsement. Original design, not a reskin of AfriScholar.

Open `dist/review.html` through a web server for desktop, mobile and WebView previews. Thirteen templates cover home, about, programmes, AFRIAK, calls/list/detail, publications/list/detail, fellows, news, article, events, search and contact. The opportunity detail shares its list template with a record identifier.

Design: forest green, gold accents, white editorial spaces, authentic CODESRIA activity photographs and publication covers, original geometric programme graphics, Manrope/DM Sans and Noto Sans Arabic. Existing CODESRIA logo preserved. All media rights remain with their respective owners; final production use requires the Council's approval and rights confirmation.

## Drupal 11

1. Create a fresh supported Drupal 11 recommended-project with Composer, compatible PHP and a dedicated empty database. Document root: `web/`.
2. Copy `drupal/modules/custom/codesria_concept` into `web/modules/custom/`.
3. Enable **CODESRIA Bespoke Concept** through the authenticated Extend administration page, or `drush en codesria_concept -y` when Drush is installed. It enables declared core dependencies, creates six content types and 22 records, prepares editorial roles and sets the front page. Use a fresh installation, not a production site.
4. Visit `/concept/en/home`. FR/PT/AR routes use the same structure. Edit content and add translations under Drupal administration. Assign roles only to authorised users; installation assigns no user new access.

Six distinct content types: programmes, calls, publications, fellows, news and events. Separate fields cover source/application URLs, deadlines, dates, programme, audience, cohort, bibliographic metadata, country/project/portrait and summaries as applicable. The controller queries published nodes with access checks, escapes JSON data, rejects non-HTTPS source URLs and allowlists image identifiers. No public mutation or installation endpoint exists.

The native application was installed and tested locally with Drupal 11.4.14. CMS edits, unpublishing, translations, script escaping and rejection of unsafe URLs passed; anonymous administration returned 403. The native CMS is live at https://codesria-knowedge.infinityfree.io/concept/en/home (verified 1 December 2026). The authenticated hosted installation has all 22 published records across six content types. A saved programme title change appeared on the live homepage and was restored. Drupal status reports 11.4.14, database updates and entity definitions up to date. Arabic RTL and language switching were verified. The separate static review remains available at https://portfolio-knowedge.infinityfree.io/codesria/review.html?v=3 . JavaScript aggregation is disabled because the hosting aggregate failed to initialise Drupal administration; clearing caches restored batch progress. Remaining hosting hardening includes trusted_host_patterns, update-check connectivity and review of database transaction isolation. Core install.php is denied by the web server; authenticated update.php remains protected. No credentials, database files or settings.php are included.

## Interactions

- Search and filters across the 22-record concept dataset.
- Calls filtered by type, programme, audience and deadline-derived open/closed state.
- Publication records with covers and catalogue discovery.
- Name/cohort fellows directory linking to published official profiles.
- Event .ics downloads, mobile menu, language switch, Arabic RTL.
- Contact form prepares a local email; it does not collect, store or send data.
- Browser sharing/clipboard for publication links when available.

EN/FR/PT/AR interface templates are demonstrated; editorial records retain their original language until translations are supplied. This is not a completed translation project. WebView opens the full-width responsive website. Desktop uses the wide-screen preview and Mobile uses a phone frame. This is a website, not a compiled native app.

## Production scope still required

Discovery, approved branding concepts and applications, photo rights and a 60-photo archive, complete editorial data, migration/301 mapping, translated URL aliases and hreflang, server-side search index, Mailchimp, spam-protected forms, platform skins, privacy-approved analytics, administrator 2FA, tested backups, approved-infrastructure deployment, WCAG/performance/security acceptance tests, training and bilingual handover. No Lighthouse score or WCAG conformance is claimed without an audit.

Unverified ISBNs/DOIs/PDF links and fellows' countries/projects/photos are not fabricated. Existing platforms are linked; no functional rebuild or SSO is claimed. This concept does not replace required team qualifications and client references. A procurement submission still needs separate technical and financial PDFs and XOF pricing.

Brief: https://codesria.org/tor-visual-identity-guidelines-and-redesign-of-the-codesria-website/

Media and sample content: CODESRIA public home page, `/afriak-2026/`, the university ecosystems grant call, published fellowship profiles and selection report. No generated activity photographs or fabricated institutional statistics.
