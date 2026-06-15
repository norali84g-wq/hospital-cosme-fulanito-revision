<div class="contenido-principal">

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">Buscar turno</h1>
            <p class="cabecera-pagina__subtitulo">Sede <?= $sede ?> — Filtrá por especialidad u obra social</p>
        </div>
        <a href="<?= site_url('turnos') ?>" class="btn-exportar">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    <div class="filtros-planilla" style="margin-bottom:1rem;">
        <form method="GET" action="<?= site_url('turnos/buscar') ?>" class="filtros-planilla__formulario">
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Especialidad</label>
                <select name="especialidad" class="filtro-grupo__select" onchange="this.form.submit()">
                    <option value="">Todas las especialidades</option>
                    <?php foreach ($especialidades as $esp): ?>
                    <option value="<?= $esp->id_especialidad ?>"
                        <?= $id_especialidad == $esp->id_especialidad ? 'selected' : '' ?>>
                        <?= $esp->nombre ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Obra social</label>
                <select name="obra_social" class="filtro-grupo__select" onchange="this.form.submit()">
                    <option value="">Todas las obras sociales</option>
                    <?php foreach ($obras_sociales as $os): ?>
                    <option value="<?= $os->id_obra_social ?>"
                        <?= $id_obra_social == $os->id_obra_social ? 'selected' : '' ?>>
                        <?= $os->nombre ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <div class="panel-cuadro">
        <div class="panel-cuadro__cabecera">
            <span class="panel-cuadro__titulo">
                Médicos disponibles — <?= count($medicos) ?> encontrados
            </span>
        </div>

        <?php if (empty($medicos)): ?>
        <div style="padding:2rem; text-align:center; color:#888780;">
            No hay médicos disponibles con esos filtros.
        </div>
        <?php else: ?>
        <table class="tabla-turnos">
            <thead>
                <tr>
                    <th>Médico</th>
                    <th>Especialidades</th>
                    <th>Obras sociales</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medicos as $medico): ?>
                <tr>
                    <td><strong><?= $medico->nombre_completo ?></strong></td>
                    <td><?= $medico->especialidades ?></td>
                    <td><?= $medico->obras_sociales ?></td>
                    <td>
                        <a href="<?= site_url('turnos/calendario/' . $medico->id_usuario) ?>"
                            class="btn-accion btn-accion--ver">
                            <i class="bi bi-calendar"></i>
                            Ver disponibilidad
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>