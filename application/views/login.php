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
    <title>Hospital Cosme Fulanito — Ingresar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --color-fondo-login: #1a2744;
        --color-fondo-fin: #0d1b35;
        --color-tarjeta: white;
        --color-boton: #1a2744;
        --color-boton-hover: #243660;
        --color-error: #FCEBEB;
        --color-error-texto: #791F1F;
        --fuente-base: 1rem;
        --fuente-pequena: 0.875rem;
        --fuente-chica: 0.75rem;
    }

    body {
        background: linear-gradient(135deg,
                var(--color-fondo-login),
                var(--color-fondo-fin));
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .login-contenedor {
        width: 100%;
        max-width: 24rem;
        padding: 0 1rem;
    }

    .login-logo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-logo__icono {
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

    .login-logo__nombre {
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0.25rem;
    }

    .login-logo__subtitulo {
        font-size: var(--fuente-chica);
        color: rgba(255, 255, 255, 0.5);
    }

    .login-tarjeta {
        background: var(--color-tarjeta);
        border-radius: 1rem;
        padding: 2rem;
    }

    .login-tarjeta__titulo {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a2744;
        margin-bottom: 1.5rem;
    }

    .campo-grupo {
        margin-bottom: 1rem;
    }

    .campo-grupo__etiqueta {
        display: block;
        font-size: var(--fuente-pequena);
        font-weight: 500;
        color: #444441;
        margin-bottom: 0.375rem;
    }

    .campo-grupo__input {
        width: 100%;
        border: 0.0625rem solid #d3d1c7;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        font-size: var(--fuente-pequena);
        color: #2C2C2A;
        transition: border-color 0.15s;
    }

    .campo-grupo__input:focus {
        outline: none;
        border-color: #185FA5;
        box-shadow: 0 0 0 0.1875rem rgba(24, 95, 165, 0.15);
    }

    .boton-ingresar {
        width: 100%;
        background: var(--color-boton);
        color: white;
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem;
        font-size: var(--fuente-pequena);
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
        margin-top: 0.5rem;
    }

    .boton-ingresar:hover {
        background: var(--color-boton-hover);
    }

    .mensaje-error {
        background: var(--color-error);
        color: var(--color-error-texto);
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: var(--fuente-pequena);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .login-pie {
        text-align: center;
        margin-top: 1.5rem;
        font-size: var(--fuente-chica);
        color: rgba(255, 255, 255, 0.3);
    }
    </style>
</head>

<body>

    <div class="login-contenedor">

        <div class="login-logo">
            <div class="login-logo__icono">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="login-logo__nombre">Hospital Cosme Fulanito</div>
            <div class="login-logo__subtitulo">Sistema de gestión interna</div>
        </div>

        <div class="login-tarjeta">
            <div class="login-tarjeta__titulo">Ingresá al sistema</div>

            <?php if (isset($error)): ?>
            <div class="mensaje-error">
                <i class="bi bi-exclamation-circle"></i>
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= site_url('auth/ingresar') ?>">
                <div class="campo-grupo">
                    <label class="campo-grupo__etiqueta">Usuario</label>
                    <input type="text" name="usuario" class="campo-grupo__input" placeholder="Tu nombre de usuario"
                        value="<?= isset($usuario) ? $usuario : '' ?>" autocomplete="username">
                </div>

                <div class="campo-grupo">
                    <label class="campo-grupo__etiqueta">Contraseña</label>
                    <input type="password" name="password" class="campo-grupo__input" placeholder="Tu contraseña"
                        autocomplete="current-password">
                </div>

                <button type="submit" class="boton-ingresar">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Ingresar
                </button>
            </form>
        </div>

        <div class="login-pie">
            © 2025 Hospital Cosme Fulanito · Sistema de gestión interna
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>