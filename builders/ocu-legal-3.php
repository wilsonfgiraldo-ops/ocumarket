<?php
$hoy='Julio de 2026';
$w='<div class="ocu-legal">';
$c='</div>';

$ocu_terminos = $w.'
<p class="ocu-legal-intro">Los presentes Términos y Condiciones regulan el acceso y uso del portal <strong>ocumarket.com.co</strong>, operado por OCUSERVIS S.A.S. (NIT 805.017.950-7). Al acceder y utilizar el portal, usted acepta estos términos en su totalidad.</p>

<p><em>Última actualización: '.$hoy.'</em></p>

<h2>1. Objeto</h2>
<p>El portal ofrece una plataforma de comercio electrónico B2B para la comercialización de insumos, productos de aseo, higiene, bioseguridad, elementos de protección personal y dotación a empresas.</p>

<h2>2. Uso del portal</h2>
<p>El portal está dirigido a empresas y personas autorizadas para realizar compras institucionales. El usuario se compromete a suministrar información veraz y a utilizar el portal conforme a la ley y a estos términos.</p>

<h2>3. Cuenta de usuario</h2>
<p>El usuario es responsable de mantener la confidencialidad de sus credenciales de acceso y de todas las actividades realizadas desde su cuenta. Cualquier uso no autorizado debe ser reportado de inmediato.</p>

<h2>4. Propiedad intelectual</h2>
<p>Todos los contenidos del portal (marcas, logotipos, textos, imágenes y diseños) son propiedad de OCUSERVIS S.A.S. o de sus titulares y están protegidos por la legislación de propiedad intelectual. Queda prohibida su reproducción sin autorización.</p>

<h2>5. Disponibilidad de productos y precios</h2>
<p>La disponibilidad de productos y los precios están sujetos a cambios sin previo aviso. Ocumarket realiza sus mejores esfuerzos para mantener la información actualizada, pero no garantiza la ausencia de errores tipográficos o de disponibilidad.</p>

<h2>6. Limitación de responsabilidad</h2>
<p>Ocumarket no será responsable por daños derivados del uso o imposibilidad de uso del portal, salvo en los casos previstos por la ley. El portal se ofrece “tal cual”, sujeto a disponibilidad técnica.</p>

<h2>7. Enlaces a terceros</h2>
<p>El portal puede contener enlaces a sitios de terceros. Ocumarket no se responsabiliza por el contenido ni las políticas de dichos sitios.</p>

<h2>8. Protección de datos</h2>
<p>El tratamiento de los datos personales se rige por la Política de Tratamiento de Datos Personales y la Política de Privacidad publicadas en este portal.</p>

<h2>9. Modificaciones</h2>
<p>Ocumarket se reserva el derecho de modificar estos términos en cualquier momento. Las modificaciones entrarán en vigencia desde su publicación en el portal.</p>

<h2>10. Ley aplicable y jurisdicción</h2>
<p>Estos términos se rigen por las leyes de la República de Colombia. Cualquier controversia se someterá a la jurisdicción de los jueces competentes del país.</p>

<p class="ocu-legal-note"><strong>Nota:</strong> Este documento es una guía base y debe ser revisado y validado por el área jurídica de la empresa antes de su uso definitivo.</p>
'.$c;

update_option('ocu_legal_terminos',$ocu_terminos);
return 'terminos y condiciones listo';
