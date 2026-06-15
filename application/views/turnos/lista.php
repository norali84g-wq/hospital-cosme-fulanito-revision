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
            <h1 class="cabecera-pagina__titulo">Turnos</h1>
            <p class="cabecera-pagina__subtitulo">
                Sede <?= $sede ?> — <?= date('d/m/Y', strtotime($fecha)) ?>
            </p>
        </div>
        <a href="<?= site_url('turnos/buscar') ?>" class="btn-guardar">
            <i class="bi bi-plus-lg"></i>
            Nuevo turno
        </a>
    </div>

    <div class="filtros-planilla">
        <form method="GET" action="<?= site_url('turnos') ?>" class="filtros-planilla__formulario">
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Fecha</label>
                <input type="date" name="fecha" class="filtro-grupo__input" value="<?= $fecha ?>"
                    onchange="this.form.submit()">
            </div>
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Médico</label>
                <select name="medico" class="filtro-grupo__select" onchange="this.form.submit()">
                    <option value="">Todos los médicos</option>
                    <?php foreach ($medicos as $medico): ?>
                    <option value="<?= $medico->id_usuario ?>"
                        <?= $id_medico == $medico->id_usuario ? 'selected' : '' ?>>
                        <?= $medico->nombre_completo ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <div class="panel-cuadro">
        <?php if (empty($turnos)): ?>
        <div style="padding:2rem; text-align:center; color:#888780;">
            No hay turnos registrados para este día.
        </div>
        <?php else: ?>
        <table class="tabla-turnos">
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>DNI</th>
                    <th>Médico</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($turnos as $turno): ?>
                <tr>
                    <td><?= $turno->hora ?></td>
                    <td><?= $turno->paciente ?></td>
                    <td><?= $turno->dni ?></td>
                    <td><?= $turno->medico ?></td>
                    <td><?= $turno->motivo ?: '—' ?></td>
                    <td>
                        <span class="estado-badge estado-badge--<?= $turno->estado ?>">
                            <?= ucfirst(str_replace('_', ' ', $turno->estado)) ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $estados = [
                            'confirmado'  => ['en_espera',   'Llegó'],
                            'en_espera'   => ['en_atencion', 'Atender'],
                            'en_atencion' => ['finalizado',  'Finalizar'],
                        ];
                        if (isset($estados[$turno->estado])):
                            [$sig_estado, $etiqueta] = $estados[$turno->estado];
                        ?>
                        <a href="<?= site_url('turnos/estado/' . $turno->id_turno . '/' . $sig_estado) ?>"
                            class="btn-accion btn-accion--ver">
                            <?= $etiqueta ?>
                        </a>
                        <?php endif; ?>
                        <?php if ($turno->estado === 'confirmado' || $turno->estado === 'en_espera'): ?>
                        <a href="<?= site_url('turnos/estado/' . $turno->id_turno . '/cancelado') ?>"
                            class="btn-accion btn-accion--editar" onclick="return confirm('Cancelar este turno?')">
                            Cancelar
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