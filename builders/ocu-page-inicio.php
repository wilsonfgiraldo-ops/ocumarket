<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$ph=get_option('ocu_ph_map');
$secs=array();

/* ===== HERO ===== */
$hero_left = ocu_col(array(
  ocu_eyebrow('eCommerce B2B · Colombia'),
  ocu_h('Centraliza el abastecimiento de tus 11 sedes con un solo proveedor','h1',false,46),
  ocu_lead('Limpieza institucional, higiene, bioseguridad, EPP, dotación y seguridad industrial. Precios corporativos, productos certificados y recompra recurrente en una sola plataforma.'),
  ocu_row(array(ocu_btn_primary('Solicitar cotización',ocu_pl('contacto')),ocu_btn_outline('Ver catálogo',ocu_pl('catalogo'))),14,array('_margin'=>array('unit'=>'px','top'=>'12','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false))),
), 52, array('flex_gap'=>array('unit'=>'px','size'=>16,'column'=>'16','row'=>'16')));
$hero_right = ocu_col(array( ocu_image($ph['hero'], array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'24','right'=>'24','bottom'=>'24','left'=>'24','isLinked'=>true))) ), 44);
$hero = ocu_section(array( ocu_row(array($hero_left,$hero_right),40,array('flex_align_items'=>'center')) ), 'surface', 72);
$secs[]=$hero;

/* trust row */
$trust=array();
foreach(array(array('star','+20 años','de experiencia'),array('pin','11 sedes','cobertura nacional'),array('shield-check','Certificados','marcas líderes')) as $t){
  $trust[] = ocu_iconbox(ocu_ic($t[0]),$t[1],$t[2], array('position'=>'left','title_size'=>'h4',
    'title_color'=>OCU_DARK,'description_color'=>OCU_MUTED,'primary_color'=>OCU_GREEN,
    'icon_size'=>array('unit'=>'px','size'=>26),'content_vertical_alignment'=>'middle',
    'width'=>array('unit'=>'%','size'=>33)));
}

/* ===== CATEGORÍAS ===== */
$cats=array(
  array('spray','Limpieza institucional','+180 referencias'),array('shield-check','Higiene institucional','+140 referencias'),
  array('shield-check','EPP','+160 referencias'),array('doc-shield','Bioseguridad','+90 referencias'),
  array('building','Dotaciones empresariales','+120 referencias'),array('chart','Implementos de aseo','+150 referencias'),
  array('doc-shield','Seguridad industrial','+110 referencias'),
);
$catcards=array();
foreach($cats as $c){
  $catcards[]=ocu_card(array(
    ocu_svg_icon(ocu_ic($c[0]), array('primary_color'=>OCU_GREEN,'size'=>array('unit'=>'px','size'=>26),
      'background_color'=>'#EEF1DE','icon_padding'=>array('unit'=>'px','size'=>12),
      'border_radius'=>array('unit'=>'px','top'=>'12','right'=>'12','bottom'=>'12','left'=>'12','isLinked'=>true))),
    ocu_h($c[1],'h3',false,19),
    ocu_body($c[2]),
  ), array('width'=>array('unit'=>'%','size'=>23),'link'=>array('url'=>ocu_pl('catalogo'))));
}
// final dashed card
$catcards[]=ocu_card(array(
  ocu_svg_icon(ocu_ic('plus'), array('primary_color'=>'#FFFFFF','size'=>array('unit'=>'px','size'=>24),'background_color'=>OCU_GREEN,'icon_padding'=>array('unit'=>'px','size'=>12),'border_radius'=>array('unit'=>'px','top'=>'12','right'=>'12','bottom'=>'12','left'=>'12','isLinked'=>true))),
  ocu_h('Ver catálogo completo','h3',false,19), ocu_body('+800 productos certificados')
), array('width'=>array('unit'=>'%','size'=>23),'background_color'=>OCU_SURFACE,'border_color'=>OCU_GREEN,'link'=>array('url'=>ocu_pl('catalogo'))));
$sec_cat = ocu_section(array(
  ocu_head_block('Catálogo','Siete categorías que cubren la operación completa','Un mismo carrito para aseo, bioseguridad y protección del personal. Compra por volumen con listas frecuentes por sede y centro de costo.'),
  ocu_row($catcards,16),
), 'white', 80);
$secs[]=$sec_cat;

/* ===== STATS (green band) ===== */
$stats=array();
foreach(array(array('+20','años de Ocuservis en outsourcing y abastecimiento empresarial'),array('11','sedes con logística propia para entrega en todo el país'),array('+800','productos certificados de aseo, EPP y seguridad industrial'),array('100%','cobertura nacional para tus operaciones multisede')) as $st){
  $stats[]=ocu_col(array(
    ocu_widget('heading',array('title'=>$st[0],'header_size'=>'div','title_color'=>'#FFFFFF','typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>56),'typography_line_height'=>array('unit'=>'em','size'=>1))),
    ocu_body($st[1],true),
  ),23);
}
$sec_stats=ocu_section(array(
  ocu_head_block('El respaldo detrás de Ocumarket','Una operación probada, no una promesa',null,false,true),
  ocu_row($stats,24),
),'green',80);
$secs[]=$sec_stats;

/* ===== PRODUCTOS DESTACADOS ===== */
$prods=array(
  array('SteelPro','Guante de nitrilo negro calibre 8','Ref. NIT-N8-100','Certificado'),
  array('Kimberly Clark','Toalla de manos institucional Scott® rollo','Ref. KC-TM-6R','Volumen'),
  array('JGB','Desinfectante de superficies grado hospitalario x 3.8 L','Ref. JGB-DS-38','Certificado'),
  array('Delta Plus','Casco de seguridad industrial con ajuste ratchet','Ref. DP-CS-01','Certificado'),
);
$pcards=array();
foreach($prods as $p){
  $pcards[]=ocu_card(array(
    ocu_image($ph['product'],array('image_size'=>'full','border_radius'=>array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true))),
    ocu_widget('heading',array('title'=>$p[0],'header_size'=>'div','title_color'=>OCU_GREEN,'typography_typography'=>'custom','typography_font_family'=>'Poppins','typography_font_weight'=>'600','typography_font_size'=>array('unit'=>'px','size'=>12),'typography_text_transform'=>'uppercase','typography_letter_spacing'=>array('unit'=>'px','size'=>1))),
    ocu_h($p[1],'h3',false,16),
    ocu_body($p[2]),
    ocu_btn_accent('Cotizar',ocu_pl('producto')),
  ), array('width'=>array('unit'=>'%','size'=>23)));
}
$sec_prod=ocu_section(array(
  ocu_head_block('Más pedidos','Productos que tu operación repone cada mes'),
  ocu_row($pcards,16),
),'white',80);
$secs[]=$sec_prod;

/* ===== TEASER CORPORATIVO ===== */
$feat=array();
foreach(array(array('box','Precios por volumen','Escalas de descuento según cantidad y frecuencia de compra por sede.'),array('card','Crédito y facturación empresarial','Cupo de crédito, facturación electrónica y convenios de pago a la medida.'),array('refresh','Listas frecuentes y recompra','Automatiza el reabastecimiento recurrente y evita quiebres de stock.')) as $f){
  $feat[]=ocu_iconbox(ocu_ic($f[0]),$f[1],$f[2],array('position'=>'left','title_size'=>'h3','title_color'=>OCU_DARK,'description_color'=>OCU_MUTED,'primary_color'=>OCU_GREEN,'icon_size'=>array('unit'=>'px','size'=>24)));
}
$teaser_left=ocu_col(array(
  ocu_eyebrow('Compras corporativas'),
  ocu_h('Compra pensada para el área de abastecimiento, no para el consumidor final'),
  ocu_lead('Cuentas multiusuario, aprobaciones internas, centros de costo y recompra en un clic. Menos correos, menos proveedores, más control del presupuesto.'),
  ocu_btn_primary('Conocer el modelo corporativo',ocu_pl('compras-corporativas'),null),
),45);
$teaser_right=ocu_col($feat,50,array('flex_gap'=>array('unit'=>'px','size'=>18,'column'=>'18','row'=>'18')));
$sec_teaser=ocu_section(array(ocu_row(array($teaser_left,$teaser_right),40,array('flex_align_items'=>'flex-start'))),'surface',80);
$secs[]=$sec_teaser;

/* ===== TESTIMONIOS ===== */
$tst=array(
  array('Pasamos de cotizar con seis proveedores a un solo pedido para nuestras plantas. El tiempo de abastecimiento bajó de días a horas.','MR','María Restrepo','Jefe de Compras · Manufactura'),
  array('Cumplir con SST dejó de ser un dolor de cabeza: EPP certificado, fichas técnicas a la mano y entrega en nuestras sedes regionales.','CG','Camilo Gómez','Coordinador SST · Constructora'),
  array('La recompra recurrente nos ahorra horas cada mes. Los centros de costo por sede nos dieron el control de presupuesto que no teníamos.','LD','Lina Duque','Directora Administrativa · Clínica'),
);
$tcards=array();
foreach($tst as $t){
  $tcards[]=ocu_card(array(
    ocu_widget('heading',array('title'=>'“','header_size'=>'div','title_color'=>OCU_LIME,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'900','typography_font_size'=>array('unit'=>'px','size'=>48),'typography_line_height'=>array('unit'=>'em','size'=>0.8))),
    ocu_body($t[0]),
    ocu_widget('heading',array('title'=>$t[2],'header_size'=>'div','title_color'=>OCU_DARK,'typography_typography'=>'custom','typography_font_family'=>'Montserrat','typography_font_weight'=>'700','typography_font_size'=>array('unit'=>'px','size'=>15),'_margin'=>array('unit'=>'px','top'=>'8','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false))),
    ocu_body($t[3]),
  ), array('width'=>array('unit'=>'%','size'=>31)));
}
$sec_tst=ocu_section(array(
  ocu_head_block('Clientes','Áreas de compras que ya centralizaron con Ocumarket',null,false,true),
  ocu_row($tcards,20),
),'white',80);
$secs[]=$sec_tst;

/* ===== CTA FINAL (dark) ===== */
$cta_left=ocu_col(array(
  ocu_eyebrow('Empieza hoy',true),
  ocu_h('Recibe tu cotización corporativa en menos de 24 horas','h2',true),
  ocu_lead('Déjanos tu correo y un asesor especializado arma tu lista base por sede y categoría.',true),
),55);
$cta_right=ocu_col(array(ocu_btn_accent('Solicitar cotización',ocu_pl('contacto'))),40,array('flex_align_items'=>'flex-start','flex_justify_content'=>'center'));
$sec_cta=ocu_section(array(ocu_row(array($cta_left,$cta_right),32,array('flex_align_items'=>'center'))),'dark',72,array('border_radius'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>true)));
$secs[]=$sec_cta;

$map=get_option('ocu_page_map');
ocu_save_elementor($map['inicio'],$secs);
return array('inicio_built'=>$map['inicio'],'sections'=>count($secs));
