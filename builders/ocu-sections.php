<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';

// Palette constants
if(!defined('OCU_GREEN')){
  define('OCU_GREEN','#90A427'); define('OCU_GREEN_D','#74841E'); define('OCU_LIME','#C9D137');
  define('OCU_AMBER','#FDB92E'); define('OCU_GOLD','#BD8A13'); define('OCU_DARK','#3C3C3B');
  define('OCU_SURFACE','#F4F5F0'); define('OCU_BORDER','#E3E5DA'); define('OCU_MUTED','#6B6C68');
}

function ocu_ic($k){ $m=get_option('ocu_icon_map'); return isset($m[$k])?$m[$k]:$m['plus']; }
function ocu_pl($slug){ $m=get_option('ocu_page_map'); return isset($m[$slug])?get_permalink($m[$slug]):'#'; }

// Eyebrow (small label). $inverse => white text
function ocu_eyebrow($text,$inverse=false){
  return ocu_widget('heading', array('title'=>$text,'header_size'=>'div',
    'title_color'=>$inverse?'rgba(255,255,255,0.85)':OCU_GREEN,
    'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700',
    'typography_font_size'=>array('unit'=>'px','size'=>13),'typography_letter_spacing'=>array('unit'=>'px','size'=>1.5),
    'typography_text_transform'=>'uppercase',
    '_margin'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'6','left'=>'0','isLinked'=>false)));
}
function ocu_h($text,$tag='h2',$inverse=false,$size=null){
  $s=array('title'=>$text,'header_size'=>$tag,'title_color'=>$inverse?'#FFFFFF':OCU_DARK,
    'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>($tag=='h1'?'900':'800'),
    'typography_line_height'=>array('unit'=>'em','size'=>1.12));
  if($size)$s['typography_font_size']=array('unit'=>'px','size'=>$size);
  return ocu_widget('heading',$s);
}
function ocu_lead($text,$inverse=false){
  return ocu_widget('text-editor', array('editor'=>'<p>'.$text.'</p>',
    'text_color'=>$inverse?'rgba(255,255,255,0.85)':OCU_MUTED,
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'400',
    'typography_font_size'=>array('unit'=>'px','size'=>18),'typography_line_height'=>array('unit'=>'em','size'=>1.6)));
}
function ocu_body($text,$inverse=false){
  return ocu_widget('text-editor', array('editor'=>'<p>'.$text.'</p>',
    'text_color'=>$inverse?'rgba(255,255,255,0.8)':OCU_MUTED,
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>16),'typography_line_height'=>array('unit'=>'em','size'=>1.6)));
}
// Primary button
function ocu_btn_primary($text,$url,$icon='arrow-right'){
  $s=array('text'=>$text,'link'=>array('url'=>$url,'is_external'=>'','nofollow'=>''),
    'background_color'=>OCU_GREEN,'button_text_color'=>'#FFFFFF','hover_color'=>'#FFFFFF','button_background_hover_color'=>OCU_GREEN_D,
    'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
    'text_padding'=>array('unit'=>'px','top'=>'14','right'=>'26','bottom'=>'14','left'=>'26','isLinked'=>false),
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>15));
  if($icon){ $ic=ocu_ic($icon); $s['selected_icon']=array('value'=>array('id'=>$ic['id'],'url'=>$ic['url']),'library'=>'svg'); $s['icon_align']='right'; }
  return ocu_widget('button',$s);
}
function ocu_btn_outline($text,$url){
  return ocu_widget('button', array('text'=>$text,'link'=>array('url'=>$url,'is_external'=>'','nofollow'=>''),
    'background_color'=>'rgba(0,0,0,0)','button_text_color'=>OCU_DARK,
    'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'2','right'=>'2','bottom'=>'2','left'=>'2','isLinked'=>true),'border_color'=>OCU_BORDER,
    'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
    'text_padding'=>array('unit'=>'px','top'=>'12','right'=>'24','bottom'=>'12','left'=>'24','isLinked'=>false),
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>15)));
}
function ocu_btn_accent($text,$url){
  return ocu_widget('button', array('text'=>$text,'link'=>array('url'=>$url,'is_external'=>'','nofollow'=>''),
    'background_color'=>OCU_AMBER,'button_text_color'=>OCU_DARK,
    'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
    'text_padding'=>array('unit'=>'px','top'=>'14','right'=>'26','bottom'=>'14','left'=>'26','isLinked'=>false),
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>15)));
}
function ocu_btn_ghost_inv($text,$url){
  return ocu_widget('button', array('text'=>$text,'link'=>array('url'=>$url,'is_external'=>'','nofollow'=>''),
    'background_color'=>'rgba(255,255,255,0)','button_text_color'=>'#FFFFFF',
    'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'2','right'=>'2','bottom'=>'2','left'=>'2','isLinked'=>true),'border_color'=>'rgba(255,255,255,0.5)',
    'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
    'text_padding'=>array('unit'=>'px','top'=>'12','right'=>'24','bottom'=>'12','left'=>'24','isLinked'=>false),
    'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600'));
}

