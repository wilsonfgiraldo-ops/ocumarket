<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$ph=get_option('ocu_ph_map'); $secs=array();
function ocu_bc3($label){ return ocu_widget('text-editor',array('editor'=>'<p><a href="'.ocu_pl('inicio').'">Inicio</a> / '.$label.'</p>','text_color'=>OCU_MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13))); }
function ocu_pill($t,$bg,$col){ return ocu_widget('text-editor',array('editor'=>'<p>'.$t.'</p>','background_background'=>'classic','background_color'=>$bg,'text_color'=>$col,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>12),'padding'=>array('unit'=>'px','top'=>'4','right'=>'12','bottom'=>'4','left'=>'12','isLinked'=>false),'border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true))); }

$secs[]=ocu_section(array(ocu_col(array(
  ocu_bc3('Catálogo'),ocu_eyebrow('Catálogo B2B'),
  ocu_h('Insumos institucionales listos para cotizar','h1',false,40),
  ocu_body('Usa los filtros para encontrar referencias por categoría, marca y disponibilidad. Los precios corporativos se muestran al iniciar sesión con tu cuenta empresarial.'),
),100)),'surface',56);

$cat_list=ocu_widget('icon-list',array('icon_list'=>array_map(function($x){return array('text'=>$x,'link'=>array('url'=>'#'),'selected_icon'=>array('value'=>'','library'=>''));},array('Todas (+800)','Limpieza institucional (180)','Higiene institucional (140)','EPP (160)','Bioseguridad (90)','Dotaciones (120)','Implementos de aseo (150)','Seguridad industrial (110)')),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10),'text_color'=>OCU_DARK,'icon_color'=>OCU_GREEN,'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14)));
$brand_list=ocu_widget('icon-list',array('icon_list'=>array_map(function($x){return array('text'=>$x,'link'=>array('url'=>'#'),'selected_icon'=>array('value'=>'','library'=>''));},array('3M','Kimberly Clark','SteelPro','Delta Plus','JGB','Ocumarket')),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10),'text_color'=>OCU_DARK,'icon_color'=>OCU_GREEN,'text_typography_typography'=>'custom','text_typography_font_family'=>'Poppins','text_typography_font_size'=>array('unit'=>'px','size'=>14)));
$avail_list=ocu_widget('icon-list',array('icon_list'=>array_map(function($x){return array('text'=>$x,'link'=>array('url'=>'#'),'selected_icon'=>array('value'=>'','library'=>''));},array('Entrega 24–48 h','Entrega 48–72 h','Bajo pedido')),'view'=>'traditional','space_between'=>array('unit'=>'px','size'=>10),'text_color'=>OCU_DARK,'icon_color'=>OCU_GREEN));
$filters=ocu_col(array(
  ocu_card(array(ocu_h('Categoría','h4',false,15),$cat_list)),
  ocu_card(array(ocu_h('Marca','h4',false,15),$brand_list)),
  ocu_card(array(ocu_h('Disponibilidad','h4',false,15),$avail_list)),
),26,array('flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'16')));

$prods=array(
  array('SteelPro · EPP','Guante de nitrilo negro calibre 8','Ref. NIT-N8-100','Entrega 24–48 h','Certificado','green'),
  array('Kimberly Clark · Higiene','Toalla de manos institucional Scott® rollo','Ref. KC-TM-6R','Entrega 24–48 h','Volumen','amber'),
  array('JGB · Limpieza','Desinfectante de superficies x 3.8 L','Ref. JGB-DS-38','Entrega 24–48 h','Grado hospitalario','green'),
  array('Delta Plus · Seguridad','Casco de seguridad industrial ratchet','Ref. DP-CS-01','Entrega 48–72 h','Certificado','green'),
  array('3M · Bioseguridad','Tapabocas tres capas x 50 und','Ref. 3M-TB-50','Entrega 24–48 h','Certificado','green'),
  array('Ocumarket · Aseo','Bolsa de basura industrial 55x60 x 100 und','Ref. OM-BB-100','Entrega 24–48 h','Volumen','amber'),
  array('JGB · Bioseguridad','Gel antibacterial x 3.8 L','Ref. JGB-GA-38','Entrega 24–48 h','Registro sanitario','green'),
  array('SteelPro · Seguridad','Bota de seguridad puntera de acero','Ref. SP-BS-42','Entrega 48–72 h','Certificado','green'),
  array('Ocumarket · Dotación','Overol industrial dril antifluido','Ref. OM-OV-DR','Bajo pedido · 8–12 días','Bajo pedido','outline'),
  array('Ocumarket · Aseo','Trapeador de microfibra industrial','Ref. OM-TR-MF','Entrega 24–48 h','Volumen','amber'),
  array('3M · EPP','Gafa de seguridad antiempañante','Ref. 3M-GS-01','Entrega 24–48 h','Certificado','green'),
  array('Kimberly Clark · Higiene','Jabón líquido de manos x 1 L (cartucho)','Ref. KC-JL-1','Entrega 24–48 h','Registro sanitario','green'),
);
$pcards=array();
foreach($prods as $p){
  if($p[5]=='amber'){$pill=ocu_pill($p[4],'#FDECC4',OCU_GOLD);}elseif($p[5]=='outline'){$pill=ocu_pill($p[4],'#FFFFFF',OCU_MUTED);}else{$pill=ocu_pill($p[4],'#EEF1DE',OCU_GREEN_D);}
  $pcards[]=ocu_card(array(
    ocu_image($ph['product'],array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
    $pill,
    ocu_widget('heading',array('title'=>$p[0],'header_size'=>'div','title_color'=>OCU_GREEN,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>12),'typography_text_transform'=>'uppercase','typography_letter_spacing'=>array('unit'=>'px','size'=>0.8))),
    ocu_h($p[1],'h3',false,16),
    ocu_body($p[2].' · '.$p[3]),
    ocu_btn_accent('Cotizar',ocu_pl('producto')),
  ), array('width'=>array('unit'=>'%','size'=>31)));
}
$grid=ocu_col(array(ocu_row($pcards,16)),70);
$secs[]=ocu_section(array(ocu_row(array($filters,$grid),32,array('flex_align_items'=>'flex-start'))),'white',64);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['catalogo'],$secs);
return array('catalogo_built'=>$map['catalogo'],'products'=>count($prods));
