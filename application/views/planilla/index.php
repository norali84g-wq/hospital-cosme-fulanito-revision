<div class="contenido-principal">

    <?php if ($this->session->flashdata('mensaje_exito')): ?>
    <div class="mensaje-exito">
        <i class="bi bi-check-circle"></i>
        <?= $this->session->flashdata('mensaje_exito') ?>
    </div>
    <?php endif; ?>

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">Planilla de personal</h1>
            <p class="cabecera-pagina__subtitulo">
                Sede <?= $sede ?> — <?= date('d/m/Y', strtotime($fecha)) ?>
            </p>
        </div>
        <div style="display:flex; gap:0.75rem;">
            <a href="<?= site_url('planilla/exportar?turno=' . $turno_activo . '&fecha=' . $fecha) ?>"
                class="btn-exportar">
                <i class="bi bi-file-earmark-pdf"></i>
                Exportar PDF
            </a>
            <a href="<?= site_url('planilla/exportar_excel?turno=' . $turno_activo . '&fecha=' . $fecha) ?>"
                class="btn-exportar btn-exportar--verde">
                <i class="bi bi-file-earmark-excel"></i>
                Exportar Excel
            </a>
        </div>
    </div>

    <div class="filtros-planilla">
        <form method="GET" action="<?= site_url('planilla') ?>" class="filtros-planilla__formulario">
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Turno</label>
                <select name="turno" class="filtro-grupo__select" onchange="this.form.submit()">
                    <?php foreach ($turnos_laborales as $turno): ?>
                    <option value="<?= $turno->id_turno_laboral ?>"
                        <?= $turno->id_turno_laboral == $turno_activo ? 'selected' : '' ?>>
                        <?= $turno->nombre ?> —
                        <?= substr($turno->hora_inicio, 0, 5) ?> a
                        <?= substr($turno->hora_fin, 0, 5) ?>
                        (<?= $turno->dias ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Fecha</label>
                <input type="date" name="fecha" class="filtro-grupo__input" value="<?= $fecha ?>"
                    onchange="this.form.submit()">
            </div>
        </form>
    </div>

    <form method="POST" action="<?= site_url('planilla/guardar') ?>">
        <input type="hidden" name="id_turno_laboral" value="<?= $turno_activo ?>">
        <input type="hidden" name="fecha" value="<?= $fecha ?>">

        <div class="panel-cuadro">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">
                    Personal asignado — <?= count($personal) ?> empleados
                </span>
                <button type="submit" class="btn-guardar">
                    <i class="bi bi-check-lg"></i>
                    Guardar planilla
                </button>
            </div>

            <?php if (empty($personal)): ?>
            <div style="padding:2rem; text-align:center; color:#888780;">
                No hay personal asignado a este turno en esta sede.
            </div>
            <?php else: ?>
            <table class="tabla-planilla">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personal as $empleado): ?>
                    <tr>
                        <td class="tabla-planilla__nombre"><?= $empleado->nombre_completo ?></td>
                        <td><?= ucfirst($empleado->rol) ?></td>
                        <td>
                            <select name="personal[<?= $empleado->id_usuario ?>][estado]"
                                class="estado-select estado-select--<?= $empleado->estado ?>">
                                <option value="presente" <?= $empleado->estado === 'presente'      ? 'selected' : '' ?>>
                                    ✅ Presente</option>
                                <option value="ausente" <?= $empleado->estado === 'ausente'       ? 'selected' : '' ?>>❌
                                    Ausente</option>
                                <option value="carpeta_medica"
                                    <?= $empleado->estado === 'carpeta_medica'? 'selected' : '' ?>>📋 Carpeta médica
                                </option>
                                <option value="permiso" <?= $empleado->estado === 'permiso'       ? 'selected' : '' ?>>
                                    ⚠️ Permiso</option>
                                <option value="licencia" <?= $empleado->estado === 'licencia'      ? 'selected' : '' ?>>
                                    🏖️ Licencia</option>
                                <option value="franco" <?= $empleado->estado === 'franco'        ? 'selected' : '' ?>>😴
                                    Franco</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="personal[<?= $empleado->id_usuario ?>][observaciones]"
                                class="tabla-planilla__obs" value="<?= $empleado->observaciones ?>"
                                placeholder="Observación opcional...">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </form>

</div>