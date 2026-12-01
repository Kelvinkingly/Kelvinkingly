<?php
namespace Drupal\knowedge_civic\Controller;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;
final class Portal extends ControllerBase {
 public function view(): Response {
  $path=\Drupal::service('extension.list.module')->getPath('knowedge_civic');
  $data=json_decode(file_get_contents($path.'/assets/content.json'),true,512,JSON_THROW_ON_ERROR);
  foreach($data as &$labels) {for($index=8;$index<=10;$index++) {$labels[$index]='';}} unset($labels);
  $storage=$this->entityTypeManager()->getStorage('node');
  $ids=$storage->getQuery()->condition('type','service')->condition('status',1)->accessCheck(true)->sort('nid')->range(0,3)->execute();
  $i=8; foreach($storage->loadMultiple($ids) as $node) {
   foreach(array_keys($data) as $lang) {if($node->hasTranslation($lang)) {$translation=$node->getTranslation($lang); if($translation->access('view') && $translation->isPublished()) {$data[$lang][$i]=$translation->label();}}}
   $i++;
  }
  $html=file_get_contents($path.'/assets/index.html');
  $html=str_replace('<head>','<head><base href="'.base_path().$path.'/assets/">',$html);
  // Keep native homepage links within the Drupal subdirectory.
  $portal=base_path().'service-portal';
  $html=str_replace('href="index.html"','href="'.$portal.'"',$html);
  $html=str_replace('href="?lang=','href="'.$portal.'?lang=',$html);
  $html=str_replace('href="../../','href="https://portfolio-knowedge.infinityfree.io/',$html);
  $json=json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
  $html=str_replace('<script src="content-data.js"></script>','<script>window.CATALOGUE='.$json.';</script>',$html);
  return new Response($html,200,['Content-Type'=>'text/html; charset=UTF-8','Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff']);
 }
}
