<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$banners=get_option('ocu_campaign_banners');
$map=get_option('ocu_page_map');
$shop=get_permalink(wc_get_page_id('shop'));
$contacto=get_permalink($map['contacto']);
$compras=get_permalink($map['compras-corporativas']);

function ocu_slide($bg_id,$bg_url,$subtitle,$title,$desc,$btn_txt,$btn_url,$btn2_txt='',$btn2_url=''){
  $s=array(
    '_id'=>ocu_uid(),
    'slide_bg_background'=>'classic',
    'slide_bg_image'=>array('id'=>$bg_id,'url'=>$bg_url),
    'slide_bg_position'=>'center center','slide_bg_size'=>'cover',
    // overlay for legibility
    'slide_overlay_background'=>'classic','slide_overlay_color'=>'rgba(20,24,10,0.38)',
    'horizontal_align'=>'flex-start','vertical_align'=>'center',
    'enable_subtitle'=>'yes','subtitle'=>$subtitle,'subtitle_tag'=>'div',
    'enable_title'=>'yes','title'=>$title,'title_tag'=>'h2',
    'enable_description'=>'yes','description'=>'<p>'.$desc.'</p>',
    'enable_primary_button'=>'yes','primary_button_title'=>$btn_txt,'primary_button_link'=>array('url'=>$btn_url,'is_external'=>'','nofollow'=>''),
  );
  if($btn2_txt){ $s['enable_secondary_button']='yes'; $s['secondary_button_title']=$btn2_txt; $s['secondary_button_link']=array('url'=>$btn2_url,'is_external'=>'','nofollow'=>''); }
  return $s;
}

$slides=array(
  ocu_slide($banners['slide1']['id'],$banners['slide1']['url'],
    'Bienvenido a Ocumarket','Tu tienda B2B de insumos para operar',
    'Aseo, higiene, bioseguridad, EPP y dotaci\u00f3n con precios corporativos y despacho a todo el pa\u00eds.',
    'Explorar cat\u00e1logo',$shop,'Conocer m\u00e1s',$compras),
  ocu_slide($banners['slide2']['id'],$banners['slide2']['url'],
    'Precios por volumen','Compra m\u00e1s, ahorra m\u00e1s',
    'Tarifas corporativas ajustadas al volumen de tu empresa. Reg\u00edstrate y descubre tu precio.',
    'Ver precios corporativos',$shop),
  ocu_slide($banners['slide3']['id'],$banners['slide3']['url'],
    'Bioseguridad y protecci\u00f3n','Todo para el cuidado de tu equipo',
    'Elementos de protecci\u00f3n personal y bioseguridad certificados, listos para despacho.',
    'Ver productos',$shop),
  ocu_slide($banners['slide4']['id'],$banners['slide4']['url'],
    'Cuenta empresarial','Registra tu empresa en minutos',
    'Accede a precios corporativos, historial de pedidos y recompra en un clic.',
    'Crear cuenta',get_permalink($map['mi-cuenta']),'Hablar con asesor',$contacto),
);

$slider=ocu_widget('xpro-hero-slider',array(
  'slide_items'=>$slides,
  'slider_height'=>array('unit'=>'px','size'=>460),
  'autoplay'=>'yes','autoplay_speed'=>5500,
  'dots'=>'yes','arrows'=>'yes',
  'title_typography_typography'=>'custom','title_typography_font_family'=>'Montserrat','title_typography_font_weight'=>'800','title_typography_font_size'=>array('unit'=>'px','size'=>44),
  'subtitle_typography_typography'=>'custom','subtitle_typography_font_family'=>'Poppins','subtitle_typography_font_weight'=>'600',
));

// Wrap in a container (boxed, with padding) so it aligns with the rest of the page
$section=ocu_container(array('content_width'=>'full','flex_direction'=>'column',
  'padding'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>true),
),array(ocu_inner(array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1240),'flex_direction'=>'column',
  'padding'=>array('unit'=>'px','top'=>'28','right'=>'20','bottom'=>'8','left'=>'20','isLinked'=>false)),array($slider))));

// Insert into home at position 1 (after hero)
$hid=52;
$data=get_post_meta($hid,'_elementor_data',true);
$decoded=json_decode($data,true);
array_splice($decoded,1,0,array($section));
update_post_meta($hid,'_elementor_data', wp_slash(wp_json_encode($decoded)));
if(class_exists('Elementor\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); $c=\Elementor\Core\Files\CSS\Post::create($hid); $c->update(); }
return array('carousel_added'=>true,'slides'=>count($slides),'new_section_count'=>count($decoded));
