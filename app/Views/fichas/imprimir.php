<!-- C:\xampp\htdocs\dai\app\Views\fichas\imprimir.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe de Admisibilidad - <?= $denuncia['no_denuncia'] ?></title>
    <style>
        @page {
            margin: 170px 40px 90px 40px;
        }
        
        body { 
            font-family: Arial, sans-serif; 
            font-size: 10px; 
            margin: 0;
            padding: 0;
        }
        
        h1 { 
            text-align: center; 
            font-size: 14px; 
            margin: 5px 0; 
            text-transform: uppercase;
        }
        
        h2 { 
            background: #e9ecef; 
            padding: 5px; 
            font-size: 11px; 
            margin-top: 15px; 
            margin-bottom: 5px;
            border-left: 3px solid #333;
        }
        
        h3 {
            font-size: 10px;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 10px; 
        }
        
        td, th { 
            border: 1px solid #333; 
            padding: 4px 6px; 
            font-size: 10px;
        }
        
        th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 15px; 
        }
        
        .firmas { 
            margin-top: 40px; 
        }
        
        .firma-box { 
            border-top: 1px solid #000; 
            width: 200px; 
            text-align: center; 
            padding-top: 5px;
            font-size: 9px;
            margin: 0 auto;
        }
        
        .texto { 
            text-align: justify; 
            font-size: 10px;
            line-height: 1.4;
        }
        
        .marca-agua {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(180, 180, 180, 0.25);
            font-weight: bold;
            text-transform: uppercase;
            z-index: -1000;
            white-space: nowrap;
            font-family: Arial, sans-serif;
        }
        
        /* Header PDF */
        .pdf-header {
            position: fixed;
            top: -140px;
            left: 0;
            right: 0;
            height: 130px;
            padding-bottom: 5px;
        }

        .pdf-header img {
            max-height: 70px;
            max-width: 500px;
        }
        
        /* Footer PDF */
        .pdf-footer {
            position: fixed;
            bottom: -80px;
            left: 0;
            right: 0;
            height: 70px;
            border-top: 1px solid #0dcaf0;
            padding-top: 5px;
            font-size: 9px;
        }

        .pdf-footer img {
            max-height: 50px;
            width: 100%;
        }
        
        .page-number:after {
            content: counter(page) " de " counter(pages);
        }
    </style>
</head>
<body>

<!-- ✅ MARCA DE AGUA -->
<?php if ($marca_agua_activa && !empty($marca_agua)): ?>
<div class="marca-agua"><?= esc($marca_agua) ?></div>
<?php endif; ?>

<!-- ✅ HEADER REPETITIVO -->
<header class="pdf-header">
    <?php if (!empty($logo_header_base64)): ?>
        <div style="text-align: left;">
            <img src="<?= $logo_header_base64 ?>" alt="Logo" style="max-height: 100px; max-width: 750px;">
        </div>
    <?php endif; ?>
    <div style="text-align: left; margin-top: 5px;">
        <div style="color: #141414; font-size: 14px; font-weight: bold; text-transform: uppercase;">
            <?= $pdf_config['nombre_institucion'] ?>
        </div>
        <div style="color: #5e5e5e; font-size: 11px; font-weight: bold;">
            <?= $pdf_config['texto_header'] ?>
        </div>
    </div>
</header>

<!-- ✅ FOOTER REPETITIVO -->
<footer class="pdf-footer">
    <?php if (!empty($logo_footer_base64)): ?>
        <img src="<?= $logo_footer_base64 ?>" alt="Logo Footer" style="max-height: 50px; max-width: 100%;">
    <?php endif; ?>

</footer>

<!-- ✅ CONTENIDO -->
<div class="header">
    <h1>INFORME DE ADMISIBILIDAD DENUNCIA ADMINISTRATIVA</h1>
    <p style="font-size: 12px;"><strong><?= $denuncia['no_denuncia'] ?></strong></p>
</div>

