<?php
if(!function_exists('pll_set_post_language')){throw new RuntimeException('Configure and activate Polylang first');}
$data=json_decode(file_get_contents(__DIR__.'/globalbridge/content.json'),true);
foreach(array_keys($data) as $lang)if(!in_array($lang,pll_languages_list(),true))throw new RuntimeException('Missing language: '.$lang);
for($i=8;$i<=10;$i++){
 $ids=[];foreach($data as $lang=>$t){$slug='sample-programme-'.$i.'-'.$lang;$existing=get_page_by_path($slug,OBJECT,'programme');$id=$existing?$existing->ID:wp_insert_post(['post_type'=>'programme','post_status'=>'publish','post_name'=>$slug,'post_title'=>$t[$i],'post_content'=>$t[1]],true);if(is_wp_error($id))throw new RuntimeException($id->get_error_message());pll_set_post_language($id,$lang);$ids[$lang]=$id;}pll_save_post_translations($ids);
}
