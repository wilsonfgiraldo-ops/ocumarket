<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$brand=get_option('ocu_brand_map'); $icons=get_option('ocu_icon_map'); $map=get_option('ocu_page_map');
$GREEN='#90A427'; $LIME='#C9D137'; $DARK='#3C3C3B';

// Helper: a footer column with fixed flex width (symmetric 3-col)
function ocu_fcol($children,$pct){
  return ocu_inner(array(
    'content_width'=>'full','flex_direction'=>'column',
    'width'=>array('unit'=>'%','size'=>$pct),
    '_flex_size'=>'none',
    'flex_grow'=>0,'flex_shrink'=>0,
    'flex_gap'=>array('unit'=>'px','size'=>14,'column'=>'14','row'=>'14'),
  ),$children);
}

// ---- Column 1: brand ----
$logo = ocu_image($brand['lockup_inv'], array('image_size'=>'full','width'=>array('unit'=>'px','size'=>180)));
$powered = ocu_text('Powered by Ocuservis S.A.S. · NIT 805.017.950-7', array('text_color'=>$LIME,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>13)));
$claim = ocu_text('Todo lo que tu empresa necesita para limpieza, higiene y seguridad, en un solo lugar.', array('text_color'=>'#C9CBBF','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>14)));
function ocu_social2($svg,$url){ return ocu_svg_icon($svg, array('link'=>array('url'=>$url,'is_external'=>'yes'),'primary_color'=>'#FFFFFF','size'=>array('unit'=>'px','size'=>18),'icon_padding'=>array('unit'=>'px','size'=>9),'background_color'=>'rgba(255,255,255,0.08)','border_radius'=>array('unit'=>'px','top'=>'8','right'=>'8','bottom'=>'8','left'=>'8','isLinked'=>true))); }
$social = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>10,'column'=>'10','row'=>'10'),'flex_justify_content'=>'flex-start'),
  array(ocu_social2($brand['linkedin'],'https://www.linkedin.com'),ocu_social2($brand['facebook'],'https://www.facebook.com'),ocu_social2($brand['instagram'],'https://www.instagram.com'),ocu_social2($brand['youtube'],'https://www.youtube.com')));
$col1 = ocu_fcol(array($logo,$powered,$claim,$social),33);

// ---- Column 2: navigation ----
$nav_h = ocu_heading('Navegación','h4',array('title_color'=>'#FFFFFF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>15)));
$nav_items=array(
  array('Inicio',get_permalink($map['inicio'])),array('Catálogo',get_permalink(wc_get_page_id('shop'))),
  array('Compras corporativas',get_permalink($map['compras-corporativas'])),array('Nosotros',get_permalink($map['nosotros'])),
  array('Contacto',get_permalink($map['contacto'])),array('Mi cuenta',get_permalink($map['mi-cuenta'])),
);
$nav_li=array();
foreach($nav_items as $it){ $nav_li[]=array('text'=>$it[0],'link'=>array('url'=>$it[1],'is_external'=>'','nofollow'=>''),'selected_icon'=>array('value'=>'','library'=>'')); }
$nav_list=ocu_widget('icon-list',array('icon_list'=>$nav_li,'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10),'text_color'=>'#D7D9CE','text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14)));
$col2 = ocu_fcol(array($nav_h,$nav_list),33);

// ---- Column 3: contact ----
$c_h = ocu_heading('Contacto','h4',array('title_color'=>'#FFFFFF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>15)));
$contact_list=ocu_widget('icon-list',array('icon_list'=>array(
    array('text'=>'Avenida 8 Norte #23N-76, Cali, Valle del Cauca','link'=>array('url'=>''),'selected_icon'=>array('value'=>array('id'=>$icons['pin']['id'],'url'=>$icons['pin']['url']),'library'=>'svg')),
    array('text'=>'(602) 487 9999','link'=>array('url'=>'tel:+6024879999'),'selected_icon'=>array('value'=>array('id'=>$icons['phone']['id'],'url'=>$icons['phone']['url']),'library'=>'svg')),
    array('text'=>'comercial@ocumarket.com.co','link'=>array('url'=>'mailto:comercial@ocumarket.com.co'),'selected_icon'=>array('value'=>array('id'=>$icons['mail']['id'],'url'=>$icons['mail']['url']),'library'=>'svg')),
    array('text'=>'www.ocumarket.com.co','link'=>array('url'=>'https://www.ocumarket.com.co','is_external'=>'yes'),'selected_icon'=>array('value'=>array('id'=>$icons['globe']['id'],'url'=>$icons['globe']['url']),'library'=>'svg')),
  ),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>12),'text_color'=>'#D7D9CE','icon_color'=>$GREEN,'icon_size'=>array('unit'=>'px','size'=>18),'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14)));
$col3 = ocu_fcol(array($c_h,$contact_list),34);

// ---- top row: 3 columns, no wrap ----
$grid = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>32,'column'=>'32','row'=>'32'),'flex_wrap'=>'nowrap','flex_align_items'=>'flex-start'), array($col1,$col2,$col3));

// ---- bottom bar ----
$copy = ocu_text('© 2026 Ocumarket · Ocuservis S.A.S. Todos los derechos reservados.', array('text_color'=>'#B9BBB0','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13)));
$backed = ocu_text('Respaldado por www.ocuservis.com.co', array('text_color'=>'#B9BBB0','align'=>'right','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13)));
$bcol1=ocu_inner(array('content_width'=>'full','flex_direction'=>'column','width'=>array('unit'=>'%','size'=>60),'_flex_size'=>'none','flex_grow'=>0,'flex_shrink'=>0),array($copy));
$bcol2=ocu_inner(array('content_width'=>'full','flex_direction'=>'column','width'=>array('unit'=>'%','size'=>40),'_flex_size'=>'none','flex_grow'=>0,'flex_shrink'=>0,'flex_align_items'=>'flex-end'),array($backed));
$bottom = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_wrap'=>'nowrap','flex_justify_content'=>'space-between','flex_align_items'=>'center','flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'8'),
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false),'border_color'=>'rgba(255,255,255,0.12)',
  'padding'=>array('unit'=>'px','top'=>'18','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false),'margin'=>array('unit'=>'px','top'=>'28','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false)), array($bcol1,$bcol2));

// ---- outer footer container ----
$footer = ocu_container(array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1200),'flex_direction'=>'column',
  'background_background'=>'classic','background_color'=>$DARK,
  'padding'=>array('unit'=>'px','top'=>'70','right'=>'20','bottom'=>'40','left'=>'20','isLinked'=>false),
  'shape_divider_top'=>'waves','shape_divider_top_color'=>$GREEN,'shape_divider_top_width'=>array('unit'=>'%','size'=>130),'shape_divider_top_height'=>array('unit'=>'px','size'=>60),'shape_divider_top_negative'=>'yes',
), array($grid,$bottom));

$data=array($footer);
$fid=get_option('ocu_footer_id');
update_post_meta($fid,'_elementor_data', wp_slash(wp_json_encode($data)));
update_post_meta($fid,'_elementor_version','3.30.0');
update_post_meta($fid,'xpro_theme_builder_template_type','type_footer');
update_post_meta($fid,'xpro_theme_builder_target_include_locations', array('rule'=>array('basic-global')));
if(class_exists('Elementor\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); $c=\Elementor\Core\Files\CSS\Post::create($fid); $c->update(); }
return array('footer_rebuilt'=>$fid,'columns'=>3);
