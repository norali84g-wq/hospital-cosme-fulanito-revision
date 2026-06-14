<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Cosme Fulanito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-fondo-inicio:       #0d1b35;
            --color-fondo-inicio-fin:   #1a2744;
            --color-tarjeta-sede:       rgba(255, 255, 255, 0.07);
            --color-borde-sede:         rgba(255, 255, 255, 0.15);
            --color-tarjeta-hover:      rgba(255, 255, 255, 0.15);
            --color-borde-hover:        rgba(255, 255, 255, 0.4);
            --color-texto-blanco:       white;
            --color-texto-suave:        rgba(255, 255, 255, 0.5);
            --color-texto-minimo:       rgba(255, 255, 255, 0.35);
            --color-separador:          rgba(255, 255, 255, 0.1);
            --color-icono-central:      rgba(24, 95, 165, 0.3);
            --color-icono-quilmes:      rgba(59, 109, 17, 0.3);
            --color-icono-berazategui:  rgba(133, 79, 11, 0.3);

            --fuente-logo:          1.375rem;
            --fuente-titulo:        2rem;
            --fuente-subtitulo:     1rem;
            --fuente-nombre-sede:   1.125rem;
            --fuente-direccion:     0.8125rem;
            --fuente-estadistica:   0.75rem;
            --fuente-pie:           0.75rem;
        }

        body {
            background: linear-gradient(135deg,
                var(--color-fondo-inicio),
                var(--color-fondo-inicio-fin));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', sans-serif;
        }

        .pagina-inicio__cabecera {
            padding: 1.75rem 2.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .pagina-inicio__logo-icono {
            width: 3.25rem;
            height: 3.25rem;
            background: rgba(255, 255, 255, 0.1);
            border: 0.0625rem solid rgba(255, 255, 255, 0.15);
            border-radius: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--color-texto-blanco);
            flex-shrink: 0;
        }

        .pagina-inicio__logo-nombre {
            font-size: var(--fuente-logo);
            font-weight: 700;
            color: var(--color-texto-blanco);
            line-height: 1.2;
        }

        .pagina-inicio__logo-subtitulo {
            font-size: var(--fuente-estadistica);
            color: var(--color-texto-suave);
            margin-top: 0.25rem;
        }

        .pagina-inicio__cuerpo {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.25rem 3.75rem;
        }

        .pagina-inicio__titulo {
            font-size: var(--fuente-titulo);
            font-weight: 700;
            color: var(--color-texto-blanco);
            text-align: center;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025rem;
        }

        .pagina-inicio__subtitulo {
            font-size: var(--fuente-subtitulo);
            color: var(--color-texto-suave);
            text-align: center;
            margin-bottom: 2.75rem;
        }

        .pagina-inicio__grilla-sedes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            width: 100%;
            max-width: 42.5rem;
        }

        .tarjeta-sede {
            background: var(--color-tarjeta-sede);
            border: 0.0625rem solid var(--color-borde-sede);
            border-radius: 1rem;
            padding: 1.75rem 1.25rem 1.375rem;
            cursor: pointer;
            text-align: center;
            color: var(--color-texto-blanco);
            text-decoration: none;
            display: block;
            transition: all 0.2s ease;
            position: relative;
        }

        .tarjeta-sede:hover {
            background: var(--color-tarjeta-hover);
            border-color: var(--color-borde-hover);
            transform: translateY(-0.1875rem);
            color: var(--color-texto-blanco);
            text-decoration: none;
        }

        .tarjeta-sede__icono {
            width: 3.75rem;
            height: 3.75rem;
            border-radius: 1rem;
            margin: 0 auto 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.625rem;
        }

        .tarjeta-sede__icono--central {
            background: var(--color-icono-central);
        }

        .tarjeta-sede__icono--quilmes {
            background: var(--color-icono-quilmes);
        }

        .tarjeta-sede__icono--berazategui {
            background: var(--color-icono-berazategui);
        }

        .tarjeta-sede__nombre {
            font-size: var(--fuente-nombre-sede);
            font-weight: 600;
            margin-bottom: 0.375rem;
        }

        .tarjeta-sede__direccion {
            font-size: var(--fuente-direccion);
            color: var(--color-texto-suave);
            margin-bottom: 0.875rem;
        }

        .tarjeta-sede__estadisticas {
            display: flex;
            justify-content: center;
            gap: 0.875rem;
            padding-top: 0.875rem;
            border-top: 0.0625rem solid var(--color-separador);
        }

        .tarjeta-sede__estadistica-numero {
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--color-texto-blanco);
            display: block;
        }

        .tarjeta-sede__estadistica-label {
            font-size: var(--fuente-estadistica);
            color: var(--color-texto-minimo);
            display: block;
            margin-top: 0.0625rem;
        }

        .pagina-inicio__pie {
            padding: 1.25rem 2.5rem;
            text-align: center;
            font-size: var(--fuente-pie);
            color: rgba(255, 255, 255, 0.2);
            border-top: 0.0625rem solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body>

<header class="pagina-inicio__cabecera">
    <div class="pagina-inicio__logo-icono">
        <i class="bi bi-hospital"></i>
    </div>
    <div>
        <div class="pagina-inicio__logo-nombre">Hospital Cosme Fulanito</div>
        <div class="pagina-inicio__logo-subtitulo">Sistema de gestión interna</div>
    </div>
</header>

<main class="pagina-inicio__cuerpo">
    <h1 class="pagina-inicio__titulo">Bienvenidos</h1>
    <p class="pagina-inicio__subtitulo">Seleccioná tu sede para continuar</p>

    <div class="pagina-inicio__grilla-sedes">

        <a href="<?= site_url('sede/la_plata') ?>" class="tarjeta-sede">
            <div class="tarjeta-sede__icono tarjeta-sede__icono--central">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="tarjeta-sede__nombre">La Plata</div>
            <div class="tarjeta-sede__direccion">Av. 51 N° 1120</div>
            <div class="tarjeta-sede__estadisticas">
                <div>
                    <span class="tarjeta-sede__estadistica-numero">24</span>
                    <span class="tarjeta-sede__estadistica-label">médicos</span>
                </div>
                <div>
                    <span class="tarjeta-sede__estadistica-numero">80</span>
                    <span class="tarjeta-sede__estadistica-label">turnos hoy</span>
                </div>
            </div>
        </a>

        <a href="<?= site_url('sede/quilmes') ?>" class="tarjeta-sede">
            <div class="tarjeta-sede__icono tarjeta-sede__icono--quilmes">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="tarjeta-sede__nombre">Quilmes</div>
            <div class="tarjeta-sede__direccion">Av. Mitre 842</div>
            <div class="tarjeta-sede__estadisticas">
                <div>
                    <span class="tarjeta-sede__estadistica-numero">14</span>
                    <span class="tarjeta-sede__estadistica-label">médicos</span>
                </div>
                <div>
                    <span class="tarjeta-sede__estadistica-numero">45</span>
                    <span class="tarjeta-sede__estadistica-label">turnos hoy</span>
                </div>
            </div>
        </a>

        <a href="<?= site_url('sede/berazategui') ?>" class="tarjeta-sede">
            <div class="tarjeta-sede__icono tarjeta-sede__icono--berazategui">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="tarjeta-sede__nombre">Berazategui</div>
            <div class="tarjeta-sede__direccion">Calle 14 N° 3020</div>
            <div class="tarjeta-sede__estadisticas">
                <div>
                    <span class="tarjeta-sede__estadistica-numero">10</span>
                    <span class="tarjeta-sede__estadistica-label">médicos</span>
                </div>
                <div>
                    <span class="tarjeta-sede__estadistica-numero">30</span>
                    <span class="tarjeta-sede__estadistica-label">turnos hoy</span>
                </div>
            </div>
        </a>

    </div>
</main>

<footer class="pagina-inicio__pie">
    © 2025 Hospital Cosme Fulanito · Sistema de gestión interna · v1.0
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>