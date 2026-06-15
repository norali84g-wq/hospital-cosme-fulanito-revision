<div class="contenido-principal">

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">Panel principal</h1>
            <p class="cabecera-pagina__subtitulo">
                Resumen operativo — <?= date('d/m/Y') ?> — Sede <?= $sede ?>
            </p>
        </div>
    </div>

    <div class="grilla-kpis">
        <div class="tarjeta-kpi">
            <div class="tarjeta-kpi__icono tarjeta-kpi__icono--azul">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="tarjeta-kpi__numero"><?= number_format($kpis['pacientes']) ?></div>
                <div class="tarjeta-kpi__etiqueta">Pacientes registrados</div>
            </div>
        </div>

        <div class="tarjeta-kpi">
            <div class="tarjeta-kpi__icono tarjeta-kpi__icono--verde">
                <i class="bi bi-heart-pulse"></i>
            </div>
            <div>
                <div class="tarjeta-kpi__numero"><?= $kpis['medicos'] ?></div>
                <div class="tarjeta-kpi__etiqueta">Médicos activos hoy</div>
            </div>
        </div>

        <div class="tarjeta-kpi">
            <div class="tarjeta-kpi__icono tarjeta-kpi__icono--rojo">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <div class="tarjeta-kpi__numero"><?= $kpis['alertas'] ?></div>
                <div class="tarjeta-kpi__etiqueta">Turnos confirmados hoy</div>
            </div>
        </div>
    </div>

    <div class="grilla-panel">

        <div class="panel-cuadro">
            <div class="panel-cuadro__cabecera">
                <span class="panel-cuadro__titulo">Turnos del día</span>
                <a href="<?= site_url('turnos') ?>" class="panel-cuadro__link">Ver todos</a>
            </div>

            <?php if (empty($turnos)): ?>
            <div style="padding: 1.5rem; text-align: center; color: #888780; font-size: var(--fuente-pequena);">
                No hay turnos registrados para hoy.
            </div>
            <?php else: ?>
            <table class="tabla-turnos">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($turnos as $turno): ?>
                    <tr>
                        <td><?= $turno->hora ?></td>
                        <td><?= $turno->paciente ?></td>
                        <td><?= $turno->medico ?></td>
                        <td>
                            <span class="estado-badge estado-badge--<?= $turno->estado ?>">
                                <?= ucfirst(str_replace('_', ' ', $turno->estado)) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <div class="columna-lateral">

            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Guardia</span>
                    <a href="<?= site_url('guardia') ?>" class="panel-cuadro__link">Ver todos</a>
                </div>

                <?php if (empty($guardia)): ?>
                <div style="padding: 1.5rem; text-align: center; color: #888780; font-size: var(--fuente-pequena);">
                    Sin pacientes en guardia.
                </div>
                <?php else: ?>
                <?php foreach ($guardia as $paciente): ?>
                <div class="fila-guardia">
                    <span class="prioridad-punto prioridad-punto--<?= $paciente->prioridad ?>"></span>
                    <div class="fila-guardia__datos">
                        <div class="fila-guardia__nombre"><?= $paciente->paciente ?></div>
                        <div class="fila-guardia__motivo"><?= $paciente->motivo ?></div>
                    </div>
                    <span class="estado-badge estado-badge--<?= $paciente->estado ?>">
                        <?= ucfirst(str_replace('_', ' ', $paciente->estado)) ?>
                    </span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Alertas</span>
                </div>
                <div class="alerta-item">
                    <i class="bi bi-exclamation-triangle alerta-item__icono alerta-item__icono--amarillo"></i>
                    <div>
                        <div class="alerta-item__titulo">2 turnos sin confirmar</div>
                        <div class="alerta-item__desc">Hay 2 turnos pendientes de confirmación.</div>
                    </div>
                </div>
                <div class="alerta-item">
                    <i class="bi bi-exclamation-triangle alerta-item__icono alerta-item__icono--rojo"></i>
                    <div>
                        <div class="alerta-item__titulo">1 paciente en guardia sin médico</div>
                        <div class="alerta-item__desc">Asignar médico con urgencia.</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="panel-cuadro">
        <div class="panel-cuadro__cabecera">
            <span class="panel-cuadro__titulo">Actividad reciente</span>
        </div>
        <?php foreach ($actividad as $item): ?>
        <div class="actividad-item">
            <i class="bi bi-<?= $item['icono'] ?> actividad-item__icono"></i>
            <span class="actividad-item__texto"><?= $item['texto'] ?></span>
            <span class="actividad-item__hora"><?= $item['hora'] ?></span>
        </div>
        <?php endforeach; ?>
    </div>

</div>