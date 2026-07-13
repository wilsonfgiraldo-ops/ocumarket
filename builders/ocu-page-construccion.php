<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$brand=get_option('ocu_brand_map');
$shop_url=get_permalink(wc_get_page_id('shop'));

// Full-height centered under-construction hero
$logo=ocu_image($brand['lockup'],array('image_size'=>'full','width'=>array('unit'=>'px','size'=>260),'align'=>'center'));
$badge=ocu_widget('text-editor',array('editor'=>'<p>Sitio en construccion</p>','background_background'=>'classic','background_color'=>'#EEF1DE','text_color'=>OCU_GREEN_D,'align'=>'center','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>13),'typography_letter_spacing'=>array('unit'=>'px','size'=>1.5),'typography_text_transform'=>'uppercase','padding'=>array('unit'=>'px','top'=>'6','right'=>'16','bottom'=>'6','left'=>'16','isLinked'=>false),'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),'_element_width'=>'inline','_element_custom_width'=>array('unit'=>'px','size'=>0)));
$h=ocu_widget('heading',array('title'=>'Estamos construyendo algo grande para tu empresa','header_size'=>'h1','title_color'=>OCU_DARK,'align'=>'center','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>42),'typography_line_height'=>array('unit'=>'em','size'=>1.1)));
$lead=ocu_widget('text-editor',array('editor'=>'<p>Ocumarket, la plataforma B2B de abastecimiento de Ocuservis, esta a punto de lanzarse. Muy pronto podras centralizar la compra de limpieza, higiene, bioseguridad, EPP y seguridad industrial para todas tus sedes.</p>','text_color'=>OCU_MUTED,'align'=>'center','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>18),'typography_line_height'=>array('unit'=>'em','size'=>1.6)));
$claim=ocu_widget('heading',array('title'=>'Todo lo que tu empresa necesita para limpieza, higiene y seguridad, en un solo lugar.','header_size'=>'div','title_color'=>OCU_GREEN_D,'align'=>'center','typography_typography'=>'custom','typography_font_family'=>'Caveat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>30)));
$buttons=ocu_inner(array('content_width'=>'full','flex_direction'=>'row','flex_justify_content'=>'center','flex_gap'=>array('unit'=>'px','size'=>14,'column'=>'14','row'=>'12'),'flex_wrap'=>'wrap'),array(
  ocu_btn_primary('Explorar el catalogo',$shop_url,'arrow-right'),
  ocu_btn_outline('Contactar a un asesor',ocu_pl('contacto')),
));
$contact=ocu_widget('text-editor',array('editor'=>'<p>(602) 487 9999 &nbsp;·&nbsp; comercial@ocumarket.com.co &nbsp;·&nbsp; Cali, Colombia</p>','text_color'=>OCU_MUTED,'align'=>'center','typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>14)));

$inner=ocu_inner(array('content_width'=>'full','flex_direction'=>'column','flex_align_items'=>'center','flex_gap'=>array('unit'=>'px','size'=>18,'column'=>'18','row'=>'18'),'max_width'=>array('unit'=>'px','size'=>720)),array($logo,$badge,$h,$lead,$claim,$buttons,ocu_spacer(8),$contact));

$section=ocu_container(array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1200),'flex_direction'=>'column','flex_align_items'=>'center','flex_justify_content'=>'center','min_height'=>array('unit'=>'vh','size'=>82),'padding'=>array('unit'=>'px','top'=>'60','right'=>'20','bottom'=>'60','left'=>'20','isLinked'=>false),'background_background'=>'classic','background_color'=>'#FFFFFF'),array($inner));

// create page
$existing=get_page_by_path('en-construccion');
if($existing){ $pid=$existing->ID; } else { $pid=wp_insert_post(array('post_title'=>'En construccion','post_name'=>'en-construccion','post_type'=>'page','post_status'=>'publish')); }
update_post_meta($pid,'_wp_page_template','elementor_canvas');
ocu_save_elementor($pid,array($section));
// regen its css
$c=\Elementor\Core\Files\CSS\Post::create($pid); $c->update();
update_option('ocu_underconstruction_id',$pid);
return array('under_construction_id'=>$pid);
