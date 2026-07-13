<?php
if(!defined('ABSPATH')) exit;
require_once WP_CONTENT_DIR.'/novamira-sandbox/ocu-lib.php';

// Logo symbol (interlocking circles) - header variant
$logo = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 40"><circle cx="23" cy="20" r="15" fill="none" stroke="#90A427" stroke-width="6"/><circle cx="41" cy="20" r="15" fill="none" stroke="#C9D137" stroke-width="6"/></svg>';
// Full logo lockup with wordmark (header)
$lockup = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 260 44"><circle cx="23" cy="22" r="15" fill="none" stroke="#90A427" stroke-width="6"/><circle cx="41" cy="22" r="15" fill="none" stroke="#C9D137" stroke-width="6"/><text x="70" y="29" font-family="Montserrat,Arial,sans-serif" font-size="26" font-weight="900" fill="#3C3C3B">Ocu<tspan fill="#90A427">market</tspan></text></svg>';
// Full logo lockup - inverse (footer/dark)
$lockup_inv = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 260 44"><circle cx="23" cy="22" r="15" fill="none" stroke="#C9D137" stroke-width="6"/><circle cx="41" cy="22" r="15" fill="none" stroke="#90A427" stroke-width="6"/><text x="70" y="29" font-family="Montserrat,Arial,sans-serif" font-size="26" font-weight="900" fill="#FFFFFF">Ocu<tspan fill="#C9D137">market</tspan></text></svg>';
// social icons
$li = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM3 9h4v12H3zM9 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05C20.4 8.65 21 11 21 14.1V21h-4v-6.1c0-1.45-.03-3.3-2-3.3-2 0-2.3 1.57-2.3 3.2V21H9z"/></svg>';
$fb = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5H17V3.6c-.3-.04-1.3-.13-2.46-.13-2.43 0-4.1 1.48-4.1 4.21V9.9H7.7V13h2.74v8z"/></svg>';
$ig = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>';
$yt = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-2-.2-3.2-.4-3.9a2.5 2.5 0 0 0-1.7-1.7C18.7 6 12 6 12 6s-6.7 0-7.9.4A2.5 2.5 0 0 0 2.4 8.1C2.2 8.8 2 10 2 12s.2 3.2.4 3.9a2.5 2.5 0 0 0 1.7 1.7C5.3 18 12 18 12 18s6.7 0 7.9-.4a2.5 2.5 0 0 0 1.7-1.7c.2-.7.4-1.9.4-3.9zM10 15V9l5 3z"/></svg>';

$b = array();
$b['logo']       = ocu_upload_svg('ocu-logo-symbol.svg',$logo);
$b['lockup']     = ocu_upload_svg('ocu-logo-lockup.svg',$lockup);
$b['lockup_inv'] = ocu_upload_svg('ocu-logo-lockup-inv.svg',$lockup_inv);
$b['linkedin']   = ocu_upload_svg('ocu-social-linkedin.svg',$li);
$b['facebook']   = ocu_upload_svg('ocu-social-facebook.svg',$fb);
$b['instagram']  = ocu_upload_svg('ocu-social-instagram.svg',$ig);
$b['youtube']    = ocu_upload_svg('ocu-social-youtube.svg',$yt);
update_option('ocu_brand_map',$b);
return array('brand_uploaded'=>count($b));
