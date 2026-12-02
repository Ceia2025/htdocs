<?php require_once __DIR__ . '/../../helper/certificado_alumno_regular_helper.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Certificado de Matrícula</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11.5px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .page {
            margin: 28px 45px 0 45px;
        }

        /* ── ENCABEZADO 3 LOGOS ── */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 24px;
        }

        .header-left {
            display: table-cell;
            width: 28%;
            vertical-align: top;
        }

        .header-center {
            display: table-cell;
            width: 30%;
            vertical-align: top;
            text-align: center;
        }

        .header-right {
            display: table-cell;
            width: 28%;
            vertical-align: top;
            text-align: right;
        }

        .header img {
            height: 68px;
            width: auto;
        }

        .header-center img {
            height: 28px;
            width: auto;
            display: block;
            margin: -29px auto 0;
        }

        /* ── TÍTULO ── */
        .cert-titulo {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 26px;
            letter-spacing: 0.5px;
        }

        /* ── CUERPO ── */
        .cert-body {
            text-align: justify;
            line-height: 1.85;
            font-size: 11.5px;
            margin-bottom: 14px;
        }

        .cert-body p {
            margin-bottom: 8px;
        }

        .bold {
            font-weight: bold;
        }

        /* ── CIERRE ── */
        .cert-cierre {
            text-align: justify;
            line-height: 1.7;
            font-size: 11.5px;
        }

        /* ── FIRMA (imagen del template) ── */
        .firma-wrap {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 8px;
        }

        .firma-wrap img {
            height: 160px;
            width: auto;
            display: block;
            margin: 0 auto;
        }

        /* ── FECHA ── */
        .fecha {
            margin-top: 28px;
            font-size: 11.5px;
            font-weight: bold;
        }

        /* ── PIE DE PÁGINA ── */
        .pie-pagina {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
        }

        .pie-pagina img {
            width: 100%;
            display: block;
        }
    </style>
</head>

<body>

    <?php
    // ── Recursos e info del alumno (centralizados en el helper) ──
    $img = certImagenes();
    $a = certDatosAlumno([
        'nombre' => $nombre ?? '',
        'apepat' => $apepat ?? '',
        'apemat' => $apemat ?? '',
        'run' => $run ?? '',
        'codver' => $codver ?? '',
        'sexo' => $sexo ?? '',
    ]);
    $cursoInfo    = certCursoTexto($curso ?? '', $especialidad ?? '');
    $curso        = $cursoInfo['curso'];
    $especialidad = $cursoInfo['especialidad'];

    // Tratamiento "Don" / "Doña" (si el helper no lo resuelve, genérico)
    $tratamiento = trim($a['tratamiento'] ?? '');
    $tratamiento = $tratamiento !== ''
        ? mb_strtoupper(mb_substr($tratamiento, 0, 1)) . mb_substr($tratamiento, 1)
        : 'Don (ña)';

    // Nombre en formato Título: "Angélica María Cisterna Mena"
    $nombreTitulo = mb_convert_case(mb_strtolower(trim($a['nombreCompleto'])), MB_CASE_TITLE, 'UTF-8');

    // ── Fechas ──
    $fechaTexto = certFechaLarga($fecha ?? ($_GET['fecha'] ?? null));
    $nacTexto = certFechaNacimiento($alumno['fechanac'] ?? $fechanac ?? '');

    // ── Motivo ──
    $motivoTexto = ucfirst(trim($motivo ?? '') ?: 'los fines que estime conveniente');
    ?>

    <!-- ══ PIE (fixed) ══ -->
    <div class="pie-pagina">
        <img src="<?= $img['pie'] ?>" alt="Pie de página">
    </div>

    <div class="page">

        <!-- ══ ENCABEZADO ══ -->
        <div class="header">
            <div class="header-left"> <img src="<?= $img['logo1'] ?>" alt="Educación Pública"></div>
            <div class="header-center"> <img src="<?= $img['logo2'] ?>" alt="Los Álamos"></div>
            <div class="header-right"> <img src="<?= $img['logo3'] ?>" alt="CEIA"></div>
        </div>

        <!-- ══ TÍTULO ══ -->
        <div class="cert-titulo">Certificado de Matrícula</div>

        <!-- ══ CUERPO ══ -->
        <div class="cert-body">
            <p>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Certifico que <?= htmlspecialchars($tratamiento) ?>:
                <span class="bold"><?= htmlspecialchars($nombreTitulo) ?>.</span>
                Run <span class="bold"><?= htmlspecialchars($a['runCompleto']) ?></span>,
                <?php if (!empty($nacTexto)): ?>
                    nacido (a) el <span class="bold"><?= $nacTexto ?></span>,
                <?php endif ?>
                se encuentra matriculado (a) en
                <span class="bold"><?= htmlspecialchars($curso ?? '') ?></span><?php if (!empty($especialidad)): ?>,
                    en la especialidad de
                    <span class="bold">"<?= htmlspecialchars($especialidad) ?>"</span><?php endif ?>,
                del Año Escolar <span class="bold"><?= (int) ($anio ?? 0) ?></span>,
                <?php if (!empty($numero_matricula)): ?>
                    bajo el registro de matrícula
                    <span class="bold">N.º <?= htmlspecialchars($numero_matricula) ?></span>,
                <?php endif ?>
                del Centro de Educación Integrada de Adultos
                <span class="bold">"Juanita Zúñiga Fuentes"</span>,
                Establecimiento Dependiente del Servicio Local de Educación Pública Los Álamos,
                Decreto Cooperador <span class="bold">N.º 3290 / 81</span>
                del Ministerio de Educación.
            </p>
        </div>

        <!-- ══ CIERRE ══ -->
        <div class="cert-cierre">
            Se extiende el presente certificado para ser presentado por el interesado en:
            <span class="bold"><?= htmlspecialchars($motivoTexto) ?>.</span>
        </div>

        <!-- ══ FIRMA ══ -->
        <div class="firma-wrap">
            <img src="<?= $img['timbre'] ?>" alt="Firma Director">
        </div>

        <!-- ══ FECHA ══ -->
        <div class="fecha">
            <p><?= ucfirst($fechaTexto) ?></p>
        </div>

    </div><!-- /page -->

</body>

</html>