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
            <h1 class="cabecera-pagina__titulo">
                <?= $medico_info ? $medico_info->nombre_completo : 'Medico' ?>
            </h1>
            <p class="cabecera-pagina__subtitulo">
                <?= $medico_info ? $medico_info->especialidades : '' ?>
                — Sede <?= $sede ?>
            </p>
        </div>
        <a href="<?= site_url('turnos/buscar') ?>" class="btn-exportar">
            <i class="bi bi-arrow-left"></i>
            Volver
        </a>
    </div>

    <div class="filtros-planilla" style="margin-bottom:1rem;">
        <form method="GET" class="filtros-planilla__formulario">
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Fecha</label>
                <input type="date" name="fecha" class="filtro-grupo__input" value="<?= $fecha ?>"
                    onchange="this.form.submit()">
            </div>
            <div style="display:flex; gap:0.5rem; align-items:flex-end;">
                <a href="?fecha=<?= date('Y-m-d', strtotime($fecha . ' -1 day')) ?>" class="btn-exportar">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <a href="?fecha=<?= date('Y-m-d', strtotime($fecha . ' +1 day')) ?>" class="btn-exportar">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="panel-cuadro">
        <div class="panel-cuadro__cabecera">
            <span class="panel-cuadro__titulo">
                <?= date('l d/m/Y', strtotime($fecha)) ?>
            </span>
            <span style="font-size:var(--fuente-chica); color:#888780;">
                <?= count(array_filter($slots, fn($s) => $s['disponible'])) ?> slots disponibles
            </span>
        </div>

        <?php if (empty($slots)): ?>
        <div style="padding:2rem; text-align:center; color:#888780;">
            <i class="bi bi-calendar-x" style="font-size:2rem; display:block; margin-bottom:0.5rem;"></i>
            El medico no tiene horarios asignados para este dia.
        </div>
        <?php else: ?>
        <div style="padding:1rem; display:grid; grid-template-columns:repeat(4,1fr); gap:0.75rem;">
            <?php foreach ($slots as $slot): ?>
            <?php if ($slot['disponible']): ?>
            <a href="<?= site_url('turnos/nuevo/' . $id_medico . '?fecha=' . $fecha . '&hora=' . $slot['hora']) ?>"
                class="slot-turno slot-turno--disponible">
                <i class="bi bi-clock"></i>
                <?= $slot['hora'] ?>
                <span>Disponible</span>
            </a>
            <?php else: ?>
            <div class="slot-turno slot-turno--ocupado">
                <i class="bi bi-clock-fill"></i>
                <?= $slot['hora'] ?>
                <span>Ocupado</span>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</div>