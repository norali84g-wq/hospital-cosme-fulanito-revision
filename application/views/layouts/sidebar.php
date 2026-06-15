<div class="menu-lateral">
    <nav>
        <p class="menu-lateral__etiqueta-seccion">Principal</p>
        <a href="<?= site_url('panel') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'panel' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-house menu-lateral__icono"></i>
            Panel principal
        </a>

        <p class="menu-lateral__etiqueta-seccion">Gestión</p>
        <a href="<?= site_url('pacientes') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'pacientes' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-people menu-lateral__icono"></i>
            Pacientes
        </a>

        <a href="<?= site_url('historias') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'historias' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-file-medical menu-lateral__icono"></i>
            Historias clínicas
        </a>

        <a href="<?= site_url('turnos') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'turnos' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-calendar menu-lateral__icono"></i>
            Turnos
        </a>

        <a href="<?= site_url('guardia') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'guardia' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-activity menu-lateral__icono"></i>
            Guardia
        </a>

        <p class="menu-lateral__etiqueta-seccion">Personal</p>
        <a href="<?= site_url('medicos') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'medicos' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-heart-pulse menu-lateral__icono"></i>
            Médicos
        </a>

        <a href="<?= site_url('enfermeria') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'enfermeria' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-bandaid menu-lateral__icono"></i>
            Enfermería
        </a>

        <a href="<?= site_url('planilla') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'planilla' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-person-badge menu-lateral__icono"></i>
            Personal
        </a>

        <p class="menu-lateral__etiqueta-seccion">Sistema</p>
        <a href="<?= site_url('mensajes') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'mensajes' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-envelope menu-lateral__icono"></i>
            Mensajes
        </a>

        <a href="<?= site_url('usuarios') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'usuarios' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-person-gear menu-lateral__icono"></i>
            Usuarios
        </a>

        <a href="<?= site_url('auditoria') ?>"
            class="menu-lateral__item <?= $modulo_activo === 'auditoria' ? 'menu-lateral__item--activo' : '' ?>">
            <i class="bi bi-clipboard-check menu-lateral__icono"></i>
            Auditoría
        </a>
    </nav>

    <div class="menu-lateral__pie">
        <div class="menu-lateral__usuario">
            <div class="menu-lateral__avatar">
                <?= strtoupper(substr($nombre_usuario, 0, 1) . substr($apellido_usuario, 0, 1)) ?>
            </div>
            <div>
                <div class="menu-lateral__nombre-usuario">
                    <?= $nombre_usuario . ' ' . $apellido_usuario ?>
                </div>
                <div class="menu-lateral__rol-usuario">
                    <?= ucfirst(str_replace('_', ' ', $rol_usuario)) ?>
                </div>
            </div>
        </div>
        <a href="<?= site_url('auth/salir') ?>" class="menu-lateral__item"
            style="margin-top: 0.5rem; color: rgba(255,255,255,0.4);">
            <i class="bi bi-box-arrow-left menu-lateral__icono"></i>
            Cerrar sesión
        </a>
    </div>
</div>