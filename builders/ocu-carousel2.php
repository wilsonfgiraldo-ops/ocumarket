<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
$banners=get_option('ocu_campaign_banners');
$map=get_option('ocu_page_map');
$shop=get_permalink(wc_get_page_id('shop'));
$contacto=get_permalink($map['contacto']);
$compras=get_permalink($map['compras-corporativas']);
$micuenta=get_permalink($map['mi-cuenta']);

// NOTE: use REAL accented characters (not \u escapes) so Xpro renders them correctly.
function ocu_slide2($bg_id,$bg_url,$subtitle,$title,$desc,$btn_txt,$btn_url,$btn2_txt,$btn2_url){
  $s=array(
    '_id'=>ocu_uid(),
    'slide_bg_background'=>'classic',
    'slide_bg_image'=>array('id'=>$bg_id,'url'=>$bg_url),
    'slide_bg_position'=>'center center','slide_bg_size'=>'cover',
    'slide_overlay_background'=>'classic','slide_overlay_color'=>'rgba(20,24,10,0.42)',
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
  ocu_slide2($banners['slide1']['id'],$banners['slide1']['url'],
    'Bienvenido a Ocumarket','Tu tienda B2B de insumos para operar',
    'Aseo, higiene, bioseguridad, EPP y dotación con precios corporativos y despacho a todo el país.',
    'Explorar catálogo',$shop,'Conocer más',$compras),
  ocu_slide2($banners['slide2']['id'],$banners['slide2']['url'],
    'Precios por volumen','Compra más, ahorra más',
    'Tarifas corporativas ajustadas al volumen de tu empresa. Regístrate y descubre tu precio.',
    'Ver precios corporativos',$shop,'',''),
  ocu_slide2($banners['slide3']['id'],$banners['slide3']['url'],
    'Bioseguridad y protección','Todo para el cuidado de tu equipo',
    'Elementos de protección personal y bioseguridad certificados, listos para despacho.',
    'Ver productos',$shop,'',''),
  ocu_slide2($banners['slide4']['id'],$banners['slide4']['url'],
    'Cuenta empresarial','Registra tu empresa en minutos',
    'Accede a precios corporativos, historial de pedidos y recompra en un clic.',
    'Crear cuenta',$micuenta,'Hablar con asesor',$contacto),
);

$GREEN='#90A427'; $GREEN_D='#74841E'; $DARK='#3C3C3B';
$slider=ocu_widget('xpro-hero-slider',array(
  'slide_items'=>$slides,
  'slider_height'=>array('unit'=>'px','size'=>440),
  // Loop + autoplay 3s
  'autoplay'=>'yes','autoplay_speed'=>3000,'loop'=>'yes','infinite'=>'yes','pause_on_hover'=>'yes','animation_speed'=>700,
  'dots'=>'yes','arrows'=>'yes','navigation'=>'both',
  // Typography brand
  'title_typography_typography'=>'custom','title_typography_font_family'=>'Montserrat','title_typography_font_weight'=>'800','title_typography_font_size'=>array('unit'=>'px','size'=>42),
  'title_color'=>'#FFFFFF',
  'subtitle_typography_typography'=>'custom','subtitle_typography_font_family'=>'Poppins','subtitle_typography_font_weight'=>'600','subtitle_typography_font_size'=>array('unit'=>'px','size'=>14),
  'subtitle_color'=>'#C9D137',
  'description_color'=>'rgba(255,255,255,0.92)','description_typography_typography'=>'custom','description_typography_font_family'=>'Poppins','description_typography_font_size'=>array('unit'=>'px','size'=>16),
  // Primary button = brand green pill
  'primary_button_typography_typography'=>'custom','primary_button_typography_font_family'=>'Poppins','primary_button_typography_font_weight'=>'600','primary_button_typography_font_size'=>array('unit'=>'px','size'=>15),
  'primary_button_text_color'=>'#FFFFFF','primary_button_background_color'=>$GREEN,
  'primary_button_hover_text_color'=>'#FFFFFF','primary_button_hover_background_color'=>$GREEN_D,
  'primary_button_border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'primary_button_padding'=>array('unit'=>'px','top'=>'13','right'=>'26','bottom'=>'13','left'=>'26','isLinked'=>false),
  // Secondary button = outline white pill
  'secondary_button_typography_typography'=>'custom','secondary_button_typography_font_family'=>'Poppins','secondary_button_typography_font_weight'=>'600','secondary_button_typography_font_size'=>array('unit'=>'px','size'=>15),
  'secondary_button_text_color'=>'#FFFFFF','secondary_button_background_color'=>'rgba(255,255,255,0.12)',
  'secondary_button_hover_text_color'=>$DARK,'secondary_button_hover_background_color'=>'#FFFFFF',
  'secondary_button_border_border'=>'solid','secondary_button_border_width'=>array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true),'secondary_button_border_color'=>'rgba(255,255,255,0.6)',
  'secondary_button_border_radius'=>array('unit'=>'px','top'=>'999','right'=>'999','bottom'=>'999','left'=>'999','isLinked'=>true),
  'secondary_button_padding'=>array('unit'=>'px','top'=>'13','right'=>'26','bottom'=>'13','left'=>'26','isLinked'=>false),
  // Dots/arrows color
  'dots_active_color'=>$GREEN,'dots_color'=>'rgba(255,255,255,0.6)',
  'arrows_color'=>'#FFFFFF','arrows_bg_color'=>'rgba(0,0,0,0.25)','arrows_hover_bg_color'=>$GREEN,
));

$section=ocu_container(array('content_width'=>'full','flex_direction'=>'column',
  'padding'=>array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>true),
),array(ocu_inner(array('content_width'=>'boxed','width'=>array('unit'=>'px','size'=>1240),'flex_direction'=>'column',
  'padding'=>array('unit'=>'px','top'=>'16','right'=>'20','bottom'=>'8','left'=>'20','isLinked'=>false)),array($slider))));

// Insert at position 0 (ABOVE the hero)
$hid=52;
$data=get_post_meta($hid,'_elementor_data',true);
$decoded=json_decode($data,true);
array_splice($decoded,0,0,array($section));
update_post_meta($hid,'_elementor_data', wp_slash(wp_json_encode($decoded)));
if(class_exists('Elementor\Plugin')){ \Elementor\Plugin::$instance->files_manager->clear_cache(); $c=\Elementor\Core\Files\CSS\Post::create($hid); $c->update(); }
return array('carousel_rebuilt'=>true,'position'=>'top (above hero)','slides'=>count($slides),'sections'=>count($decoded));
