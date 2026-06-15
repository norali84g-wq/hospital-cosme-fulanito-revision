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
            <h1 class="cabecera-pagina__titulo">Pacientes</h1>
            <p class="cabecera-pagina__subtitulo">
                Sede <?= $sede ?> — <?= count($pacientes) ?> pacientes registrados
            </p>
        </div>
        <a href="<?= site_url('pacientes/nuevo') ?>" class="btn-guardar">
            <i class="bi bi-person-plus"></i>
            Nuevo paciente
        </a>
    </div>

    <div class="filtros-planilla">
        <form method="GET" action="<?= site_url('pacientes') ?>" class="filtros-planilla__formulario">
            <div class="filtro-grupo">
                <label class="filtro-grupo__etiqueta">Buscar paciente</label>
                <input type="text" name="buscar" class="filtro-grupo__input" placeholder="Nombre, apellido o DNI..."
                    value="<?= $busqueda ?>" style="min-width: 18rem;">
            </div>
            <button type="submit" class="btn-guardar">
                <i class="bi bi-search"></i>
                Buscar
            </button>
            <?php if ($busqueda): ?>
            <a href="<?= site_url('pacientes') ?>" class="btn-exportar">
                <i class="bi bi-x-lg"></i>
                Limpiar
            </a>
            <?php endif; ?>
        </form>
    </div>

    <div class="panel-cuadro">
        <?php if (empty($pacientes)): ?>
        <div style="padding:2rem; text-align:center; color:#888780;">
            <?= $busqueda ? 'No se encontraron pacientes con "' . $busqueda . '".' : 'No hay pacientes registrados.' ?>
        </div>
        <?php else: ?>
        <table class="tabla-turnos">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Apellido y nombre</th>
                    <th>Telefono</th>
                    <th>Obra social</th>
                    <th>Nro afiliado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pacientes as $paciente): ?>
                <tr>
                    <td><?= $paciente->dni ?></td>
                    <td>
                        <strong><?= $paciente->apellido ?></strong>,
                        <?= $paciente->nombre ?>
                    </td>
                    <td><?= $paciente->telefono ?: '—' ?></td>
                    <td><?= $paciente->obra_social ?: '—' ?></td>
                    <td><?= $paciente->nro_afiliado ?: '—' ?></td>
                    <td style="text-align:right;">
                        <a href="<?= site_url('pacientes/ver/' . $paciente->id_paciente) ?>"
                            class="btn-accion btn-accion--ver">
                            <i class="bi bi-eye"></i> Ver
                        </a>
                        <a href="<?= site_url('pacientes/editar/' . $paciente->id_paciente) ?>"
                            class="btn-accion btn-accion--editar">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>