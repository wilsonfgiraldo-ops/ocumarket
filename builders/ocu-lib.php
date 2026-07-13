<?php
if(!defined('ABSPATH')) exit;

function ocu_uid(){ return substr(md5(uniqid('',true)),0,7); }

function ocu_clear_elementor_cache(){
  if(class_exists('Elementor\Plugin')){
    try{ \Elementor\Plugin::$instance->files_manager->clear_cache(); }catch(\Throwable $e){}
  }
}

function ocu_upload_svg($filename,$svg){
  $up = wp_upload_dir();
  $dir = $up['basedir'].'/ocumarket-svg';
  if(!file_exists($dir)) wp_mkdir_p($dir);
  $path = $dir.'/'.$filename;
  file_put_contents($path,$svg);
  $url = $up['baseurl'].'/ocumarket-svg/'.$filename;
  $slug = sanitize_title(preg_replace('/\.svg$/','',$filename));
  $existing = get_posts(array('post_type'=>'attachment','name'=>$slug,'numberposts'=>1,'post_status'=>'inherit'));
  if($existing){ return array('id'=>$existing[0]->ID,'url'=>wp_get_attachment_url($existing[0]->ID)); }
  $attachment = array('guid'=>$url,'post_mime_type'=>'image/svg+xml','post_title'=>$slug,'post_status'=>'inherit');
  $id = wp_insert_attachment($attachment,$path);
  require_once(ABSPATH.'wp-admin/includes/image.php');
  wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id,$path));
  return array('id'=>$id,'url'=>$url);
}

function ocu_container($settings,$elements=array()){
  return array('id'=>ocu_uid(),'elType'=>'container','settings'=>$settings,'elements'=>$elements,'isInner'=>false);
}
function ocu_inner($settings,$elements=array()){
  $c=ocu_container($settings,$elements); $c['isInner']=true; return $c;
}
function ocu_widget($type,$settings){
  return array('id'=>ocu_uid(),'elType'=>'widget','widgetType'=>$type,'settings'=>$settings,'elements'=>array());
}
function ocu_heading($text,$tag='h2',$extra=array()){
  return ocu_widget('heading', array_merge(array('title'=>$text,'header_size'=>$tag),$extra));
}
function ocu_text($html,$extra=array()){
  return ocu_widget('text-editor', array_merge(array('editor'=>'<p>'.$html.'</p>'),$extra));
}
function ocu_button($text,$url,$extra=array()){
  return ocu_widget('button', array_merge(array('text'=>$text,'link'=>array('url'=>$url,'is_external'=>'','nofollow'=>'')),$extra));
}
function ocu_svg_icon($svg,$extra=array()){
  return ocu_widget('icon', array_merge(array('selected_icon'=>array('value'=>array('id'=>$svg['id'],'url'=>$svg['url']),'library'=>'svg'),'view'=>'default'),$extra));
}
function ocu_image($img,$extra=array()){
  return ocu_widget('image', array_merge(array('image'=>array('id'=>$img['id'],'url'=>$img['url'])),$extra));
}
function ocu_iconbox($svg,$title,$desc,$extra=array()){
  return ocu_widget('icon-box', array_merge(array('selected_icon'=>array('value'=>array('id'=>$svg['id'],'url'=>$svg['url']),'library'=>'svg'),'title_text'=>$title,'description_text'=>$desc,'title_size'=>'h3'),$extra));
}
function ocu_spacer($px){ return ocu_widget('spacer',array('space'=>array('unit'=>'px','size'=>$px))); }

function ocu_save_elementor($post_id,$elements){
  update_post_meta($post_id,'_elementor_edit_mode','builder');
  update_post_meta($post_id,'_elementor_template_type','wp-page');
  update_post_meta($post_id,'_elementor_version','3.30.0');
  $json = wp_json_encode($elements);
  update_post_meta($post_id,'_elementor_data', wp_slash($json));
  ocu_clear_elementor_cache();
}

return 'ocu-lib loaded';
