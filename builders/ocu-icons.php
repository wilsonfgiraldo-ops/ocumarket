<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';

$sv = function($inner,$fill='none',$stroke='#90A427',$sw='2'){
  return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="'.$fill.'" stroke="'.$stroke.'" stroke-width="'.$sw.'" stroke-linecap="round" stroke-linejoin="round">'.$inner.'</svg>';
};

$icons = array(
 'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
 'arrow-ur'    => '<path d="M7 17L17 7M9 7h8v8"/>',
 'star'        => '<path d="M12 2l2.4 5 5.4.8-3.9 3.8.9 5.4L12 19.5 7.2 22l.9-5.4L4.2 12.8 9.6 12z"/>',
 'pin'         => '<path d="M12 21s-7-5.2-7-11a7 7 0 0 1 14 0c0 5.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
 'shield-check'=> '<path d="M9 12l2 2 4-4"/><path d="M21 12c0 5-3.5 8-9 9-5.5-1-9-4-9-9V6l9-3 9 3z"/>',
 'cart'        => '<path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 2-1.6L23 7H6"/><circle cx="10" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>',
 'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
 'plus'        => '<path d="M5 12h14M12 5v14"/>',
 'box'         => '<path d="M3 7l9-4 9 4-9 4z"/><path d="M3 7v10l9 4 9-4V7"/>',
 'card'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',
 'refresh'     => '<path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/>',
 'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/>',
 'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
 'globe'       => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
 'check'       => '<path d="M20 6L9 17l-5-5"/>',
 'search'      => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
 'chat'        => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
 'lock'        => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
 'users'       => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 7a3 3 0 0 1 0 6M21 20a6 6 0 0 0-4-5.6"/>',
 'clipboard'   => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M9 12l2 2 4-4"/>',
 'list'        => '<path d="M9 5H4v14h5M15 5h5v14h-5M9 5v14M15 5v14"/>',
 'help'        => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 4.5 1.5c0 1.5-2 2-2 3.5M12 17h.01"/>',
 'doc-shield'  => '<path d="M12 3l8 4v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V7z"/>',
 'building'    => '<path d="M8 8V6a4 4 0 0 1 8 0v2"/><path d="M6 8h12l-1 12H7z"/><path d="M10 12v4M14 12v4"/>',
 'chart'       => '<path d="M4 20l4-9 4 3 3-7 5 13z"/><path d="M4 20h16"/>',
 'spray'       => '<path d="M9 3h6l1 4H8z"/><path d="M8 7v3a4 4 0 0 0 8 0V7"/><path d="M12 14v5"/><rect x="9" y="19" width="6" height="2.5" rx="1"/>',
 'burger'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
 'medal'       => '<circle cx="12" cy="9" r="6"/><path d="M9 14l-2 7 5-3 5 3-2-7"/>',
);

$map = array();
foreach($icons as $name=>$inner){
  $r = ocu_upload_svg('ocu-'.$name.'.svg', $sv($inner));
  $map[$name] = $r;
}
// white variants for on-green usage
$white = array('check','pin','plus','arrow-right');
foreach($white as $name){
  $r = ocu_upload_svg('ocu-'.$name.'-w.svg', $sv($icons[$name],'none','#FFFFFF'));
  $map[$name.'-w'] = $r;
}
update_option('ocu_icon_map',$map);
return array('uploaded'=>count($map));
