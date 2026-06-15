<div class="contenido-principal">

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">
                <?= isset($paciente) ? 'Editar paciente' : 'Nuevo paciente' ?>
            </h1>
            <p class="cabecera-pagina__subtitulo">Sede <?= $sede ?></p>
        </div>
        <a href="<?= site_url('pacientes') ?>" class="btn-exportar">
            <i class="bi bi-arrow-left"></i>
            Volver a la lista
        </a>
    </div>

    <?php if (!empty($errores)): ?>
    <div class="mensaje-error" style="margin-bottom:1rem;">
        <div>
            <i class="bi bi-exclamation-circle"></i>
            <strong>Corregí los siguientes errores:</strong>
            <ul style="margin:0.5rem 0 0 1rem;">
                <?php foreach ($errores as $error): ?>
                <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <?php
    $accion = isset($paciente)
        ? site_url('pacientes/actualizar/' . $paciente->id_paciente)
        : site_url('pacientes/guardar');
    ?>

    <form method="POST" action="<?= $accion ?>">

        <div class="panel-cuadro" style="margin-bottom:1rem;">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">Datos personales</span>
            </div>
            <div style="padding:1.25rem; display:grid; grid-template-columns:repeat(3,1fr); gap:1rem;">

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">DNI *</label>
                    <input type="text" name="dni" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->dni : '' ?>" <?= isset($paciente) ? 'readonly' : '' ?>
                        placeholder="Sin puntos ni espacios">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Nombre *</label>
                    <input type="text" name="nombre" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->nombre : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Apellido *</label>
                    <input type="text" name="apellido" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->apellido : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->fecha_nacimiento : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Sexo</label>
                    <select name="sexo" class="campo-formulario__input">
                        <option value="M" <?= (isset($paciente) && $paciente->sexo === 'M') ? 'selected' : '' ?>>
                            Masculino</option>
                        <option value="F" <?= (isset($paciente) && $paciente->sexo === 'F') ? 'selected' : '' ?>>
                            Femenino</option>
                        <option value="X" <?= (isset($paciente) && $paciente->sexo === 'X') ? 'selected' : '' ?>>No
                            binario</option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Grupo sanguineo</label>
                    <select name="grupo_sanguineo" class="campo-formulario__input">
                        <option value="">— Sin datos —</option>
                        <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $grupo): ?>
                        <option value="<?= $grupo ?>"
                            <?= (isset($paciente) && $paciente->grupo_sanguineo === $grupo) ? 'selected' : '' ?>>
                            <?= $grupo ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Telefono</label>
                    <input type="text" name="telefono" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->telefono : '' ?>" placeholder="Ej: 0221-4123456">
                </div>

                <div class="campo-formulario" style="grid-column: span 2;">
                    <label class="campo-formulario__etiqueta">Email</label>
                    <input type="email" name="email" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->email : '' ?>">
                </div>

            </div>
        </div>

        <div class="panel-cuadro" style="margin-bottom:1rem;">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">Domicilio</span>
            </div>
            <div style="padding:1.25rem; display:grid; grid-template-columns:repeat(3,1fr); gap:1rem;">

                <div class="campo-formulario" style="grid-column: span 2;">
                    <label class="campo-formulario__etiqueta">Calle</label>
                    <input type="text" name="calle" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->calle : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Numero</label>
                    <input type="text" name="numero" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->numero : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Localidad</label>
                    <input type="text" name="localidad" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->localidad : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Codigo postal</label>
                    <input type="text" name="codigo_postal" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->codigo_postal : '' ?>">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Provincia</label>
                    <input type="text" name="provincia" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->provincia : 'Buenos Aires' ?>">
                </div>

            </div>
        </div>

        <div class="panel-cuadro" style="margin-bottom:1rem;">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">Obra social</span>
            </div>
            <div style="padding:1.25rem; display:grid; grid-template-columns:repeat(2,1fr); gap:1rem;">

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Obra social</label>
                    <input type="text" name="obra_social" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->obra_social : '' ?>"
                        placeholder="Ej: IOMA, OSDE, Particular">
                </div>

                <div class="campo-formulario">
                    <label class="campo-formulario__etiqueta">Numero de afiliado</label>
                    <input type="text" name="nro_afiliado" class="campo-formulario__input"
                        value="<?= isset($paciente) ? $paciente->nro_afiliado : '' ?>">
                </div>

            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
            <a href="<?= site_url('pacientes') ?>" class="btn-exportar">
                Cancelar
            </a>
            <button type="submit" class="btn-guardar">
                <i class="bi bi-check-lg"></i>
                <?= isset($paciente) ? 'Guardar cambios' : 'Registrar paciente' ?>
            </button>
        </div>

    </form>
</div>