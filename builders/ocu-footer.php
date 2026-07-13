<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$brand=get_option('ocu_brand_map'); $icons=get_option('ocu_icon_map'); $map=get_option('ocu_page_map');
$GREEN='#90A427'; $LIME='#C9D137'; $DARK='#3C3C3B'; $MUTED='#B9BBB0';

function ocu_footer_link_list($items){ // items: [ [label,url], ... ]
  $li=array();
  foreach($items as $it){ $li[]=array('text'=>$it[0],'link'=>array('url'=>$it[1],'is_external'=>'','nofollow'=>''),'selected_icon'=>array('value'=>'','library'=>'')); }
  return ocu_widget('icon-list', array(
    'icon_list'=>$li,'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10),
    'text_color'=>'#D7D9CE','icon_color'=>$GREEN,
    'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14),
  ));
}

// ---- Column 1: brand + claim + social ----
$logo = ocu_image($brand['lockup_inv'], array('image_size'=>'full','width'=>array('unit'=>'px','size'=>180)));
$powered = ocu_text('Powered by Ocuservis S.A.S. · NIT 805.017.950-7', array('text_color'=>$LIME,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>13)));
$claim = ocu_text('Todo lo que tu empresa necesita para limpieza, higiene y seguridad, en un solo lugar.', array('text_color'=>'#C9CBBF','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>14)));
// social icons row
function ocu_social($svg,$url){ return ocu_svg_icon($svg, array('link'=>array('url'=>$url,'is_external'=>'yes'),'primary_color'=>'#FFFFFF','size'=>array('unit'=>'px','size'=>18),
  'icon_padding'=>array('unit'=>'px','size'=>9),'rotate'=>array('unit'=>'deg','size'=>0),
  'background_color'=>'rgba(255,255,255,0.08)','border_radius'=>array('unit'=>'px','top'=>'8','right'=>'8','bottom'=>'8','left'=>'8','isLinked'=>true))); }
$social = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>10,'column'=>'10','row'=>'10'),'flex_justify_content'=>'flex-start'),
  array(ocu_social($brand['linkedin'],'https://www.linkedin.com'),ocu_social($brand['facebook'],'https://www.facebook.com'),ocu_social($brand['instagram'],'https://www.instagram.com'),ocu_social($brand['youtube'],'https://www.youtube.com')));
$col1 = ocu_inner(array('content_width'=>'full','flex_direction'=>'column','flex_gap'=>array('unit'=>'px','size'=>14,'column'=>'14','row'=>'14'),'width'=>array('unit'=>'%','size'=>34)),
  array($logo,$powered,$claim,$social));

