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
            --color-fondo:              #f0f2f5;
            --color-barra-superior:     #1a2744;
            --color-menu-lateral:       #1a2744;
            --color-item-hover:         rgba(255, 255, 255, 0.05);
            --color-item-activo:        rgba(99, 153, 34, 0.18);
            --color-texto-activo:       #8fcf4a;
            --color-borde-activo:       #8fcf4a;
            --color-texto-menu:         rgba(255, 255, 255, 0.55);
            --color-etiqueta-seccion:   rgba(255, 255, 255, 0.28);
            --color-input-buscador:     rgba(255, 255, 255, 0.1);
            --color-alerta:             #e24b4a;
            --color-avatar-fondo:       #2d5016;
            --color-avatar-texto:       #8fcf4a;

            --alto-barra-superior:  3.25rem;
            --ancho-menu-lateral:   13.125rem;

            --fuente-base:      1rem;
            --fuente-pequena:   0.875rem;
            --fuente-chica:     0.75rem;
            --fuente-minima:    0.625rem;
        }

        body {
            background: var(--color-fondo);
            font-family: 'Segoe UI', sans-serif;
            font-size: var(--fuente-base);
        }

        .barra-superior {
            height: var(--alto-barra-superior);
            background: var(--color-barra-superior);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            gap: 1rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .barra-superior__logo {
            font-size: var(--fuente-pequena);
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .barra-superior__logo:hover {
            color: white;
            text-decoration: none;
        }

        .barra-superior__buscador {
            flex: 1;
            max-width: 21.25rem;
            margin: 0 auto;
            position: relative;
        }

        .barra-superior__input {
            width: 100%;
            border: none;
            border-radius: 0.5rem;
            padding: 0.375rem 0.75rem 0.375rem 2.125rem;
            font-size: var(--fuente-pequena);
            background: var(--color-input-buscador);
            color: white;
        }

        .barra-superior__input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .barra-superior__input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.18);
        }

        .barra-superior__icono-buscar {
            position: absolute;
            left: 0.625rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
        }

        .barra-superior__acciones {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-left: auto;
        }

        .barra-superior__sede {
            background: rgba(255, 255, 255, 0.12);
            border: 0.0625rem solid rgba(255, 255, 255, 0.2);
            border-radius: 1.25rem;
            padding: 0.25rem 0.75rem;
            font-size: var(--fuente-chica);
            color: white;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .barra-superior__boton-icono {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            position: relative;
            text-decoration: none;
        }

        .barra-superior__boton-icono:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .barra-superior__contador-alertas {
            position: absolute;
            top: 0.125rem;
            right: 0.125rem;
            width: 0.875rem;
            height: 0.875rem;
            background: var(--color-alerta);
            border-radius: 50%;
            font-size: 0.5rem;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .menu-lateral {
            width: var(--ancho-menu-lateral);
            background: var(--color-menu-lateral);
            position: fixed;
            top: var(--alto-barra-superior);
            left: 0;
            bottom: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            z-index: 99;
        }

        .menu-lateral__etiqueta-seccion {
            font-size: var(--fuente-minima);
            font-weight: 600;
            color: var(--color-etiqueta-seccion);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.625rem 0.875rem 0.25rem;
        }

        .menu-lateral__item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4375rem 0.875rem;
            font-size: var(--fuente-pequena);
            color: var(--color-texto-menu);
            text-decoration: none;
            border-left: 0.125rem solid transparent;
            transition: all 0.15s;
        }

        .menu-lateral__item:hover {
            background: var(--color-item-hover);
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
        }

        .menu-lateral__item--activo {
            background: var(--color-item-activo);
            color: var(--color-texto-activo);
            border-left-color: var(--color-borde-activo);
        }

        .menu-lateral__icono {
            font-size: 1rem;
            width: 1.125rem;
        }

        .menu-lateral__pie {
            padding: 0.75rem 0.875rem;
            border-top: 0.0625rem solid rgba(255, 255, 255, 0.08);
        }

        .menu-lateral__usuario {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .menu-lateral__avatar {
            width: 1.875rem;
            height: 1.875rem;
            border-radius: 50%;
            background: var(--color-avatar-fondo);
            color: var(--color-avatar-texto);
            font-size: 0.6875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-lateral__nombre-usuario {
            font-size: var(--fuente-chica);
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
        }

        .menu-lateral__rol-usuario {
            font-size: var(--fuente-minima);
            color: rgba(255, 255, 255, 0.35);
        }

        .contenido-principal {
            margin-left: var(--ancho-menu-lateral);
            margin-top: var(--alto-barra-superior);
            padding: 1.25rem;
            min-height: calc(100vh - var(--alto-barra-superior));
        }

        .pie-pagina {
            margin-left: var(--ancho-menu-lateral);
            padding: 0.75rem 1.25rem;
            background: white;
            border-top: 0.0625rem solid #d3d1c7;
            display: flex;
            justify-content: space-between;
            font-size: var(--fuente-chica);
            color: #888780;
        }

        .cabecera-pagina {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .cabecera-pagina__titulo {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a2744;
            margin-bottom: 0.25rem;
        }

        .cabecera-pagina__subtitulo {
            font-size: var(--fuente-pequena);
            color: #888780;
        }

        .grilla-opciones {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            max-width: 50rem;
        }

        .tarjeta-opcion {
            background: white;
            border: 0.0625rem solid #d3d1c7;
            border-radius: 0.75rem;
            padding: 2rem 1.5rem;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: all 0.15s;
        }

        .tarjeta-opcion:hover {
            border-color: #185FA5;
            transform: translateY(-0.25rem);
            text-decoration: none;
            box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.08);
        }

        .tarjeta-opcion__icono {
            width: 4rem;
            height: 4rem;
            border-radius: 1rem;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
        }

        .tarjeta-opcion__icono--urgente {
            background: #FCEBEB;
            color: #A32D2D;
        }

        .tarjeta-opcion__icono--consulta {
            background: #E6F1FB;
            color: #185FA5;
        }

        .tarjeta-opcion__icono--personal {
            background: #EAF3DE;
            color: #3B6D11;
        }

        .tarjeta-opcion__nombre {
            font-size: 1rem;
            font-weight: 600;
            color: #1a2744;
            margin-bottom: 0.5rem;
        }

        .tarjeta-opcion__descripcion {
            font-size: var(--fuente-pequena);
            color: #888780;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="barra-superior">
    <a href="<?= base_url() ?>" class="barra-superior__logo">
        <i class="bi bi-hospital"></i>
        Hospital Cosme Fulanito
    </a>

    <div class="barra-superior__buscador">
        <i class="bi bi-search barra-superior__icono-buscar"></i>
        <input type="text"
               class="barra-superior__input"
               placeholder="Buscar paciente, turno, médico...">
    </div>

    <div class="barra-superior__acciones">
        <div class="barra-superior__sede">
            <i class="bi bi-geo-alt"></i>
            <?= isset($sede) ? $sede : 'Sin sede' ?>
        </div>

        <a href="#" class="barra-superior__boton-icono">
            <i class="bi bi-bell"></i>
            <span class="barra-superior__contador-alertas">3</span>
        </a>

        <a href="#" class="barra-superior__boton-icono">
            <i class="bi bi-person-circle"></i>
        </a>
    </div>
</div>