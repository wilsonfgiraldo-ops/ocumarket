<?php
if(!defined('ABSPATH')) exit;

// Fix broken unicode sequences (u00ed -> i-acute, etc.) in elementor data.
// The pattern 'u00XX' (missing backslash) must become the real UTF-8 char.
function ocu_fix_unicode($str){
  return preg_replace_callback('/u([0-9a-fA-F]{4})/', function($m){
    $code = hexdec($m[1]);
    // Only convert Latin-1 supplement + common punctuation range we actually use (00A0-00FF, 2010-2039)
    // Guard: don't touch legit words that happen to contain 'uXXXX' - but our data only has these as broken escapes.
    if($code >= 0x00A0 && $code <= 0x024F){ return mb_convert_encoding('&#'.$code.';','UTF-8','HTML-ENTITIES'); }
    if($code >= 0x2010 && $code <= 0x203A){ return mb_convert_encoding('&#'.$code.';','UTF-8','HTML-ENTITIES'); }
    return $m[0]; // leave anything else untouched
  }, $str);
}

$ids = array(52,53,54,55,56,57,58,97,64,65);
$report = array();
foreach($ids as $id){
  $data = get_post_meta($id,'_elementor_data',true);
  if(!$data){ $report[$id]='no data'; continue; }
  $before = preg_match_all('/u00[0-9a-f]{2}/i',$data,$mm);
  if($before===0){ $report[$id]='clean (0)'; continue; }
  $fixed = ocu_fix_unicode($data);
  $after = preg_match_all('/u00[0-9a-f]{2}/i',$fixed,$m2);
  // Save back (data is stored slashed in meta; update_post_meta will slash again, so unslash first)
  update_post_meta($id,'_elementor_data', wp_slash($fixed));
  $report[$id] = array('before'=>$before,'after'=>$after);
}
// Regenerate CSS after
if(class_exists('Elementor\\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); }
return $report;
