<div class="contenido-principal">

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">Asignar turno</h1>
            <p class="cabecera-pagina__subtitulo">
                <?= date('d/m/Y', strtotime($fecha)) ?> a las <?= $hora ?>
            </p>
        </div>
        <a href="<?= site_url('turnos/calendario/' . $id_medico . '?fecha=' . $fecha) ?>" class="btn-exportar">
            <i class="bi bi-arrow-left"></i>
            Volver al calendario
        </a>
    </div>

    <div class="grilla-panel">

        <div class="panel-cuadro">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">Buscar paciente</span>
            </div>
            <div style="padding:1rem;">
                <form method="GET" class="filtros-planilla__formulario" style="margin-bottom:1rem;">
                    <input type="hidden" name="fecha" value="<?= $fecha ?>">
                    <input type="hidden" name="hora" value="<?= $hora ?>">
                    <div class="filtro-grupo" style="flex:1;">
                        <label class="filtro-grupo__etiqueta">Buscar por nombre o DNI</label>
                        <input type="text" name="buscar" class="filtro-grupo__input" value="<?= $busqueda ?>"
                            placeholder="Nombre, apellido o DNI...">
                    </div>
                    <button type="submit" class="btn-guardar">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </form>

                <?php if (!empty($pacientes)): ?>
                <table class="tabla-turnos">
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Paciente</th>
                            <th>Obra social</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pacientes as $p): ?>
                        <tr>
                            <td><?= $p->dni ?></td>
                            <td><?= $p->apellido ?>, <?= $p->nombre ?></td>
                            <td><?= $p->obra_social ?: '—' ?></td>
                            <td>
                                <button
                                    onclick="seleccionarPaciente(<?= $p->id_paciente ?>, '<?= $p->apellido . ', ' . $p->nombre ?>')"
                                    class="btn-accion btn-accion--ver">
                                    Seleccionar
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php elseif ($busqueda): ?>
                <p style="color:#888780; font-size:var(--fuente-pequena);">
                    No se encontraron pacientes con "<?= $busqueda ?>".
                </p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Confirmar turno</span>
                </div>
                <div style="padding:1.25rem;">
                    <form method="POST" action="<?= site_url('turnos/guardar') ?>" id="form-turno">
                        <input type="hidden" name="id_medico" value="<?= $id_medico ?>">
                        <input type="hidden" name="fecha" value="<?= $fecha ?>">
                        <input type="hidden" name="hora" value="<?= $hora ?>">
                        <input type="hidden" name="id_paciente" id="id_paciente" value="">

                        <div class="campo-ficha">
                            <span class="campo-ficha__etiqueta">Fecha</span>
                            <span class="campo-ficha__valor"><?= date('d/m/Y', strtotime($fecha)) ?></span>
                        </div>
                        <div class="campo-ficha">
                            <span class="campo-ficha__etiqueta">Hora</span>
                            <span class="campo-ficha__valor"><?= $hora ?></span>
                        </div>
                        <div class="campo-ficha" style="margin-bottom:1rem;">
                            <span class="campo-ficha__etiqueta">Paciente</span>
                            <span class="campo-ficha__valor" id="nombre-paciente" style="color:#888780;">
                                Sin seleccionar
                            </span>
                        </div>

                        <div class="campo-formulario" style="margin-bottom:1rem;">
                            <label class="campo-formulario__etiqueta">Motivo de consulta</label>
                            <input type="text" name="motivo" class="campo-formulario__input"
                                placeholder="Ej: Control general, Dolor de cabeza...">
                        </div>

                        <button type="submit" class="btn-guardar" style="width:100%;" id="btn-confirmar" disabled>
                            <i class="bi bi-check-lg"></i>
                            Confirmar turno
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function seleccionarPaciente(id, nombre) {
    document.getElementById('id_paciente').value = id;
    document.getElementById('nombre-paciente').textContent = nombre;
    document.getElementById('nombre-paciente').style.color = '#2C2C2A';
    document.getElementById('btn-confirmar').disabled = false;
}
</script>