// Section wrapper (boxed content). $bg: 'white'|'surface'|'green'|'dark'
function ocu_section($children,$bg='white',$pad=80,$extra=array()){
  $s=array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1200),'flex_direction'=>'column',
    'padding'=>array('unit'=>'px','top'=>(string)$pad,'right'=>'20','bottom'=>(string)$pad,'left'=>'20','isLinked'=>false));
  if($bg=='surface'){ $s['background_background']='classic'; $s['background_color']=OCU_SURFACE; }
  elseif($bg=='green'){ $s['background_background']='classic'; $s['background_color']=OCU_GREEN; }
  elseif($bg=='dark'){ $s['background_background']='classic'; $s['background_color']=OCU_DARK; }
  else { $s['background_background']='classic'; $s['background_color']='#FFFFFF'; }
  $s=array_merge($s,$extra);
  return ocu_container($s,$children);
}
// Centered section head (eyebrow + h2 + optional lead)
function ocu_head_block($eyebrow,$title,$lead=null,$center=false,$inverse=false){
  $kids=array(ocu_eyebrow($eyebrow,$inverse),ocu_h($title,'h2',$inverse));
  if($lead)$kids[]=ocu_lead($lead,$inverse);
  $set=array('content_width'=>'full','flex_direction'=>'column','flex_gap'=>array('unit'=>'px','size'=>8,'column'=>'8','row'=>'8'),
    'max_width'=>array('unit'=>'px','size'=>760),
    '_margin'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'40','left'=>'0','isLinked'=>false));
  if($center){ $set['flex_align_items']='center'; $set['align']='center'; }
  return ocu_inner($set,$kids);
}
// Card container helper
function ocu_card($children,$extra=array()){
  $s=array('content_width'=>'full','flex_direction'=>'column','flex_gap'=>array('unit'=>'px','size'=>10,'column'=>'10','row'=>'10'),
    'background_background'=>'classic','background_color'=>'#FFFFFF',
    'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'border_color'=>OCU_BORDER,
    'border_radius'=>array('unit'=>'px','top'=>'14','right'=>'14','bottom'=>'14','left'=>'14','isLinked'=>true),
    'padding'=>array('unit'=>'px','top'=>'24','right'=>'24','bottom'=>'24','left'=>'24','isLinked'=>true));
  return ocu_inner(array_merge($s,$extra),$children);
}
// Flex row wrapper (responsive columns via width%)
function ocu_row($children,$gap=24,$extra=array()){
  $s=array('content_width'=>'full','flex_direction'=>'row','flex_wrap'=>'wrap','flex_align_items'=>'stretch',
    'flex_gap'=>array('unit'=>'px','size'=>$gap,'column'=>(string)$gap,'row'=>(string)$gap));
  return ocu_inner(array_merge($s,$extra),$children);
}
function ocu_col($children,$pct,$extra=array()){
  $s=array('content_width'=>'full','flex_direction'=>'column','width'=>array('unit'=>'%','size'=>$pct),
    'flex_gap'=>array('unit'=>'px','size'=>12,'column'=>'12','row'=>'12'));
  return ocu_inner(array_merge($s,$extra),$children);
}

return 'ocu-sections loaded';
