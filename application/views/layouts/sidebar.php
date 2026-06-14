<div class="menu-lateral">
    <nav>
        <p class="menu-lateral__etiqueta-seccion">Principal</p>
        <a href="<?= base_url('panel') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'panel' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-house menu-lateral__icono"></i>
            Panel principal
        </a>

        <p class="menu-lateral__etiqueta-seccion">Gestión</p>
        <a href="<?= base_url('pacientes') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'pacientes' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-people menu-lateral__icono"></i>
            Pacientes
        </a>

        <a href="<?= base_url('historias') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'historias' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-file-medical menu-lateral__icono"></i>
            Historias clínicas
        </a>

        <a href="<?= base_url('turnos') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'turnos' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-calendar menu-lateral__icono"></i>
            Turnos
        </a>

        <a href="<?= base_url('guardia') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'guardia' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-activity menu-lateral__icono"></i>
            Guardia
        </a>

        <p class="menu-lateral__etiqueta-seccion">Personal</p>
        <a href="<?= base_url('medicos') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'medicos' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-heart-pulse menu-lateral__icono"></i>
            Médicos
        </a>

        <a href="<?= base_url('enfermeria') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'enfermeria' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-bandaid menu-lateral__icono"></i>
            Enfermería
        </a>

        <a href="<?= base_url('personal') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'personal' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-person-badge menu-lateral__icono"></i>
            Personal
        </a>

        <p class="menu-lateral__etiqueta-seccion">Sistema</p>
        <a href="<?= base_url('mensajes') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'mensajes' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-envelope menu-lateral__icono"></i>
            Mensajes
        </a>

        <a href="<?= base_url('usuarios') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'usuarios' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-person-gear menu-lateral__icono"></i>
            Usuarios
        </a>

        <a href="<?= base_url('auditoria') ?>"
           class="menu-lateral__item <?= $modulo_activo === 'auditoria' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-clipboard-check menu-lateral__icono"></i>
            Auditoría
        </a>
    </nav>

    <div class="menu-lateral__pie">
        <div class="menu-lateral__usuario">
            <div class="menu-lateral__avatar">ML</div>
            <div>
                <div class="menu-lateral__nombre-usuario">María López</div>
                <div class="menu-lateral__rol-usuario">Recepción</div>
            </div>
        </div>
    </div>
</div>
