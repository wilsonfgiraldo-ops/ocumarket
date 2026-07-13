<?php
if(!defined('ABSPATH')) exit;

// Fix ONLY broken unicode escapes: 'u00XX' NOT preceded by a backslash.
// Valid JSON escapes '\u00XX' are left untouched (WordPress/JS decode them fine).
function ocu_fix_broken_unicode($str){
  // Match u + 4 hex NOT preceded by a backslash. Use negative lookbehind for backslash.
  return preg_replace_callback('/(?<!\\\\)u([0-9a-fA-F]{4})/', function($m){
    $code = hexdec($m[1]);
    // Only convert the ranges we actually use: Latin-1/Latin-Ext + common punctuation.
    if( ($code >= 0x00A0 && $code <= 0x024F) || ($code >= 0x2010 && $code <= 0x203A) ){
      return mb_convert_encoding('&#'.$code.';','UTF-8','HTML-ENTITIES');
    }
    return $m[0];
  }, $str);
}

$ids = array(52,53,54,55,56,57,58,97,64,65);
$report = array();
foreach($ids as $id){
  $data = get_post_meta($id,'_elementor_data',true);
  if(!$data){ $report[$id]='no data'; continue; }
  // Count broken (no backslash) before
  $total = preg_match_all('/u00[0-9a-f]{2}/i',$data,$mAll);
  $valid = preg_match_all('/\\\\u00[0-9a-f]{2}/i',$data,$mV);
  $broken_before = $total - $valid;
  if($broken_before <= 0){ $report[$id]='clean'; continue; }
  $fixed = ocu_fix_broken_unicode($data);
  // Recount broken after
  $total2 = preg_match_all('/u00[0-9a-f]{2}/i',$fixed,$m2);
  $valid2 = preg_match_all('/\\\\u00[0-9a-f]{2}/i',$fixed,$mV2);
  $broken_after = $total2 - $valid2;
  update_post_meta($id,'_elementor_data', wp_slash($fixed));
  $report[$id] = array('broken_before'=>$broken_before,'broken_after'=>$broken_after);
}
if(class_exists('Elementor\\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); }
return $report;
