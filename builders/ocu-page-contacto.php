<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$form_id=get_option('ocu_form_id');
$secs=array();

// breadcrumb helper
function ocu_breadcrumb($label,$inverse=false){
  return ocu_widget('text-editor',array('editor'=>'<p><a href="'.ocu_pl('inicio').'">Inicio</a> / '.$label.'</p>',
    'text_color'=>$inverse?'rgba(255,255,255,0.7)':OCU_MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13)));
}

/* HERO */
$secs[]=ocu_section(array(ocu_col(array(
  ocu_breadcrumb('Contacto'),
  ocu_eyebrow('Hablemos'),
  ocu_h('Cuéntanos qué necesita tu empresa y arma tu cotización','h1',false,42),
  ocu_lead('Un asesor B2B revisa tu solicitud y responde en menos de 24 horas hábiles con precios corporativos y condiciones de entrega para tus sedes.'),
),100)),'surface',64);

/* CONTACT LAYOUT: info + form */
$info_cards=array();
foreach(array(
  array('pin','Sede principal','Avenida 8 Norte #23N-76<br>Cali, Valle del Cauca, Colombia<br>+ cobertura nacional en 11 sedes'),
  array('phone','Teléfono','(602) 487 9999<br>Lun a Vie · 7:30 a.m. – 5:30 p.m.'),
  array('mail','Correo comercial','comercial@ocumarket.com.co<br>www.ocumarket.com.co'),
) as $c){
  $info_cards[]=ocu_card(array(
    ocu_iconbox(ocu_ic($c[0]),$c[1],'',array('position'=>'left','title_size'=>'h3','title_color'=>OCU_DARK,'primary_color'=>OCU_GREEN,'icon_size'=>array('unit'=>'px','size'=>24))),
    ocu_body($c[2]),
  ));
}
$info_col=ocu_col($info_cards,40,array('flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'16')));

// WPForms native widget
$form_widget=ocu_widget('wpforms',array('form_id'=>(string)$form_id,'display_title'=>'','display_description'=>''));
$form_col=ocu_col(array(
  ocu_card(array(
    ocu_eyebrow('Cotización'),
    ocu_h('Solicita tu cotización empresarial','h2',false,26),
    $form_widget,
  ), array('padding'=>array('unit'=>'px','top'=>'32','right'=>'32','bottom'=>'32','left'=>'32','isLinked'=>true))),
),55);
$secs[]=ocu_section(array(ocu_row(array($info_col,$form_col),40,array('flex_align_items'=>'flex-start'))),'white',72);

/* PQRS / AYUDA */
$help=array();
foreach(array(array('chat','Radicar PQRS','mailto:comercial@ocumarket.com.co?subject=PQRS'),array('phone','Línea de atención','tel:+6024879999'),array('help','Preguntas frecuentes',ocu_pl('compras-corporativas')),array('doc-shield','Política de datos','#')) as $h){
  $help[]=ocu_card(array(
    ocu_svg_icon(ocu_ic($h[0]),array('primary_color'=>OCU_GREEN,'size'=>array('unit'=>'px','size'=>26))),
    ocu_h($h[1],'h3',false,17),
  ), array('width'=>array('unit'=>'%','size'=>23),'link'=>array('url'=>$h[2]),'flex_align_items'=>'center','align'=>'center'));
}
$secs[]=ocu_section(array(
  ocu_head_block('Centro de ayuda','PQRS y canales de atención','Radica una petición, queja, reclamo o sugerencia. Tu solicitud es atendida por el equipo de servicio de Ocuservis S.A.S.'),
  ocu_row($help,16),
),'surface',72);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['contacto'],$secs);
return array('contacto_built'=>$map['contacto'],'sections'=>count($secs),'form_id'=>$form_id);