<h2>I. INFORMACIÓN DE LA DENUNCIA</h2>
<table>
    <tr>
        <td><strong>No. Denuncia:</strong> <?= $denuncia['no_denuncia'] ?></td>
        <td><strong>Fecha CIN:</strong> <?= $denuncia['fecha_ingreso_cin'] ? date('d/m/Y', strtotime($denuncia['fecha_ingreso_cin'])) : 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>Canal:</strong> <?= $canales[$denuncia['canal_ingreso']] ?? $denuncia['canal_ingreso'] ?></td>
        <td><strong>Medio:</strong> <?= $notificacion_label ?></td>
    </tr>
    <tr>
        <td><strong>Tipo:</strong> <?= ucwords(str_replace('_', ' ', $ficha['tipo_denuncia'])) ?></td>
        <td><strong>Fecha posible infracción:</strong> <?= $ficha['fecha_posible_infraccion'] ? date('d/m/Y', strtotime($ficha['fecha_posible_infraccion'])) : 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>Cumple requisitos:</strong> <?= $denuncia['cumple_requisitos'] ? 'SÍ' : 'NO' ?></td>
        <td><strong>Resultado análisis:</strong> <?= $ficha['resultado_analisis'] ?? 'N/A' ?></td>
    </tr>
    <tr>
        <td><strong>No. Trámite:</strong> <?= $denuncia['no_tramite'] ?: 'N/A' ?></td>
        <td><strong>Fecha Trámite:</strong> <?= $ficha['fecha_tramite'] ? date('d/m/Y', strtotime($ficha['fecha_tramite'])) : 'N/A' ?></td>
    </tr>
</table>

<h2>II. DETALLE DE LA DENUNCIA</h2>
<p class="texto"><?= nl2br(esc($ficha['detalle_denuncia'] ?? '')) ?></p>