// ---- Column 2: navigation ----
$nav_h = ocu_heading('Navegación','h4',array('title_color'=>'#FFFFFF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>15)));
$nav_list = ocu_footer_link_list(array(
  array('Inicio',get_permalink($map['inicio'])),array('Catálogo',get_permalink($map['catalogo'])),
  array('Compras corporativas',get_permalink($map['compras-corporativas'])),array('Nosotros',get_permalink($map['nosotros'])),
  array('Producto',get_permalink($map['producto'])),array('Contacto',get_permalink($map['contacto'])),
  array('Mi cuenta',get_permalink($map['mi-cuenta'])),
));
$col2 = ocu_inner(array('content_width'=>'full','flex_direction'=>'column','flex_gap'=>array('unit'=>'px','size'=>14,'column'=>'14','row'=>'14'),'width'=>array('unit'=>'%','size'=>28)), array($nav_h,$nav_list));

// ---- Column 3: contact ----
$c_h = ocu_heading('Contacto','h4',array('title_color'=>'#FFFFFF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>15)));
$contact_list = ocu_widget('icon-list', array(
  'icon_list'=>array(
    array('text'=>'Avenida 8 Norte #23N-76, Cali, Valle del Cauca, Colombia','link'=>array('url'=>''),'selected_icon'=>array('value'=>array('id'=>$icons['pin']['id'],'url'=>$icons['pin']['url']),'library'=>'svg')),
    array('text'=>'(602) 487 9999','link'=>array('url'=>'tel:+6024879999'),'selected_icon'=>array('value'=>array('id'=>$icons['phone']['id'],'url'=>$icons['phone']['url']),'library'=>'svg')),
    array('text'=>'comercial@ocumarket.com.co','link'=>array('url'=>'mailto:comercial@ocumarket.com.co'),'selected_icon'=>array('value'=>array('id'=>$icons['mail']['id'],'url'=>$icons['mail']['url']),'library'=>'svg')),
    array('text'=>'www.ocumarket.com.co','link'=>array('url'=>'https://www.ocumarket.com.co','is_external'=>'yes'),'selected_icon'=>array('value'=>array('id'=>$icons['globe']['id'],'url'=>$icons['globe']['url']),'library'=>'svg')),
  ),
  'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>12),
  'text_color'=>'#D7D9CE','icon_color'=>$GREEN,'icon_size'=>array('unit'=>'px','size'=>18),
  'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14),
));
$col3 = ocu_inner(array('content_width'=>'full','flex_direction'=>'column','flex_gap'=>array('unit'=>'px','size'=>14,'column'=>'14','row'=>'14'),'width'=>array('unit'=>'%','size'=>34)), array($c_h,$contact_list));

// ---- top grid row ----
$grid = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>40,'column'=>'40','row'=>'32'),'flex_wrap'=>'wrap','flex_align_items'=>'flex-start'), array($col1,$col2,$col3));

// ---- payment methods row ----
function ocu_chip($t){ return ocu_widget('text-editor', array('editor'=>'<span>'.$t.'</span>','text_color'=>'#D7D9CE','_background_background'=>'classic')); }
$pay_label = ocu_text('Pagos seguros con Wompi', array('text_color'=>'#C9CBBF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>13)));
$pay_chips = ocu_widget('icon-list', array(
  'icon_list'=>array_map(function($t){return array('text'=>$t,'link'=>array('url'=>''),'selected_icon'=>array('value'=>'','library'=>''));}, array('Wompi','PSE','Nequi','Bancolombia','Visa','Mastercard')),
  'view'=>'inline','space_between'=>array('unit'=>'px','size'=>8),'text_color'=>'#D7D9CE',
  'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>13),
));
$pay = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'10'),'flex_align_items'=>'center','flex_wrap'=>'wrap',
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false),'border_color'=>'rgba(255,255,255,0.12)',
  'padding'=>array('unit'=>'px','top'=>'20','right'=>'0','bottom'=>'20','left'=>'0','isLinked'=>false),'margin'=>array('unit'=>'px','top'=>'28','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false)),
  array($pay_label,$pay_chips));

// ---- bottom bar ----
$copy = ocu_text('© 2026 Ocumarket · Ocuservis S.A.S. Todos los derechos reservados.', array('text_color'=>$MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13)));
$backed = ocu_text('Respaldado por www.ocuservis.com.co', array('text_color'=>$MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13),'align'=>'right'));
$bottom = ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_justify_content'=>'space-between','flex_wrap'=>'wrap','flex_gap'=>array('unit'=>'px','size'=>12,'column'=>'12','row'=>'8'),
  'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false),'border_color'=>'rgba(255,255,255,0.12)',
  'padding'=>array('unit'=>'px','top'=>'18','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false),'margin'=>array('unit'=>'px','top'=>'12','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false)),
  array($copy,$backed));

// ---- outer footer container (dark) with green top wave via shape divider ----
$footer = ocu_container(array(
  'content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1200),
  'flex_direction'=>'column',
  'background_background'=>'classic','background_color'=>$DARK,
  'padding'=>array('unit'=>'px','top'=>'70','right'=>'20','bottom'=>'40','left'=>'20','isLinked'=>false),
  'shape_divider_top'=>'waves','shape_divider_top_color'=>$GREEN,
  'shape_divider_top_width'=>array('unit'=>'%','size'=>130),'shape_divider_top_height'=>array('unit'=>'px','size'=>60),
  'shape_divider_top_negative'=>'yes',
), array($grid,$pay,$bottom));

$data=array($footer);
$existing=get_posts(array('post_type'=>'xpro-themer','name'=>'ocumarket-footer','post_status'=>'any','numberposts'=>1));
if($existing){ $fid=$existing[0]->ID; } else {
  $fid=wp_insert_post(array('post_title'=>'Ocumarket – Footer','post_name'=>'ocumarket-footer','post_type'=>'xpro-themer','post_status'=>'publish'));
}
update_post_meta($fid,'_elementor_edit_mode','builder');
update_post_meta($fid,'_elementor_template_type','footer');
update_post_meta($fid,'xpro_theme_builder_template_type','footer');
update_post_meta($fid,'xpro_theme_builder_target_include_locations', array('rule'=>array('basic-global')));
update_post_meta($fid,'_elementor_version','3.30.0');
update_post_meta($fid,'_elementor_data', wp_slash(wp_json_encode($data)));
ocu_clear_elementor_cache();
update_option('ocu_footer_id',$fid);
return array('footer_id'=>$fid);
