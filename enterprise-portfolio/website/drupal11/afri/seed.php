<?php
use Drupal\language\Entity\ConfigurableLanguage;
use Drupal\node\Entity\NodeType;
use Drupal\node\Entity\Node;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
\Drupal::service('module_installer')->install(['language','content_translation','locale','config_translation','knowedge_afri']);
foreach(['fr','pt','ar'] as $id) if(!ConfigurableLanguage::load($id)) ConfigurableLanguage::createFromLangcode($id)->save();
if(!NodeType::load('research')) NodeType::create(['type'=>'research','name'=>'Research publication'])->save();
if(!FieldStorageConfig::loadByName('node','body')) FieldStorageConfig::create(['field_name'=>'body','entity_type'=>'node','type'=>'text_with_summary'])->save();
if(!FieldConfig::loadByName('node','research','body')) FieldConfig::create(['field_name'=>'body','entity_type'=>'node','bundle'=>'research','label'=>'Summary','translatable'=>true])->save();
\Drupal::service('content_translation.manager')->setEnabled('node','research',true);
\Drupal::service('entity_display.repository')->getFormDisplay('node','research','default')->setComponent('body',['type'=>'text_textarea_with_summary'])->save();
\Drupal::service('entity_display.repository')->getViewDisplay('node','research','default')->setComponent('body',['type'=>'text_default'])->save();
$data=json_decode(file_get_contents(__DIR__.'/modules/knowedge_afri/assets/content.json'),true);
for($i=8;$i<=10;$i++) {
 $found=\Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['type'=>'research','title'=>$data['en'][$i]]);if($found)continue;
 $node=Node::create(['type'=>'research','title'=>$data['en'][$i],'langcode'=>'en','status'=>1,'body'=>['value'=>$data['en'][1],'format'=>'plain_text']]);
 foreach(['fr','pt','ar'] as $lang) $node->addTranslation($lang,['title'=>$data[$lang][$i],'status'=>1,'body'=>['value'=>$data[$lang][1],'format'=>'plain_text']]);
 $node->save();
}
\Drupal::configFactory()->getEditable('system.site')->set('name','AfriScholar')->set('page.front','/research-portal')->save();
\Drupal::service('router.builder')->rebuild();
echo "Seeded translated content and configured front page.\n";
