<?php

namespace Drupal\codesria_concept\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

/** Serves the independent institutional concept from published Drupal records. */
final class Portal extends ControllerBase {
  public function view(string $language = 'en', string $section = 'home'): Response {
    $modulePath = $this->moduleHandler()->getModule('codesria_concept')->getPath();
    $assetBase = base_path() . $modulePath . '/assets/';
    $data = array_fill_keys(['programmes', 'calls', 'publications', 'fellows', 'news', 'events'], []);
    $map = [
      'programme' => 'programmes', 'call' => 'calls', 'publication' => 'publications',
      'fellow' => 'fellows', 'news' => 'news', 'event' => 'events',
    ];
    $fields = [
      'id' => 'field_c_key', 'summary' => 'field_c_summary', 'type' => 'field_c_type',
      'programme' => 'field_c_programme', 'url' => 'field_c_url', 'apply' => 'field_c_apply',
      'deadline' => 'field_c_deadline', 'audience' => 'field_c_audience', 'year' => 'field_c_year',
      'language' => 'field_c_language', 'image' => 'field_c_image', 'authors' => 'field_c_authors',
      'subtitle' => 'field_c_subtitle', 'cohort' => 'field_c_cohort', 'date' => 'field_c_date',
      'start' => 'field_c_start', 'end' => 'field_c_end', 'venue' => 'field_c_venue',
      'isbn' => 'field_c_isbn', 'doi' => 'field_c_doi', 'pdf' => 'field_c_pdf',
      'country' => 'field_c_country', 'project' => 'field_c_project', 'portrait' => 'field_c_portrait',
    ];
    foreach ($map as $bundle => $collection) {
      $ids = $this->entityTypeManager()->getStorage('node')->getQuery()
        ->condition('type', 'c_' . $bundle)->condition('status', 1)
        ->accessCheck(TRUE)->sort('nid')->execute();
      foreach ($this->entityTypeManager()->getStorage('node')->loadMultiple($ids) as $node) {
        if ($node->hasTranslation($language)) {
          $node = $node->getTranslation($language);
        }
        if (!$node->isPublished() || !$node->access('view')) {
          continue;
        }
        $record = ['title' => $node->label()];
        foreach ($fields as $key => $field) {
          if ($node->hasField($field) && !$node->get($field)->isEmpty()) {
            $value = (string) $node->get($field)->value;
            if (in_array($key, ['url', 'apply', 'pdf', 'portrait'], TRUE)) {
              if (!filter_var($value, FILTER_VALIDATE_URL) || strtolower(parse_url($value, PHP_URL_SCHEME) ?? '') !== 'https') {
                continue;
              }
            }
            if ($key === 'image' && !in_array($value, ['mwomboko','pandemics','women','ai','gathering','dialogue','research'], TRUE)) {
              $value = 'research';
            }
            $record[$key] = $value;
          }
        }
        $data[$collection][] = $record;
      }
    }
    $file = $section === 'home' ? 'index' : $section;
    $html = file_get_contents($modulePath . '/assets/' . $file . '.html');
    // Only trusted, bundled files are used as templates. All editable values are
    // JSON encoded here and escaped by the UI before insertion in the document.
    $config = ['language' => $language, 'view' => $section, 'assetBase' => $assetBase,
      'routeBase' => base_path() . 'concept/'];
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
    $script = '<script>window.CODESRIA_CONTENT=' . json_encode($data, $flags)
      . ';window.CODESRIA_CONFIG=' . json_encode($config, $flags) . ';</script>';
    $html = str_replace('<script src="data.js" defer></script>', $script, $html);
    foreach (['app.css', 'app.js?v=20261201-2', 'favicon.svg'] as $asset) {
      $html = str_replace('="' . $asset . '"', '="' . $assetBase . $asset . '"', $html);
    }
    return new Response($html, 200, [
      'Content-Type' => 'text/html; charset=UTF-8',
      'Cache-Control' => 'private, no-store',
      'X-Content-Type-Options' => 'nosniff',
      'Referrer-Policy' => 'strict-origin-when-cross-origin',
      'X-Robots-Tag' => 'noindex, nofollow',
    ]);
  }
}
