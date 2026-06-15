<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Google Analytics 4 — Hospital Cosme Fulanito -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-EKTL5RBBW0"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-EKTL5RBBW0');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Cosme Fulanito — Seleccionar sede</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --color-fondo: #1a2744;
        --color-fondo-fin: #0d1b35;
        --color-tarjeta: white;
        --color-boton: #1a2744;
        --fuente-base: 1rem;
        --fuente-pequena: 0.875rem;
        --fuente-chica: 0.75rem;
    }

    body {
        background: linear-gradient(135deg,
                var(--color-fondo),
                var(--color-fondo-fin));
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .selector-contenedor {
        width: 100%;
        max-width: 48rem;
        padding: 0 1rem;
    }

    .selector-cabecera {
        text-align: center;
        margin-bottom: 2rem;
    }

    .selector-cabecera__icono {
        width: 4rem;
        height: 4rem;
        background: rgba(255, 255, 255, 0.1);
        border: 0.0625rem solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: white;
        margin: 0 auto 1rem;
    }

    .selector-cabecera__titulo {
        font-size: 1.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0.25rem;
    }

    .selector-cabecera__subtitulo {
        font-size: var(--fuente-pequena);
        color: rgba(255, 255, 255, 0.5);
    }

    .selector-cabecera__usuario {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.1);
        border: 0.0625rem solid rgba(255, 255, 255, 0.2);
        border-radius: 1.25rem;
        padding: 0.375rem 1rem;
        font-size: var(--fuente-chica);
        color: rgba(255, 255, 255, 0.7);
        margin-top: 1rem;
    }

    .grilla-sedes {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .tarjeta-sede {
        background: white;
        border-radius: 1rem;
        padding: 2rem 1.5rem;
        text-align: center;
        text-decoration: none;
        display: block;
        transition: all 0.2s;
        border: 0.125rem solid transparent;
    }

    .tarjeta-sede:hover {
        transform: translateY(-0.375rem);
        box-shadow: 0 0.75rem 2rem rgba(0, 0, 0, 0.2);
        border-color: #8fcf4a;
        text-decoration: none;
    }

    .tarjeta-sede__icono {
        width: 4rem;
        height: 4rem;
        background: #E6F1FB;
        color: #185FA5;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 1rem;
    }

    .tarjeta-sede__nombre {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a2744;
        margin-bottom: 0.375rem;
    }

    .tarjeta-sede__direccion {
        font-size: var(--fuente-chica);
        color: #888780;
    }

    .tarjeta-sede__boton {
        display: inline-block;
        margin-top: 1rem;
        background: #1a2744;
        color: white;
        border-radius: 0.5rem;
        padding: 0.5rem 1.25rem;
        font-size: var(--fuente-pequena);
        font-weight: 500;
    }

    .tarjeta-sede:hover .tarjeta-sede__boton {
        background: #8fcf4a;
        color: #1a2744;
    }

    .selector-pie {
        text-align: center;
        font-size: var(--fuente-chica);
        color: rgba(255, 255, 255, 0.3);
    }

    .selector-pie a {
        color: rgba(255, 255, 255, 0.4);
        text-decoration: none;
    }

    .selector-pie a:hover {
        color: rgba(255, 255, 255, 0.7);
    }
    </style>
</head>

<body>

    <div class="selector-contenedor">

        <div class="selector-cabecera">
            <div class="selector-cabecera__icono">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="selector-cabecera__titulo">Hospital Cosme Fulanito</div>
            <div class="selector-cabecera__subtitulo">Seleccioná la sede donde vas a trabajar hoy</div>
            <div class="selector-cabecera__usuario">
                <i class="bi bi-person-circle"></i>
                <?= $nombre_usuario ?> <?= $apellido_usuario ?>
                &nbsp;·&nbsp;
                <?= ucfirst($rol_usuario) ?>
            </div>
        </div>

        <div class="grilla-sedes">
            <?php foreach ($sedes as $sede): ?>
            <a href="<?= site_url('selector_sede/elegir/' . $sede['id']) ?>" class="tarjeta-sede">
                <div class="tarjeta-sede__icono">
                    <i class="bi <?= $sede['icono'] ?>"></i>
                </div>
                <div class="tarjeta-sede__nombre"><?= $sede['nombre'] ?></div>
                <div class="tarjeta-sede__direccion"><?= $sede['direccion'] ?></div>
                <div class="tarjeta-sede__boton">Ingresar</div>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="selector-pie">
            <a href="<?= site_url('auth/salir') ?>">
                <i class="bi bi-box-arrow-left"></i>
                Cerrar sesión
            </a>
            &nbsp;&nbsp;·&nbsp;&nbsp;
            © 2025 Hospital Cosme Fulanito
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>