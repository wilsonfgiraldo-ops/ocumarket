<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';
// Branded placeholder images (SVG) in a few aspect ratios
function ocu_ph($w,$h,$label){
  return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$w.' '.$h.'"><rect width="'.$w.'" height="'.$h.'" fill="#EEE8D5"/><rect width="'.$w.'" height="'.$h.'" fill="#90A427" opacity="0.08"/><g fill="none" stroke="#90A427" stroke-width="6" opacity="0.5"><circle cx="'.($w/2-16).'" cy="'.($h/2-14).'" r="26"/><circle cx="'.($w/2+16).'" cy="'.($h/2-14).'" r="26"/></g><text x="50%" y="'.($h/2+44).'" text-anchor="middle" font-family="Montserrat,Arial" font-size="18" font-weight="700" fill="#74841E">'.$label.'</text></svg>';
}
$p=array();
$p['hero']    = ocu_upload_svg('ocu-ph-hero.svg',      ocu_ph(720,900,'Imagen'));
$p['wide']    = ocu_upload_svg('ocu-ph-wide.svg',      ocu_ph(720,560,'Imagen'));
$p['portrait']= ocu_upload_svg('ocu-ph-portrait.svg',  ocu_ph(560,740,'Imagen'));
$p['product'] = ocu_upload_svg('ocu-ph-product.svg',   ocu_ph(460,345,'Producto'));
update_option('ocu_ph_map',$p);
return array('placeholders'=>count($p));
