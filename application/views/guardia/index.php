<div class="contenido-principal">

    <?php if ($this->session->flashdata('mensaje_exito')): ?>
    <div class="mensaje-exito">
        <i class="bi bi-check-circle"></i>
        <?= $this->session->flashdata('mensaje_exito') ?>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('mensaje_error')): ?>
    <div class="mensaje-error">
        <i class="bi bi-exclamation-circle"></i>
        <?= $this->session->flashdata('mensaje_error') ?>
    </div>
    <?php endif; ?>

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">Guardia</h1>
            <p class="cabecera-pagina__subtitulo">Sede <?= $sede ?> — Cola de atención en tiempo real</p>
        </div>
        <a href="<?= site_url('guardia/nuevo') ?>" class="btn-guardar">
            <i class="bi bi-person-plus"></i>
            Ingresar paciente
        </a>
    </div>

    <div class="grilla-panel">

        <div>
            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">
                        Cola activa — <?= count($cola) ?> pacientes
                    </span>
                </div>

                <?php if (empty($cola)): ?>
                <div style="padding:2rem; text-align:center; color:#888780;">
                    <i class="bi bi-check-circle"
                        style="font-size:2rem; display:block; margin-bottom:0.5rem; color:#3B6D11;"></i>
                    No hay pacientes en espera.
                </div>
                <?php else: ?>
                <table class="tabla-turnos">
                    <thead>
                        <tr>
                            <th>Prior.</th>
                            <th>Paciente</th>
                            <th>DNI</th>
                            <th>Motivo</th>
                            <th>Ingreso</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cola as $item): ?>
                        <tr>
                            <td>
                                <span class="prioridad-punto prioridad-punto--<?= $item->prioridad ?>"
                                    style="display:inline-block; margin-right:0.25rem;"></span>
                                <?= ucfirst($item->prioridad) ?>
                            </td>
                            <td><strong><?= $item->paciente ?></strong></td>
                            <td><?= $item->dni ?></td>
                            <td><?= $item->motivo ?></td>
                            <td><?= date('H:i', strtotime($item->hora_ingreso)) ?></td>
                            <td>
                                <span class="estado-badge estado-badge--<?= $item->estado ?>">
                                    <?= ucfirst(str_replace('_', ' ', $item->estado)) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($item->estado === 'en_espera'): ?>
                                <a href="<?= site_url('guardia/estado/' . $item->id_guardia . '/en_atencion') ?>"
                                    class="btn-accion btn-accion--ver">
                                    Atender
                                </a>
                                <a href="<?= site_url('guardia/estado/' . $item->id_guardia . '/cancelado') ?>"
                                    class="btn-accion btn-accion--editar"
                                    onclick="return confirm('Cancelar este paciente?')">
                                    Cancelar
                                </a>
                                <?php elseif ($item->estado === 'en_atencion'): ?>
                                <a href="<?= site_url('guardia/estado/' . $item->id_guardia . '/finalizado') ?>"
                                    class="btn-accion btn-accion--ver">
                                    Finalizar
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Historial del día</span>
                </div>
                <div style="padding:0.5rem 1rem;">
                    <form method="GET" style="display:flex; gap:0.5rem; align-items:flex-end; margin-bottom:0.75rem;">
                        <div class="filtro-grupo">
                            <label class="filtro-grupo__etiqueta">Fecha</label>
                            <input type="date" name="fecha" class="filtro-grupo__input" value="<?= $fecha ?>"
                                onchange="this.form.submit()">
                        </div>
                    </form>
                </div>

                <?php if (empty($historial)): ?>
                <div style="padding:1rem; text-align:center; color:#888780; font-size:var(--fuente-pequena);">
                    Sin registros para esta fecha.
                </div>
                <?php else: ?>
                <?php foreach ($historial as $item): ?>
                <div class="fila-guardia">
                    <span class="prioridad-punto prioridad-punto--<?= $item->prioridad ?>"></span>
                    <div class="fila-guardia__datos">
                        <div class="fila-guardia__nombre"><?= $item->paciente ?></div>
                        <div class="fila-guardia__motivo"><?= $item->motivo ?></div>
                    </div>
                    <div style="text-align:right;">
                        <span class="estado-badge estado-badge--<?= $item->estado ?>">
                            <?= ucfirst(str_replace('_', ' ', $item->estado)) ?>
                        </span>
                        <div style="font-size:var(--fuente-minima); color:#888780; margin-top:0.25rem;">
                            <?= date('H:i', strtotime($item->hora_ingreso)) ?>
                            <?php if ($item->hora_egreso): ?>
                            → <?= date('H:i', strtotime($item->hora_egreso)) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>