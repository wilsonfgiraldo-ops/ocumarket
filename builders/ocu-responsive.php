<?php
if(!defined('ABSPATH')) exit;

/**
 * Make Elementor container columns responsive WITHOUT changing desktop layout.
 * For every element whose settings have a percentage 'width', add:
 *   - width_tablet = 100%  (unless already set)
 *   - width_mobile = 100%  (unless already set)
 *   - _flex_size stays; ensure flex_shrink/grow don't force overflow on small screens
 * Also ensure any flex row with fixed-width children wraps on tablet/mobile.
 * Returns counts; does NOT touch anything else.
 */
function ocu_make_responsive(&$el, &$stats){
  if(is_array($el)){
    if(isset($el['elType'])){
      $s = isset($el['settings']) && is_array($el['settings']) ? $el['settings'] : array();
      // 1) Column width -> add responsive 100%
      if(isset($s['width']) && is_array($s['width']) && isset($s['width']['unit']) && $s['width']['unit']==='%'){
        $pct = isset($s['width']['size']) ? floatval($s['width']['size']) : 100;
        // Only stack if it's actually a sub-full column (< 90%). Full-width stays full.
        if($pct < 90){
          if(!isset($s['width_tablet'])){ $s['width_tablet']=array('unit'=>'%','size'=>100); $stats['tablet']++; }
          if(!isset($s['width_mobile'])){ $s['width_mobile']=array('unit'=>'%','size'=>100); $stats['mobile']++; }
          // when stacking, let it grow to fill and never overflow
          if(!isset($s['flex_shrink'])){ $s['flex_shrink']=1; }
        }
      }
      // 2) Flex row containers: ensure they wrap on tablet/mobile so children can stack
      if($el['elType']==='container' && isset($s['flex_direction']) && $s['flex_direction']==='row'){
        if(!isset($s['flex_wrap_tablet'])){ $s['flex_wrap_tablet']='wrap'; $stats['wrap_tablet']++; }
        if(!isset($s['flex_wrap_mobile'])){ $s['flex_wrap_mobile']='wrap'; $stats['wrap_mobile']++; }
      }
      $el['settings']=$s;
    }
    // recurse into children
    if(isset($el['elements']) && is_array($el['elements'])){
      foreach($el['elements'] as &$child){ ocu_make_responsive($child,$stats); }
      unset($child);
    }
  }
}

function ocu_responsive_page($id){
  $data=get_post_meta($id,'_elementor_data',true);
  if(!$data) return array('id'=>$id,'skip'=>'no data');
  $decoded=json_decode($data,true);
  if(!is_array($decoded)) return array('id'=>$id,'skip'=>'bad json');
  $stats=array('tablet'=>0,'mobile'=>0,'wrap_tablet'=>0,'wrap_mobile'=>0);
  foreach($decoded as &$top){ ocu_make_responsive($top,$stats); }
  unset($top);
  update_post_meta($id,'_elementor_data', wp_slash(wp_json_encode($decoded)));
  if(class_exists('Elementor\\Plugin')){ $c=\Elementor\Core\Files\CSS\Post::create($id); $c->update(); }
  return array('id'=>$id,'stats'=>$stats);
}

return 'ocu-responsive lib loaded';
