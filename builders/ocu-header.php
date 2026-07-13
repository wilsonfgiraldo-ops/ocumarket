<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$brand=get_option('ocu_brand_map'); $icons=get_option('ocu_icon_map'); $map=get_option('ocu_page_map'); $menu_id=get_option('ocu_menu_id');

$GREEN='#90A427'; $DARK='#3C3C3B'; $BORDER='#E3E5DA';

// Logo image -> links home
$logo = ocu_image($brand['lockup'], array(
  'image_size'=>'full',
  'width'=>array('unit'=>'px','size'=>190),
  'link_to'=>'custom','link'=>array('url'=>get_permalink($map['inicio'])),
));

// WP Nav Menu widget (real, renders WP menu)
$nav = ocu_widget('wp-widget-nav_menu', array(
  'wp'=>array('nav_menu'=>$menu_id,'title'=>''),
));

// Account link (icon + text) as button-like
$account = ocu_button('Iniciar sesión', get_permalink($map['mi-cuenta']), array(
  'selected_icon'=>array('value'=>array('id'=>$icons['user']['id'],'url'=>$icons['user']['url']),'library'=>'svg'),
  'icon_align'=>'left',
  'button_type'=>'','background_color'=>'#FFFFFF','button_text_color'=>$DARK,
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'border_color'=>$BORDER,
  'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'text_padding'=>array('unit'=>'px','top'=>'10','right'=>'16','bottom'=>'10','left'=>'16','isLinked'=>false),
  'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>14),
));

// Cart link (icon)
$cart = ocu_button('0', get_permalink($map['mi-cuenta']), array(
  'selected_icon'=>array('value'=>array('id'=>$icons['cart']['id'],'url'=>$icons['cart']['url']),'library'=>'svg'),
  'icon_align'=>'left',
  'background_color'=>'#FFFFFF','button_text_color'=>$DARK,
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'border_color'=>$BORDER,
  'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'text_padding'=>array('unit'=>'px','top'=>'10','right'=>'14','bottom'=>'10','left'=>'14','isLinked'=>false),
  'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>13),
));

// Quote CTA (primary)
$quote = ocu_button('Cotización', get_permalink($map['contacto']), array(
  'background_color'=>$GREEN,'button_text_color'=>'#FFFFFF',
  'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'text_padding'=>array('unit'=>'px','top'=>'11','right'=>'20','bottom'=>'11','left'=>'20','isLinked'=>false),
  'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>14),
));

// Actions inner container (row)
$actions = ocu_inner(array(
  'content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>10,'column'=>'10','row'=>'10'),
  'flex_align_items'=>'center','flex_justify_content'=>'flex-end','width'=>array('unit'=>'%','size'=>'auto'),
  'flex_wrap'=>'nowrap',
), array($account,$cart,$quote));

// Nav+actions right side
$right = ocu_inner(array(
  'content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>28,'column'=>'28','row'=>'12'),
  'flex_align_items'=>'center','flex_justify_content'=>'flex-end',
), array($nav,$actions));

// Main header row container
$row = ocu_container(array(
  'content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1200),
  'flex_direction'=>'row','flex_align_items'=>'center','flex_justify_content'=>'space-between',
  'flex_gap'=>array('unit'=>'px','size'=>24,'column'=>'24','row'=>'12'),
  'padding'=>array('unit'=>'px','top'=>'14','right'=>'20','bottom'=>'14','left'=>'20','isLinked'=>false),
  'background_background'=>'classic','background_color'=>'#FFFFFF',
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'1','left'=>'0','isLinked'=>false),'border_color'=>$BORDER,
), array($logo,$right));

$data=array($row);

// Create / update the Xpro header template
$existing=get_posts(array('post_type'=>'xpro-themer','name'=>'ocumarket-header','post_status'=>'any','numberposts'=>1));
if($existing){ $hid=$existing[0]->ID; } else {
  $hid=wp_insert_post(array('post_title'=>'Ocumarket – Header','post_name'=>'ocumarket-header','post_type'=>'xpro-themer','post_status'=>'publish'));
}
update_post_meta($hid,'_elementor_edit_mode','builder');
update_post_meta($hid,'_elementor_template_type','header');
update_post_meta($hid,'xpro_theme_builder_template_type','header');
update_post_meta($hid,'xpro_theme_builder_target_include_locations', array('rule'=>array('basic-global')));
update_post_meta($hid,'xpro_theme_builder_sticky','yes');
update_post_meta($hid,'_elementor_version','3.30.0');
update_post_meta($hid,'_elementor_data', wp_slash(wp_json_encode($data)));
ocu_clear_elementor_cache();
update_option('ocu_header_id',$hid);
return array('header_id'=>$hid);
