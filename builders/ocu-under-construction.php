<?php
/**
 * Plugin Name: Ocumarket - Interruptor En Construccion
 * Description: Muestra la pagina 'En construccion' como portada del sitio cuando esta activado. Interruptor en Ajustes > Lectura y en la barra de administracion.
 * Author: Ocumarket
 * Version: 1.0
 */
if(!defined('ABSPATH')) exit;

/* Registrar la opcion */
add_action('admin_init', function(){
  register_setting('reading','ocu_under_construction',array('type'=>'boolean','default'=>true));
  add_settings_field('ocu_under_construction_field','Modo "En construccion"', function(){
    $on=get_option('ocu_under_construction',true);
    echo '<label><input type="checkbox" name="ocu_under_construction" value="1" '.checked($on,true,false).'> Mostrar la pagina "En construccion" como portada del sitio</label>';
    echo '<p class="description">Cuando esta activo, los visitantes ven la landing de obras. Cuando lo desactivas, se muestra la Home real de Ocumarket.</p>';
  },'reading');
});

/* Aplicar: si esta activo, forzar la portada a la pagina En construccion */
add_action('template_redirect', function(){
  if( is_admin() ) return;
  if( ! is_front_page() && ! is_home() ) return;
  if( ! get_option('ocu_under_construction', true) ) return;
  $uc = (int) get_option('ocu_underconstruction_id');
  if( ! $uc ) return;
  // Si ya estamos viendo esa misma pagina, no hacer nada
  if( is_page($uc) ) return;
  wp_safe_redirect( get_permalink($uc) );
  exit;
});

/* Boton rapido en la barra de administracion */
add_action('admin_bar_menu', function($bar){
  if(!current_user_can('manage_options')) return;
  $on=get_option('ocu_under_construction',true);
  $bar->add_node(array(
    'id'=>'ocu-uc-toggle',
    'title'=> ($on?'🚧 En construccion: ON':'✅ Sitio: EN VIVO'),
    'href'=> wp_nonce_url(admin_url('admin-post.php?action=ocu_toggle_uc'),'ocu_uc'),
  ));
},100);

add_action('admin_post_ocu_toggle_uc', function(){
  if(!current_user_can('manage_options')||!wp_verify_nonce($_GET['_wpnonce']??'','ocu_uc')) wp_die('No autorizado');
  update_option('ocu_under_construction', get_option('ocu_under_construction',true)?false:true);
  wp_safe_redirect(wp_get_referer()?:admin_url());
  exit;
});
