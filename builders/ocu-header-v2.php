<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$brand=get_option('ocu_brand_map'); $icons=get_option('ocu_icon_map'); $map=get_option('ocu_page_map'); $menu_id=get_option('ocu_menu_id');
$GREEN='#90A427'; $GREEN_D='#74841E'; $DARK='#3C3C3B'; $BORDER='#E3E5DA';

// Logo -> home
$logo = ocu_image($brand['lockup'], array('image_size'=>'full','width'=>array('unit'=>'px','size'=>185),'link_to'=>'custom','link'=>array('url'=>get_permalink($map['inicio']))));

// Xpro Horizontal Menu (professional, responsive)
$nav = ocu_widget('xpro-horizontal-menu', array(
  'nav_menu'=>(string)$menu_id,
  'align'=>'flex-end',
  'menu_typography_typography'=>'custom',
  'menu_typography_font_family'=>'Poppins',
  'menu_typography_font_weight'=>'500',
  'menu_typography_font_size'=>array('unit'=>'px','size'=>15),
  'menu_text_color'=>$DARK,
  'menu_text_hover_color'=>$GREEN,
  'menu_item_padding'=>array('unit'=>'px','top'=>'10','right'=>'16','bottom'=>'10','left'=>'16','isLinked'=>false),
  'pointer_color'=>$GREEN,
));

// Account button (outline)
$account = ocu_widget('button', array('text'=>'Ingresar','link'=>array('url'=>get_permalink($map['mi-cuenta']),'is_external'=>'','nofollow'=>''),
  'selected_icon'=>array('value'=>array('id'=>$icons['user']['id'],'url'=>$icons['user']['url']),'library'=>'svg'),'icon_align'=>'left',
  'background_color'=>'#FFFFFF','button_text_color'=>$DARK,
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'border_color'=>$BORDER,
  'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'text_padding'=>array('unit'=>'px','top'=>'10','right'=>'18','bottom'=>'10','left'=>'16','isLinked'=>false),
  'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>14)));

// Quote CTA (primary green)
$quote = ocu_widget('button', array('text'=>'Cotizar','link'=>array('url'=>get_permalink($map['contacto']),'is_external'=>'','nofollow'=>''),
  'background_color'=>$GREEN,'button_text_color'=>'#FFFFFF','button_background_hover_color'=>$GREEN_D,
  'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'text_padding'=>array('unit'=>'px','top'=>'11','right'=>'22','bottom'=>'11','left'=>'22','isLinked'=>false),
  'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>14)));

// Actions group
$actions = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>10,'column'=>'10','row'=>'10'),'flex_align_items'=>'center','flex_justify_content'=>'flex-end','width'=>array('unit'=>'px','size'=>0),'_element_custom_width'=>array('unit'=>'px'),'flex_wrap'=>'nowrap'), array($account,$quote));

// Right cluster: menu + actions
$right = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>24,'column'=>'24','row'=>'10'),'flex_align_items'=>'center','flex_justify_content'=>'flex-end'), array($nav,$actions));

// Header row
$row = ocu_container(array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1240),
  'flex_direction'=>'row','flex_align_items'=>'center','flex_justify_content'=>'space-between','flex_gap'=>array('unit'=>'px','size'=>24,'column'=>'24','row'=>'10'),
  'padding'=>array('unit'=>'px','top'=>'14','right'=>'24','bottom'=>'14','left'=>'24','isLinked'=>false),
  'background_background'=>'classic','background_color'=>'#FFFFFF',
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'1','left'=>'0','isLinked'=>false),'border_color'=>$BORDER,
), array($logo,$right));

$data=array($row);
$hid=get_option('ocu_header_id');
update_post_meta($hid,'_elementor_data', wp_slash(wp_json_encode($data)));
update_post_meta($hid,'_elementor_version','3.30.0');
// keep correct xpro meta
update_post_meta($hid,'xpro_theme_builder_template_type','type_header');
update_post_meta($hid,'xpro_theme_builder_target_include_locations', array('rule'=>array('basic-global')));
if(class_exists('Elementor\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); $c=\Elementor\Core\Files\CSS\Post::create($hid); $c->update(); }
return array('header_rebuilt'=>$hid,'menu_widget'=>'xpro-horizontal-menu');
