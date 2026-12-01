<?php

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\language\Entity\ConfigurableLanguage;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\user\Entity\Role;

foreach (['fr', 'pt', 'ar'] as $id) {
  if (!ConfigurableLanguage::load($id)) {
    ConfigurableLanguage::createFromLangcode($id)->save();
  }
}
$groups = [
  'programme' => ['Programmes', 'programmes', ['key','summary','type','url']],
  'call' => ['Calls for applications', 'calls', ['key','summary','type','programme','url','apply','deadline','audience','year','language']],
  'publication' => ['Publications', 'publications', ['key','summary','type','programme','url','year','language','image','authors','subtitle','isbn','doi','pdf']],
  'fellow' => ['Fellows', 'fellows', ['key','cohort','url','country','project','portrait']],
  'news' => ['News', 'news', ['key','summary','date','image','type','url']],
  'event' => ['Events', 'events', ['key','summary','start','end','venue','programme','url']],
];
$dates = ['deadline', 'date', 'start', 'end'];
$long = ['summary', 'project'];
$data = json_decode(file_get_contents(__DIR__ . '/seed.json'), TRUE, 512, JSON_THROW_ON_ERROR);
foreach ($groups as $short => [$label, $collection, $fields]) {
  $bundle = 'c_' . $short;
  if (!NodeType::load($bundle)) {
    NodeType::create(['type' => $bundle, 'name' => $label, 'new_revision' => TRUE])->save();
  }
  foreach ($fields as $name) {
    $field = 'field_c_' . $name;
    if (!FieldStorageConfig::loadByName('node', $field)) {
      $type = in_array($name, $dates) ? 'datetime' : (in_array($name, $long) ? 'string_long' : 'string');
      $settings = $type === 'datetime' ? ['datetime_type' => 'date'] : ($type === 'string' ? ['max_length' => 2048] : []);
      FieldStorageConfig::create(['field_name' => $field, 'entity_type' => 'node', 'type' => $type, 'settings' => $settings])->save();
    }
    if (!FieldConfig::loadByName('node', $bundle, $field)) {
      FieldConfig::create(['field_name' => $field, 'entity_type' => 'node', 'bundle' => $bundle,
        'label' => ucwords(str_replace('_', ' ', $name)),
        'description' => in_array($name, ['url','apply','pdf','portrait']) ? 'Use a verified HTTPS URL. Do not enter scripts or HTML.' : '',
        'translatable' => !in_array($name, ['key','deadline','date','start','end','cohort','year'])])->save();
    }
    $type = in_array($name, $dates) ? 'datetime_default' : (in_array($name, $long) ? 'string_textarea' : 'string_textfield');
    \Drupal::service('entity_display.repository')->getFormDisplay('node', $bundle, 'default')
      ->setComponent($field, ['type' => $type, 'weight' => array_search($name, $fields) + 1])->save();
  }
  \Drupal::service('content_translation.manager')->setEnabled('node', $bundle, TRUE);
  foreach ($data[$collection] as $record) {
    $found = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['type' => $bundle, 'field_c_key' => $record['id']]);
    if ($found) {
      continue;
    }
    $values = ['type' => $bundle, 'title' => $record['title'], 'status' => 1, 'langcode' => 'en'];
    foreach ($fields as $name) {
      $value = $name === 'key' ? $record['id'] : ($record[$name] ?? NULL);
      if ($value !== NULL) {
        $values['field_c_' . $name] = $value;
      }
    }
    Node::create($values)->save();
  }
}
// Roles are available for assignment; installation grants no user new access.
$roles = ['c_editor' => 'CODESRIA editor', 'c_translator' => 'CODESRIA translator', 'c_contributor' => 'Programme contributor'];
foreach ($roles as $id => $label) {
  $role = Role::load($id) ?: Role::create(['id' => $id, 'label' => $label]);
  $role->grantPermission('access content')->grantPermission('access content overview');
  foreach ($groups as $short => $unused) {
    $bundle = 'c_' . $short;
    if ($id === 'c_editor') {
      $role->grantPermission('create ' . $bundle . ' content')->grantPermission('edit any ' . $bundle . ' content')->grantPermission('view ' . $bundle . ' revisions')->grantPermission('revert ' . $bundle . ' revisions');
    }
    elseif ($id === 'c_contributor' && in_array($short, ['news', 'event'])) {
      $role->grantPermission('create ' . $bundle . ' content')->grantPermission('edit own ' . $bundle . ' content');
    }
    elseif ($id === 'c_translator') {
      $role->grantPermission('translate ' . $bundle . ' node');
    }
  }
  $role->save();
}
\Drupal::configFactory()->getEditable('system.site')->set('name', 'CODESRIA · KnowEdge concept')->set('page.front', '/concept/en/home')->save();