<h2>III. CUMPLIMIENTO DE REQUISITOS</h2>
<table>
    <tr><th style="width:5%">#</th><th style="width:35%">Requisito</th><th style="width:8%">SI</th><th style="width:8%">NO</th><th style="width:44%">Detalle</th></tr>
    <?php
    $requisitos = $ficha['requisitos'] ?? [];
    $lista = [
        1 => 'Identifica al denunciado como servidor del SRI',
        2 => 'Descripción clara de los hechos',
        3 => 'Fecha, periodo y lugar de los hechos',
        4 => 'Proporciona evidencia o pruebas',
        5 => 'Denunciante sustanciador',
        6 => 'Datos del denunciante',
        7 => 'Requerimiento de información adicional'
    ];
    foreach ($lista as $num => $texto):
        $req = $requisitos['req_' . $num] ?? [];
        $cumple = !empty($req['cumple']);
        
        $detalleCompleto = $req['detalle'] ?? '';
        
        // Ítem 1: Datos del servidor
        if ($num == 1 && !empty($req['servidor']['nombre'])) {
            $detalleCompleto .= '<br><strong>Nombre:</strong> ' . ($req['servidor']['nombre'] ?? '');
            $detalleCompleto .= '<br><strong>Cargo:</strong> ' . ($req['servidor']['cargo'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Jurisdicción:</strong> ' . ($req['servidor']['jurisdiccion'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Departamento:</strong> ' . ($req['servidor']['departamento'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Unidad:</strong> ' . ($req['servidor']['unidad'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Tipo de Vinculación:</strong> ' . ($req['servidor']['tipo_vinculacion'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Fecha de ingreso al SRI:</strong> ' . ($req['servidor']['fecha_ingreso_sri'] ?? 'N/A');
        }
        
        // Ítem 6: Datos del denunciante
        if ($num == 6 && !empty($req['denunciante']['nombre'])) {
            $detalleCompleto .= '<br><strong>Nombre:</strong> ' . ($req['denunciante']['nombre'] ?? '');
            $detalleCompleto .= '<br><strong>Cédula/RUC:</strong> ' . ($req['denunciante']['cedula'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Email:</strong> ' . ($req['denunciante']['email'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Teléfono:</strong> ' . ($req['denunciante']['telefono'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Dirección:</strong> ' . ($req['denunciante']['direccion'] ?? 'N/A');
        }
        
        // Ítem 7: Requerimiento
        if ($num == 7 && !empty($req['requerimiento']['medio'])) {
            $detalleCompleto .= '<br><strong>Medio:</strong> ' . ($req['requerimiento']['medio'] ?? '');
            $detalleCompleto .= '<br><strong>Fecha/Hora:</strong> ' . ($req['requerimiento']['fecha_hora'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>N° Intentos:</strong> ' . ($req['requerimiento']['intentos'] ?? 'N/A');
            $detalleCompleto .= '<br><strong>Datos adicionales:</strong> ' . ($req['requerimiento']['datos_adicionales'] ?? 'N/A');
        }
    ?>
    <tr>
        <td style="vertical-align:top; text-align:center"><?= $num ?></td>
        <td style="vertical-align:top"><?= $texto ?></td>
        <td style="text-align:center; vertical-align:top"><?= $cumple ? 'X' : '' ?></td>
        <td style="text-align:center; vertical-align:top"><?= !$cumple ? 'X' : '' ?></td>
        <td style="vertical-align:top"><?= $detalleCompleto ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>IV. ANÁLISIS DE LA INFRACCIÓN</h2>
<table>
    <tr>
        <td style="width:30%"><strong>Tipo de infracción:</strong></td>
        <td><?= ucfirst($ficha['tipo_infraccion'] ?? 'N/A') ?></td>
    </tr>
    <tr>
        <td><strong>Normativas:</strong></td>
        <td>
            <?php if (!empty($ficha['normativas'])): ?>
                <?= implode(', ', array_map(function($n) { return $n['nombre'] . ' - ' . $n['articulo']; }, $ficha['normativas'])) ?>
            <?php else: ?>
                N/A
            <?php endif; ?>
        </td>
    </tr>
</table>

<h2>V. ANÁLISIS DE LA INFORMACIÓN</h2>
<p class="texto"><?= nl2br(esc($ficha['analisis_informacion'] ?? '')) ?></p>

<h2>VI. CONCLUSIÓN DEL ANÁLISIS</h2>
<p class="texto"><?= nl2br(esc($ficha['conclusion_analisis'] ?? '')) ?></p>

<h2>VII. RESULTADO DE LA ADMISIBILIDAD</h2>
<p style="text-align:center; font-size:14px; font-weight:bold; padding: 10px; border: 2px solid #333;">
    <?= $ficha['resultado_admisibilidad'] == 'admisible' ? ' ADMISIBLE' : ' NO ADMISIBLE' ?>
</p>

<!-- Firmas -->
<div class="firmas">
    <table style="border: none;">
        <tr>
            <td style="border:none; text-align:center; width:50%; vertical-align: bottom;">
                <div class="firma-box">
                    <strong>Servidor Responsable</strong><br>
                    <?= (!empty($firmante_servidor) ? $firmante_servidor['nombre'] . ' ' . $firmante_servidor['apellido'] : ($creador ? $creador['nombre'] . ' ' . $creador['apellido'] : 'No asignado')) ?><br>
                    Fecha: <?= $ficha['firma_servidor_fecha'] ? date('d/m/Y', strtotime($ficha['firma_servidor_fecha'])) : '_________' ?>
                </div>
            </td>
            <td style="border:none; text-align:center; width:50%; vertical-align: bottom;">
                <div class="firma-box">
                    <strong>Aprobado por</strong><br>
                    <?= (!empty($firmante_jefe) ? $firmante_jefe['nombre'] . ' ' . $firmante_jefe['apellido'] : '____________________') ?><br>
                    Fecha: <?= $ficha['firma_jefe_fecha'] ? date('d/m/Y', strtotime($ficha['firma_jefe_fecha'])) : '_________' ?>
                </div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>