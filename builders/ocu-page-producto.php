<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$ph=get_option('ocu_ph_map'); $secs=array();
function ocu_bc4($label){ return ocu_widget('text-editor',array('editor'=>'<p><a href="'.ocu_pl('inicio').'">Inicio</a> / <a href="'.ocu_pl('catalogo').'">Catálogo</a> / '.$label.'</p>','text_color'=>OCU_MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13))); }
function ocu_pill2($t,$bg,$col){ return ocu_widget('text-editor',array('editor'=>'<p>'.$t.'</p>','background_background'=>'classic','background_color'=>$bg,'text_color'=>$col,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>12),'padding'=>array('unit'=>'px','top'=>'4','right'=>'12','bottom'=>'4','left'=>'12','isLinked'=>false),'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true))); }

/* MAIN PRODUCT */
$gallery=ocu_col(array(
  ocu_image($ph['portrait'],array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'18','right'=>'18','bottom'=>'18','left'=>'18','isLinked'=>true))),
  ocu_row(array(
    ocu_image($ph['product'],array('image_size'=>'full','width'=>array('unit'=>'%','size'=>30),'border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
    ocu_image($ph['product'],array('image_size'=>'full','width'=>array('unit'=>'%','size'=>30),'border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
    ocu_image($ph['product'],array('image_size'=>'full','width'=>array('unit'=>'%','size'=>30),'border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
  ),12),
),46);
$details=ocu_col(array(
  ocu_bc4('Guante de nitrilo'),
  ocu_row(array(ocu_pill2('Certificado','#EEF1DE',OCU_GREEN_D),ocu_pill2('Más pedido','#FDECC4',OCU_GOLD)),8),
  ocu_widget('heading',array('title'=>'SteelPro · EPP','header_size'=>'div','title_color'=>OCU_GREEN,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>13),'typography_text_transform'=>'uppercase','typography_letter_spacing'=>array('unit'=>'px','size'=>1))),
  ocu_h('Guante de nitrilo negro calibre 8','h1',false,34),
  ocu_body('Ref. NIT-N8-100 · Caja x 100 unidades'),
  ocu_lead('Guante de nitrilo de alta resistencia para manipulación industrial y de alimentos. Libre de látex, con excelente sensibilidad táctil y resistencia a la perforación. Ideal para operaciones de aseo, mantenimiento y línea de producción.'),
  ocu_card(array(
    ocu_body('<strong>Precio corporativo</strong>'),
    ocu_widget('heading',array('title'=>'Inicia sesión para ver tu precio','header_size'=>'div','title_color'=>OCU_DARK,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>18))),
    ocu_body('Los precios por volumen se muestran según tu perfil empresarial y cantidad.'),
  ), array('background_color'=>OCU_SURFACE)),
  ocu_row(array(ocu_btn_primary('Añadir a cotización',ocu_pl('contacto')),ocu_btn_outline('Descargar ficha técnica','#')),12),
  ocu_widget('icon-list',array('icon_list'=>array(
    array('text'=>'Entrega 24–48 h en las principales ciudades','link'=>array('url'=>''),'selected_icon'=>array('value'=>array('id'=>ocu_ic('refresh')['id'],'url'=>ocu_ic('refresh')['url']),'library'=>'svg')),
    array('text'=>'Factura electrónica y precios por volumen','link'=>array('url'=>''),'selected_icon'=>array('value'=>array('id'=>ocu_ic('card')['id'],'url'=>ocu_ic('card')['url']),'library'=>'svg')),
    array('text'=>'Certificado y ficha técnica disponibles','link'=>array('url'=>''),'selected_icon'=>array('value'=>array('id'=>ocu_ic('shield-check')['id'],'url'=>ocu_ic('shield-check')['url']),'library'=>'svg')),
  ),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>12),'text_color'=>OCU_DARK,'icon_color'=>OCU_GREEN,'icon_size'=>array('unit'=>'px','size'=>18))),
),48);
$secs[]=ocu_section(array(ocu_row(array($gallery,$details),40,array('flex_align_items'=>'flex-start'))),'white',56);

/* SPECS via tabs */
$specs_rows=function($pairs){ $items=array(); foreach($pairs as $p){ $items[]=array('text'=>'<strong>'.$p[0].':</strong> '.$p[1],'link'=>array('url'=>''),'selected_icon'=>array('value'=>'','library'=>'')); } return $items; };
$tab_specs=ocu_widget('icon-list',array('icon_list'=>$specs_rows(array(array('Material','Nitrilo sintético libre de látex'),array('Calibre','8 mil'),array('Color','Negro'),array('Tallas','S, M, L, XL'),array('Presentación','Caja x 100 unidades'),array('Uso','Industrial, alimentos, aseo'),array('Certificación','Cumple norma de fabricante'))),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10,),'text_color'=>OCU_MUTED,'icon_color'=>OCU_GREEN,'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>15)));
$tabs=ocu_widget('tabs',array('tabs'=>array(
  array('_id'=>ocu_uid(),'tab_title'=>'Descripción','tab_content'=>'<p>El guante de nitrilo negro calibre 8 de SteelPro ofrece una barrera confiable para tareas de manipulación exigentes. Su textura en las yemas mejora el agarre en ambientes húmedos o con grasa, y su formulación libre de látex reduce el riesgo de reacciones alérgicas. Recomendado para equipos de aseo institucional, mantenimiento, logística y procesos de alimentos.</p>'),
  array('_id'=>ocu_uid(),'tab_title'=>'Especificaciones','tab_content'=>''),
  array('_id'=>ocu_uid(),'tab_title'=>'Envío y devoluciones','tab_content'=>'<p>Despacho en 24 a 48 horas hábiles a las principales ciudades desde la sede más cercana. Para compras por volumen se coordinan entregas programadas por sede. Cambios y devoluciones sujetos a la política comercial de Ocuservis S.A.S. para productos institucionales.</p>'),
),'title_color'=>OCU_DARK,'title_typography_typography'=>'custom','title_typography_font_family'=>'Montserrat','title_typography_font_weight'=>'700'));
// place specs list inside tab 2 by appending as its own block below tabs (Elementor tabs need inline html; keep the detailed list visible under tabs)
$secs[]=ocu_section(array(ocu_head_block('Detalle del producto','Ficha técnica y condiciones'),$tabs,ocu_spacer(10),ocu_card(array(ocu_h('Especificaciones','h3',false,18),$tab_specs))),'surface',64,array('max_width'=>array('unit'=>'px','size'=>980)));

/* RELATED */
$rel=array(array('3M · EPP','Gafa de seguridad antiempañante','Ref. 3M-GS-01'),array('SteelPro · Seguridad','Bota de seguridad puntera de acero','Ref. SP-BS-42'),array('3M · Bioseguridad','Tapabocas tres capas x 50 und','Ref. 3M-TB-50'),array('JGB · Bioseguridad','Gel antibacterial x 3.8 L','Ref. JGB-GA-38'));
$rcards=array();
foreach($rel as $r){ $rcards[]=ocu_card(array(
  ocu_image($ph['product'],array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
  ocu_widget('heading',array('title'=>$r[0],'header_size'=>'div','title_color'=>OCU_GREEN,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>12),'typography_text_transform'=>'uppercase')),
  ocu_h($r[1],'h3',false,16),ocu_body($r[2]),ocu_btn_accent('Cotizar',ocu_pl('producto')),
), array('width'=>array('unit'=>'%','size'=>23))); }
$secs[]=ocu_section(array(ocu_head_block('También te puede servir','Productos relacionados'),ocu_row($rcards,16)),'white',64);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['producto'],$secs);
return array('producto_built'=>$map['producto'],'sections'=>count($secs));
