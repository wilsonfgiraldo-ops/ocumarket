<?php
// Contenido HTML de las 4 paginas legales de Ocumarket. Guia base, editable.
// Estilos inline minimos + wrapper con clase para dar formato via CSS del tema.

$ocu_legal_wrap_open = '<div class="ocu-legal">';
$ocu_legal_wrap_close = '</div>';

// Fecha de actualizacion
$hoy = 'Julio de 2026';

// ============ 1. TRATAMIENTO DE DATOS PERSONALES ============
$ocu_tratamiento_datos = $ocu_legal_wrap_open.'
<p class="ocu-legal-intro">En cumplimiento de la Ley 1581 de 2012, el Decreto 1074 de 2015 y demás normas concordantes de la República de Colombia, <strong>OCUSERVIS S.A.S.</strong> (en adelante “Ocumarket” o “la Empresa”), identificada con NIT 805.017.950-7, establece la presente Política de Tratamiento de Datos Personales.</p>

<p><em>Última actualización: '.$hoy.'</em></p>

<h2>1. Responsable del tratamiento</h2>
<p>OCUSERVIS S.A.S., con domicilio en Colombia, es responsable del tratamiento de los datos personales recolectados a través del portal ocumarket.com.co y de sus canales comerciales. Para cualquier solicitud relacionada con datos personales puede escribir al correo de contacto dispuesto en este portal.</p>

<h2>2. Finalidad del tratamiento</h2>
<p>Los datos personales que usted suministra son tratados con las siguientes finalidades:</p>
<ul>
<li>Gestionar el registro de empresas y usuarios en el portal B2B.</li>
<li>Procesar pedidos, facturación, despachos y servicio postventa.</li>
<li>Gestionar cupos de crédito y condiciones comerciales.</li>
<li>Enviar información comercial, promociones y novedades de productos.</li>
<li>Dar cumplimiento a obligaciones legales, contables y tributarias.</li>
<li>Atender consultas, peticiones, quejas y reclamos.</li>
</ul>

<h2>3. Datos recolectados</h2>
<p>La Empresa puede recolectar datos de identificación (nombre, documento, cargo), datos de contacto (correo, teléfono, dirección), datos de la empresa que representa (razón social, NIT) y datos transaccionales derivados de su relación comercial.</p>

<h2>4. Derechos del titular</h2>
<p>Como titular de datos personales, usted tiene derecho a:</p>
<ul>
<li>Conocer, actualizar y rectificar sus datos personales.</li>
<li>Solicitar prueba de la autorización otorgada.</li>
<li>Ser informado sobre el uso dado a sus datos.</li>
<li>Presentar quejas ante la Superintendencia de Industria y Comercio.</li>
<li>Revocar la autorización y/o solicitar la supresión del dato cuando proceda.</li>
<li>Acceder de forma gratuita a sus datos personales.</li>
</ul>

<h2>5. Autorización</h2>
<p>Al registrarse y utilizar el portal, usted autoriza de manera previa, expresa e informada a OCUSERVIS S.A.S. para recolectar y tratar sus datos personales conforme a esta política.</p>

<h2>6. Procedimiento para ejercer sus derechos</h2>
<p>Puede ejercer sus derechos enviando una solicitud al correo de contacto del portal, indicando su nombre, datos de contacto y la solicitud concreta. La Empresa dará respuesta en los términos establecidos por la ley.</p>

<h2>7. Vigencia</h2>
<p>Esta política rige a partir de su publicación y permanece vigente mientras OCUSERVIS S.A.S. desarrolle su objeto social. Los datos se conservarán durante el tiempo necesario para cumplir las finalidades y las obligaciones legales aplicables.</p>

<p class="ocu-legal-note"><strong>Nota:</strong> Este documento es una guía base y debe ser revisado y validado por el área jurídica de la empresa antes de su uso definitivo.</p>
'.$ocu_legal_wrap_close;

update_option('ocu_legal_tratamiento',$ocu_tratamiento_datos);
return 'tratamiento de datos listo: '.strlen($ocu_tratamiento_datos).' chars';
