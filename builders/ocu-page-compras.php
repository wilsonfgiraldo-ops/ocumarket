<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$secs=array();
function ocu_bc2($label,$inv=false){ return ocu_widget('text-editor',array('editor'=>'<p><a href="'.ocu_pl('inicio').'">Inicio</a> / '.$label.'</p>','text_color'=>$inv?'rgba(255,255,255,0.75)':OCU_MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13))); }

/* HERO (green) */
$secs[]=ocu_section(array(ocu_col(array(
  ocu_bc2('Compras corporativas',true),ocu_eyebrow('Modelo B2B',true),
  ocu_h('Compra empresarial sin fricción: menos proveedores, más control del gasto','h1',true,40),
  ocu_lead('Ocumarket está diseñado para el flujo real de un área de compras: cotizaciones ágiles, aprobaciones internas, crédito, centros de costo y recompra por sede. Todo bajo un mismo contrato.',true),
  ocu_row(array(ocu_btn_accent('Crear cuenta empresarial',ocu_pl('mi-cuenta')),ocu_btn_ghost_inv('Hablar con un asesor',ocu_pl('contacto'))),14,array('_margin'=>array('unit'=>'px','top'=>'12','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false))),
),100)),'green',72);

/* PASOS */
$steps=array(array('01','Registro empresarial','Creas tu cuenta con NIT y datos fiscales. Validamos y habilitamos condiciones corporativas.'),array('02','Catálogo con precios corporativos','Ves precios por volumen y armas listas frecuentes por sede y categoría.'),array('03','Aprobación interna','Los pedidos pasan por tus flujos de autorización y centros de costo antes de confirmarse.'),array('04','Entrega nacional','Despachamos desde la sede más cercana con seguimiento y facturación electrónica.'));
$scards=array();
foreach($steps as $s){ $scards[]=ocu_card(array(
  ocu_widget('heading',array('title'=>$s[0],'header_size'=>'div','title_color'=>OCU_LIME,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>34))),
  ocu_h($s[1],'h3',false,18),ocu_body($s[2]),
), array('width'=>array('unit'=>'%','size'=>23))); }
$secs[]=ocu_section(array(ocu_head_block('Cómo funciona','Cuatro pasos para abastecer todas tus sedes'),ocu_row($scards,16)),'white',72);

/* BENEFICIOS */
$bens=array(array('box','Compras por volumen','Escalas de descuento que premian el pedido consolidado.'),array('card','Crédito empresarial','Cupo aprobado y plazos de pago según tu perfil.'),array('clipboard','Convenios y contratos','Acuerdos marco con precios y condiciones fijas por periodo.'),array('list','Listas frecuentes','Guarda plantillas de compra recurrente por sede o área.'),array('refresh','Recompra rápida','Repite un pedido anterior en un clic y evita quiebres de stock.'),array('users','Cuentas multiusuario','Varios compradores por empresa con roles y centros de costo.'));
$bcards=array();
foreach($bens as $b){ $bcards[]=ocu_card(array(ocu_iconbox(ocu_ic($b[0]),$b[1],$b[2],array('position'=>'left','title_size'=>'h3','title_color'=>OCU_DARK,'description_color'=>OCU_MUTED,'primary_color'=>OCU_GREEN,'icon_size'=>array('unit'=>'px','size'=>24)))),array('width'=>array('unit'=>'%','size'=>31))); }
$secs[]=ocu_section(array(ocu_head_block('Beneficios','Herramientas pensadas para el comprador corporativo'),ocu_row($bcards,20)),'surface',72);

/* TABLA COMPARATIVA (built with rows) */
function ocu_cmp_row($crit,$trad,$ours,$head=false){
  $c1=$head?OCU_DARK:OCU_DARK; 
  $cell=function($txt,$w,$color,$bold=false,$bg=null){ $s=array('editor'=>'<p>'.$txt.'</p>','width'=>array('unit'=>'%','size'=>$w),'text_color'=>$color,'typography_typography'=>'custom','typography_font_family'=>($bold?'Montserrat':'Poppins'),'typography_font_weight'=>($bold?'700':'400'),'typography_font_size'=>array('unit'=>'px','size'=>15),'padding'=>array('unit'=>'px','top'=>'14','right'=>'16','bottom'=>'14','left'=>'16','isLinked'=>false)); if($bg){$s['background_background']='classic';$s['background_color']=$bg;} return ocu_widget('text-editor',$s); };
  return ocu_row(array(
    $cell($crit,34,OCU_DARK,true),
    $cell($trad,33,OCU_MUTED),
    $cell($ours,33,($head?'#FFFFFF':OCU_GREEN_D),true,($head?OCU_GREEN:'#EEF1DE')),
  ),0,array('border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'1','left'=>'0','isLinked'=>false),'border_color'=>OCU_BORDER,'flex_wrap'=>'nowrap'));
}
$table=array(
  ocu_cmp_row('Criterio','Compra tradicional','Con Ocumarket',true),
  ocu_cmp_row('Tiempo de cotización','Días, con múltiples correos','Horas, en línea'),
  ocu_cmp_row('Número de proveedores','Uno por categoría','Un solo proveedor, 7 categorías'),
  ocu_cmp_row('Control de presupuesto','Manual, por hojas de cálculo','Centros de costo por sede'),
  ocu_cmp_row('Trazabilidad de pedidos','Parcial','Historial y seguimiento en línea'),
  ocu_cmp_row('Recompra recurrente','Se rehace cada vez','Listas frecuentes en un clic'),
  ocu_cmp_row('Soporte especializado','Genérico','Asesor B2B dedicado'),
);
$secs[]=ocu_section(array(ocu_head_block('La diferencia','Compra tradicional vs. compra con Ocumarket',null,false,true),ocu_col($table,100,array('flex_gap'=>array('unit'=>'px','size'=>0,'column'=>'0','row'=>'0'),'border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'border_color'=>OCU_BORDER,'border_radius'=>array('unit'=>'px','top'=>'14','right'=>'14','bottom'=>'14','left'=>'14','isLinked'=>true)))),'white',72);

/* FAQ accordion */
$faqs=array(
  array('¿Cómo solicito crédito empresarial y qué plazos manejan?','Tras registrar tu empresa con NIT y estados financieros básicos, evaluamos un cupo de crédito. Los plazos habituales van de 30 a 60 días según el perfil y el volumen de compra; se formalizan en el acuerdo comercial.'),
  array('¿Cuáles son los tiempos de entrega a nivel nacional?','Para las principales ciudades, la entrega estándar es de 24 a 48 horas hábiles. En zonas apartadas puede extenderse a 72 horas. Despachamos desde la sede más cercana a cada punto de entrega.'),
  array('¿Emiten factura electrónica y manejan retenciones?','Sí. Toda compra genera factura electrónica conforme a la normativa DIAN, con el manejo de retenciones e impuestos correspondiente a tu régimen tributario.'),
  array('¿Existen volúmenes mínimos de pedido?','La mayoría de productos no exige mínimos; algunas referencias de fabricación especial o dotación personalizada sí. Los precios por volumen mejoran con cantidades consolidadas por sede.'),
  array('¿Puedo tener varios usuarios y centros de costo?','Sí. La cuenta empresarial admite múltiples usuarios con roles (comprador, aprobador, administrador) y asignación de pedidos a centros de costo o sedes específicas.'),
  array('¿Qué cobertura geográfica tienen?','Operamos con 11 sedes y logística nacional, con presencia en las principales regiones del país. La cobertura permite atender operaciones multisede desde un solo contrato.'),
  array('¿Puedo firmar un convenio anual con precios fijos?','Sí. Ofrecemos acuerdos marco con precios y condiciones estables por periodo, ideales para compras recurrentes y presupuestos anuales.'),
  array('¿Los productos cuentan con certificación y fichas técnicas?','Todos los EPP e insumos de bioseguridad incluyen certificación del fabricante y ficha técnica descargable, para respaldar tus requisitos de SST y auditoría.'),
);
$tabs=array();
foreach($faqs as $i=>$f){ $tabs[]=array('_id'=>ocu_uid(),'tab_title'=>$f[0],'tab_content'=>'<p>'.$f[1].'</p>'); }
$accordion=ocu_widget('accordion',array('tabs'=>$tabs,'title_html_tag'=>'h3',
  'title_typography_typography'=>'custom','title_typography_font_family'=>'Montserrat','title_typography_font_weight'=>'700','title_typography_font_size'=>array('unit'=>'px','size'=>16),
  'icon_color'=>OCU_GREEN,'title_color'=>OCU_DARK,'content_color'=>OCU_MUTED));
$secs[]=ocu_section(array(ocu_head_block('Preguntas frecuentes','Lo que preguntan las áreas de compras',null,false,true),$accordion),'surface',72,array('max_width'=>array('unit'=>'px','size'=>900)));

/* CTA */
$secs[]=ocu_section(array(ocu_row(array(
  ocu_col(array(ocu_eyebrow('Da el primer paso',true),ocu_h('Crea tu cuenta empresarial y recibe precios corporativos','h2',true),ocu_lead('En una llamada estructuramos tu catálogo base, condiciones de crédito y logística por sede.',true)),55),
  ocu_col(array(ocu_btn_accent('Crear cuenta empresarial',ocu_pl('mi-cuenta')),ocu_btn_ghost_inv('Hablar con un asesor',ocu_pl('contacto'))),40,array('flex_gap'=>array('unit'=>'px','size'=>12,'column'=>'12','row'=>'12'))),
),32,array('flex_align_items'=>'center'))),'dark',72);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['compras-corporativas'],$secs);
return array('compras_built'=>$map['compras-corporativas'],'sections'=>count($secs));
