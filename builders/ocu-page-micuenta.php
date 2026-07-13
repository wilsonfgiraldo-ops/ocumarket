<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-sections.php';
$secs=array();

// Real WooCommerce account (login + register + dashboard) via shortcode widget
$account_widget=ocu_widget('shortcode',array('shortcode'=>'[woocommerce_my_account]'));
$account_col=ocu_col(array(
  ocu_card(array(
    ocu_eyebrow('Acceso empresarial'),
    ocu_h('Tu cuenta Ocumarket','h2',false,28),
    ocu_body('Inicia sesion o registra tu empresa para ver precios corporativos y realizar pedidos.'),
    $account_widget,
  ), array('padding'=>array('unit'=>'px','top'=>'32','right'=>'32','bottom'=>'32','left'=>'32','isLinked'=>true))),
),52);

// Benefits aside (green)
$bens=array(
  array('card','Precios corporativos','Ve tarifas por volumen ajustadas a tu perfil y frecuencia de compra.'),
  array('list','Listas frecuentes','Guarda plantillas de reabastecimiento por sede y centro de costo.'),
  array('refresh','Recompra en un clic','Repite pedidos anteriores sin volver a armar el carrito.'),
  array('users','Cuentas multiusuario','Suma compradores y aprobadores con roles diferenciados.'),
  array('doc-shield','Facturacion y credito','Factura electronica, cupo de credito y trazabilidad de pedidos.'),
);
$blist=array();
foreach($bens as $b){ $blist[]=ocu_iconbox(ocu_ic($b[0]),$b[1],$b[2],array('position'=>'left','title_size'=>'h4','title_color'=>'#FFFFFF','description_color'=>'rgba(255,255,255,0.85)','primary_color'=>'#FFFFFF','icon_size'=>array('unit'=>'px','size'=>22))); }
$benefit_col=ocu_col(array(
  ocu_eyebrow('Por que registrarte',true),
  ocu_h('Beneficios de tu cuenta empresarial','h2',true,26),
  ocu_col($blist,100,array('flex_gap'=>array('unit'=>'px','size'=>18,'column'=>'18','row'=>'18'),'_margin'=>array('unit'=>'px','top'=>'12','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false))),
),42,array('background_background'=>'classic','background_color'=>OCU_GREEN,'padding'=>array('unit'=>'px','top'=>'36','right'=>'32','bottom'=>'36','left'=>'32','isLinked'=>true),'border_radius'=>array('unit'=>'px','top'=>'18','right'=>'18','bottom'=>'18','left'=>'18','isLinked'=>true)));

$secs[]=ocu_section(array(
  ocu_col(array(ocu_eyebrow('Mi cuenta'),ocu_h('Entra o registra tu empresa','h1',false,38),ocu_body('Gestiona tus compras institucionales desde un solo lugar.')),100,array('_margin'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'24','left'=>'0','isLinked'=>false))),
  ocu_row(array($account_col,$benefit_col),40,array('flex_align_items'=>'flex-start')),
),'surface',64);

$secs[]=ocu_section(array(ocu_row(array(
  ocu_col(array(ocu_eyebrow('Necesitas ayuda?'),ocu_h('Problemas para acceder o registrar tu empresa?','h2',false,24),ocu_body('Nuestro equipo comercial te acompana en el registro y la habilitacion de condiciones corporativas.')),58),
  ocu_col(array(ocu_btn_primary('Contactar a un asesor',ocu_pl('contacto'))),38,array('flex_justify_content'=>'center')),
),32,array('flex_align_items'=>'center'))),'white',56);

$map=get_option('ocu_page_map');
ocu_save_elementor($map['mi-cuenta'],$secs);
$c=\Elementor\Core\Files\CSS\Post::create($map['mi-cuenta']); $c->update();
return array('micuenta_rebuilt'=>$map['mi-cuenta'],'sections'=>count($secs));
