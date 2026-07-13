<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$ph=get_option('ocu_ph_map'); $secs=array();
function ocu_bc($label){ return ocu_widget('text-editor',array('editor'=>'<p><a href="'.ocu_pl('inicio').'">Inicio</a> / '.$label.'</p>','text_color'=>OCU_MUTED,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_size'=>array('unit'=>'px','size'=>13))); }

/* HERO */
$secs[]=ocu_section(array(ocu_col(array(
  ocu_bc('Nosotros'),ocu_eyebrow('Quiénes somos'),
  ocu_h('Dos décadas abasteciendo empresas, ahora en una plataforma','h1',false,42),
  ocu_lead('Ocumarket nace del conocimiento operativo de Ocuservis S.A.S., una compañía colombiana especializada en outsourcing de aseo, higiene y servicios generales. Digitalizamos ese saber para que tu área de compras abastezca todas sus sedes sin fricción.'),
),100)),'surface',64);

/* HISTORIA split */
$hist_img=ocu_col(array(ocu_image($ph['wide'],array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'20','right'=>'20','bottom'=>'20','left'=>'20','isLinked'=>true)))),45);
$hist_txt=ocu_col(array(
  ocu_eyebrow('El respaldo'),ocu_h('Ocuservis: soluciones integrales de outsourcing'),
  ocu_body('Durante más de 20 años, Ocuservis ha gestionado la limpieza, la higiene y la dotación de empresas de industria, salud, retail y sector público en Colombia. Ese trabajo diario nos enseñó exactamente qué necesita comprar un área administrativa, con qué frecuencia y bajo qué normativa.'),
  ocu_body('Ocumarket traslada ese know-how a un canal digital: catálogo curado, precios corporativos y una logística nacional ya probada. No somos un marketplace genérico; somos el brazo de compra de un operador que conoce el terreno.'),
  ocu_widget('heading',array('title'=>'Del servicio en piso al abastecimiento en un clic.','header_size'=>'div','title_color'=>OCU_GREEN_D,'typography_typography'=>'custom','typography_font_family'=>'Caveat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>30))),
),50);
$secs[]=ocu_section(array(ocu_row(array($hist_img,$hist_txt),40,array('flex_align_items'=>'center'))),'white',72);

/* TIMELINE */
$tl=array(array('2003','Nace Ocuservis','Arranca la operación de outsourcing de aseo y servicios generales en el Valle del Cauca, con foco en la industria.'),array('2010','Expansión regional','Crece la cobertura y se estructuran los primeros contratos multisede con clientes de manufactura y salud.'),array('2016','Centro de distribución propio','Se consolida la logística de insumos y EPP, base del abastecimiento recurrente que hoy ofrece Ocumarket.'),array('2021','11 sedes, cobertura nacional','La red logística alcanza presencia en las principales regiones del país para entregas ágiles.'),array('2025','Lanzamiento de Ocumarket','El catálogo B2B se digitaliza: precios corporativos, cuentas multiusuario y recompra en línea.'));
$tl_items=array();
foreach($tl as $t){
  $tl_items[]=ocu_card(array(
    ocu_widget('heading',array('title'=>$t[0],'header_size'=>'div','title_color'=>OCU_GREEN,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>30))),
    ocu_h($t[1],'h3',false,18),ocu_body($t[2]),
  ), array('border_border'=>'solid','border_width'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'3','isLinked'=>false),'border_color'=>OCU_GREEN,'border_radius'=>array('unit'=>'px','top'=>'8','right'=>'8','bottom'=>'8','left'=>'0','isLinked'=>false)));
}
$secs[]=ocu_section(array(
  ocu_head_block('Nuestra historia','De operador de servicios a plataforma de compra corporativa'),
  ocu_col($tl_items,100,array('flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'16'))),
),'surface',72);

/* MISION VISION */
$mv=ocu_row(array(
  ocu_col(array(ocu_eyebrow('Propósito'),ocu_h('Misión'),ocu_lead('Simplificar el abastecimiento de aseo, bioseguridad y seguridad industrial de las empresas colombianas, con productos certificados, precios corporativos y una logística confiable en todo el país.')),45),
  ocu_col(array(ocu_eyebrow('Hacia dónde vamos'),ocu_h('Visión'),ocu_lead('Ser la plataforma B2B de referencia en Colombia para la compra recurrente de insumos institucionales, integrando catálogo, crédito y trazabilidad en una sola experiencia.')),45),
),40);
/* VALORES */
$vals=array(array('01','Rigor técnico','Cada producto responde a una necesidad real y a una norma verificable. Nada de relleno.'),array('02','Cercanía','Asesoría especializada, sin perder el trato humano que caracteriza a Ocuservis.'),array('03','Confiabilidad','Disponibilidad y cumplimiento en la entrega: la operación de nuestros clientes no puede parar.'),array('04','Agilidad','Procesos digitales que reducen tiempos de cotización, aprobación y recompra.'));
$vcards=array();
foreach($vals as $v){ $vcards[]=ocu_card(array(
  ocu_widget('heading',array('title'=>$v[0],'header_size'=>'div','title_color'=>OCU_LIME,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>34))),
  ocu_h($v[1],'h3',false,18),ocu_body($v[2]),
), array('width'=>array('unit'=>'%','size'=>23))); }
$secs[]=ocu_section(array($mv,ocu_spacer(24),ocu_head_block('Cómo trabajamos','Valores que sostienen la operación'),ocu_row($vcards,16)),'white',72);

/* COBERTURA (green) */
$sedes=array('Cali · Sede principal','Bogotá','Medellín','Barranquilla','Cartagena','Bucaramanga','Pereira','Manizales','Ibagué','Cúcuta','Buenaventura');
$sede_items=array();
foreach($sedes as $s){ $sede_items[]=ocu_iconbox(ocu_ic('pin'),$s,'',array('position'=>'left','title_size'=>'h4','title_color'=>'#FFFFFF','primary_color'=>'#FFFFFF','icon_size'=>array('unit'=>'px','size'=>20),'width'=>array('unit'=>'%','size'=>30))); }
$secs[]=ocu_section(array(
  ocu_head_block('Cobertura nacional','11 sedes que abastecen tu operación donde esté',null,false,true),
  ocu_row($sede_items,16),
),'green',72);

/* CERTIFICACIONES */
$certs=array(array('medal','Gestión de calidad','Procesos alineados a ISO 9001'),array('shield-check','Cumplimiento SST','Productos acordes a normativa laboral'),array('doc-shield','Bioseguridad','Insumos con registro sanitario vigente'),array('chart','EPP homologado','Marcas con certificación de fabricante'));
$ccards=array();
foreach($certs as $c){ $ccards[]=ocu_card(array(ocu_svg_icon(ocu_ic($c[0]),array('primary_color'=>OCU_GREEN,'size'=>array('unit'=>'px','size'=>30))),ocu_h($c[1],'h3',false,17),ocu_body($c[2])),array('width'=>array('unit'=>'%','size'=>23),'flex_align_items'=>'center','align'=>'center')); }
$secs[]=ocu_section(array(ocu_head_block('Respaldo y cumplimiento','Certificaciones que dan tranquilidad a compras y SST',null,false,true),ocu_row($ccards,16)),'white',72);

/* CTA */
$cta=ocu_row(array(
  ocu_col(array(ocu_eyebrow('Trabajemos juntos',true),ocu_h('¿Listo para centralizar el abastecimiento de tu empresa?','h2',true),ocu_lead('Un asesor te acompaña a estructurar el catálogo y las condiciones corporativas para tus sedes.',true)),55),
  ocu_col(array(ocu_btn_accent('Solicitar cotización',ocu_pl('contacto')),ocu_btn_ghost_inv('Ver modelo corporativo',ocu_pl('compras-corporativas'))),40,array('flex_gap'=>array('unit'=>'px','size'=>12,'column'=>'12','row'=>'12'))),
),32,array('flex_align_items'=>'center'));
$secs[]=ocu_section(array($cta),'dark',72);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['nosotros'],$secs);
return array('nosotros_built'=>$map['nosotros'],'sections'=>count($secs));
