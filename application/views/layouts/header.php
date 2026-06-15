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
    <title>Hospital Cosme Fulanito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --color-fondo: #f0f2f5;
        --color-barra-superior: #1a2744;
        --color-menu-lateral: #1a2744;
        --color-item-hover: rgba(255, 255, 255, 0.05);
        --color-item-activo: rgba(99, 153, 34, 0.18);
        --color-texto-activo: #8fcf4a;
        --color-borde-activo: #8fcf4a;
        --color-texto-menu: rgba(255, 255, 255, 0.55);
        --color-etiqueta-seccion: rgba(255, 255, 255, 0.28);
        --color-input-buscador: rgba(255, 255, 255, 0.1);
        --color-alerta: #e24b4a;
        --color-avatar-fondo: #2d5016;
        --color-avatar-texto: #8fcf4a;

        --alto-barra-superior: 3.25rem;
        --ancho-menu-lateral: 13.125rem;

        --fuente-base: 1rem;
        --fuente-pequena: 0.875rem;
        --fuente-chica: 0.75rem;
        --fuente-minima: 0.625rem;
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

    .grilla-kpis {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .tarjeta-kpi {
        background: white;
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.75rem;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .tarjeta-kpi__icono {
        width: 3rem;
        height: 3rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.375rem;
        flex-shrink: 0;
    }

    .tarjeta-kpi__icono--azul {
        background: #E6F1FB;
        color: #185FA5;
    }

    .tarjeta-kpi__icono--verde {
        background: #EAF3DE;
        color: #3B6D11;
    }

    .tarjeta-kpi__icono--rojo {
        background: #FCEBEB;
        color: #A32D2D;
    }

    .tarjeta-kpi__numero {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a2744;
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .tarjeta-kpi__etiqueta {
        font-size: var(--fuente-chica);
        color: #888780;
    }

    .grilla-panel {
        display: grid;
        grid-template-columns: 1fr 18.75rem;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .columna-lateral {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .panel-cuadro {
        background: white;
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.75rem;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .panel-cuadro:last-child {
        margin-bottom: 0;
    }

    .panel-cuadro__cabecera {
        padding: 0.875rem 1rem;
        border-bottom: 0.0625rem solid #d3d1c7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .panel-cuadro__titulo {
        font-size: var(--fuente-pequena);
        font-weight: 600;
        color: #1a2744;
    }

    .panel-cuadro__link {
        font-size: var(--fuente-chica);
        color: #185FA5;
        text-decoration: none;
    }

    .panel-cuadro__link:hover {
        text-decoration: underline;
    }

    .tabla-turnos {
        width: 100%;
        border-collapse: collapse;
        font-size: var(--fuente-pequena);
    }

    .tabla-turnos th {
        font-size: var(--fuente-minima);
        font-weight: 600;
        color: #888780;
        background: #f8f7f4;
        padding: 0.625rem 1rem;
        text-align: left;
        border-bottom: 0.0625rem solid #d3d1c7;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .tabla-turnos td {
        padding: 0.625rem 1rem;
        border-bottom: 0.0625rem solid #f4f3ee;
        color: #2C2C2A;
    }

    .tabla-turnos tr:last-child td {
        border-bottom: none;
    }

    .tabla-turnos tbody tr:hover {
        background: #fafaf8;
    }

    .estado-badge {
        display: inline-flex;
        padding: 0.1875rem 0.625rem;
        border-radius: 1.25rem;
        font-size: var(--fuente-minima);
        font-weight: 500;
    }

    .estado-badge--confirmado {
        background: #EAF3DE;
        color: #27500A;
    }

    .estado-badge--en_espera {
        background: #FAEEDA;
        color: #633806;
    }

    .estado-badge--en_atencion {
        background: #E6F1FB;
        color: #0C447C;
    }

    .estado-badge--finalizado {
        background: #F1EFE8;
        color: #444441;
    }

    .estado-badge--cancelado {
        background: #FCEBEB;
        color: #791F1F;
    }

    .fila-guardia {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-bottom: 0.0625rem solid #f4f3ee;
    }

    .fila-guardia:last-child {
        border-bottom: none;
    }

    .prioridad-punto {
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .prioridad-punto--rojo {
        background: #A32D2D;
    }

    .prioridad-punto--amarillo {
        background: #854F0B;
    }

    .prioridad-punto--verde {
        background: #3B6D11;
    }

    .fila-guardia__datos {
        flex: 1;
    }

    .fila-guardia__nombre {
        font-size: var(--fuente-pequena);
        font-weight: 500;
        color: #2C2C2A;
    }

    .fila-guardia__motivo {
        font-size: var(--fuente-minima);
        color: #888780;
        margin-top: 0.125rem;
    }

    .alerta-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-bottom: 0.0625rem solid #f4f3ee;
    }

    .alerta-item:last-child {
        border-bottom: none;
    }

    .alerta-item__icono {
        font-size: 1rem;
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .alerta-item__icono--amarillo {
        color: #854F0B;
    }

    .alerta-item__icono--rojo {
        color: #A32D2D;
    }

    .alerta-item__titulo {
        font-size: var(--fuente-pequena);
        font-weight: 500;
        color: #2C2C2A;
    }

    .alerta-item__desc {
        font-size: var(--fuente-minima);
        color: #888780;
        margin-top: 0.125rem;
        line-height: 1.4;
    }

    .actividad-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.625rem 1rem;
        border-bottom: 0.0625rem solid #f4f3ee;
        font-size: var(--fuente-pequena);
    }

    .actividad-item:last-child {
        border-bottom: none;
    }

    .actividad-item__icono {
        color: #3B6D11;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .actividad-item__texto {
        flex: 1;
        color: #2C2C2A;
    }

    .actividad-item__hora {
        color: #888780;
        font-size: var(--fuente-minima);
        white-space: nowrap;
    }

    .filtros-planilla {
        background: white;
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
    }

    .filtros-planilla__formulario {
        display: flex;
        gap: 1.5rem;
        align-items: flex-end;
    }

    .filtro-grupo {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .filtro-grupo__etiqueta {
        font-size: var(--fuente-chica);
        font-weight: 500;
        color: #444441;
    }

    .filtro-grupo__select,
    .filtro-grupo__input {
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: var(--fuente-pequena);
        color: #2C2C2A;
        background: white;
    }

    .tabla-planilla {
        width: 100%;
        border-collapse: collapse;
        font-size: var(--fuente-pequena);
    }

    .tabla-planilla th {
        font-size: var(--fuente-minima);
        font-weight: 600;
        color: #888780;
        background: #f8f7f4;
        padding: 0.625rem 1rem;
        text-align: left;
        border-bottom: 0.0625rem solid #d3d1c7;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .tabla-planilla td {
        padding: 0.75rem 1rem;
        border-bottom: 0.0625rem solid #f4f3ee;
        vertical-align: middle;
    }

    .tabla-planilla tr:last-child td {
        border-bottom: none;
    }

    .tabla-planilla tbody tr:hover {
        background: #fafaf8;
    }

    .tabla-planilla__nombre {
        font-weight: 500;
        color: #1a2744;
    }

    .estado-select {
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.5rem;
        padding: 0.375rem 0.625rem;
        font-size: var(--fuente-pequena);
        background: white;
        cursor: pointer;
    }

    .tabla-planilla__obs {
        width: 100%;
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.5rem;
        padding: 0.375rem 0.625rem;
        font-size: var(--fuente-pequena);
    }

    .btn-guardar {
        background: #1a2744;
        color: white;
        border: none;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: var(--fuente-pequena);
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .btn-guardar:hover {
        background: #243660;
    }

    .btn-exportar {
        background: #1a2744;
        color: white;
        border: none;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: var(--fuente-pequena);
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        text-decoration: none;
    }

    .btn-exportar:hover {
        background: #243660;
        color: white;
    }

    .btn-exportar--verde {
        background: #3B6D11;
    }

    .btn-exportar--verde:hover {
        background: #2d5016;
    }

    .mensaje-exito {
        background: #EAF3DE;
        color: #27500A;
        border: 0.0625rem solid #97C459;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: var(--fuente-pequena);
        font-weight: 500;
    }

    .barra-superior__sede--link {
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s;
    }

    .barra-superior__sede--link:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .campo-formulario {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .campo-formulario__etiqueta {
        font-size: var(--fuente-chica);
        font-weight: 500;
        color: #444441;
    }

    .campo-formulario__input {
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        font-size: var(--fuente-pequena);
        color: #2C2C2A;
        transition: border-color 0.15s;
        background: white;
    }

    .campo-formulario__input:focus {
        outline: none;
        border-color: #185FA5;
        box-shadow: 0 0 0 0.1875rem rgba(24, 95, 165, 0.15);
    }

    .campo-formulario__input[readonly] {
        background: #f4f3ee;
        color: #888780;
    }

    .campo-ficha {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.5rem 0;
        border-bottom: 0.0625rem solid #f4f3ee;
        font-size: var(--fuente-pequena);
    }

    .campo-ficha:last-child {
        border-bottom: none;
    }

    .campo-ficha__etiqueta {
        color: #888780;
        flex-shrink: 0;
        margin-right: 1rem;
    }

    .campo-ficha__valor {
        color: #2C2C2A;
        font-weight: 500;
        text-align: right;
    }

    .btn-accion {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.625rem;
        border-radius: 0.375rem;
        font-size: var(--fuente-minima);
        font-weight: 500;
        text-decoration: none;
        margin-left: 0.25rem;
    }

    .btn-accion--ver {
        background: #E6F1FB;
        color: #185FA5;
    }

    .btn-accion--editar {
        background: #EAF3DE;
        color: #3B6D11;
    }

    .btn-accion--ver:hover {
        background: #185FA5;
        color: white;
    }

    .btn-accion--editar:hover {
        background: #3B6D11;
        color: white;
    }

    .mensaje-error {
        background: #FCEBEB;
        color: #791F1F;
        border: 0.0625rem solid #F5C6C6;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        font-size: var(--fuente-pequena);
    }

    .slot-turno {
        border-radius: 0.5rem;
        padding: 0.875rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        font-size: var(--fuente-pequena);
        font-weight: 600;
        transition: all 0.15s;
    }

    .slot-turno i {
        font-size: 1.25rem;
    }

    .slot-turno span {
        font-size: var(--fuente-minima);
        font-weight: 400;
    }

    .slot-turno--disponible {
        background: #EAF3DE;
        color: #3B6D11;
        text-decoration: none;
        border: 0.0625rem solid #97C459;
        cursor: pointer;
    }

    .slot-turno--disponible:hover {
        background: #3B6D11;
        color: white;
        text-decoration: none;
        transform: translateY(-0.125rem);
    }

    .slot-turno--ocupado {
        background: #F4F3EE;
        color: #888780;
        border: 0.0625rem solid #D3D1C7;
        cursor: not-allowed;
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
            <input type="text" class="barra-superior__input" placeholder="Buscar paciente, turno, médico...">
        </div>

        <?php
$rol_actual = isset($rol_usuario) ? $rol_usuario : $this->session->userdata('rol');
$puede_cambiar_sede = ($rol_actual === 'administrador' || $rol_actual === 'personal');
?>

        <?php if ($puede_cambiar_sede): ?>
        <a href="<?= site_url('selector_sede') ?>" class="barra-superior__sede barra-superior__sede--link">
            <i class="bi bi-geo-alt"></i>
            <?= isset($sede) ? $sede : 'Sin sede' ?>
            <i class="bi bi-chevron-down" style="font-size:0.625rem; opacity:0.6;"></i>
        </a>
        <?php else: ?>
        <div class="barra-superior__sede">
            <i class="bi bi-geo-alt"></i>
            <?= isset($sede) ? $sede : 'Sin sede' ?>
        </div>
        <?php endif; ?>

        <a href="#" class="barra-superior__boton-icono">
            <i class="bi bi-bell"></i>
            <span class="barra-superior__contador-alertas">3</span>
        </a>

        <a href="#" class="barra-superior__boton-icono">
            <i class="bi bi-person-circle"></i>
        </a>
    </div>
    </div>