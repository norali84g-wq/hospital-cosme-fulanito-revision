<div class="contenido-principal">

    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo">
                <?= $paciente->apellido ?>, <?= $paciente->nombre ?>
            </h1>
            <p class="cabecera-pagina__subtitulo">
                DNI <?= $paciente->dni ?>
                <?php if ($paciente->obra_social): ?>
                &nbsp;·&nbsp; <?= $paciente->obra_social ?>
                <?php endif; ?>
            </p>
        </div>
        <div style="display:flex; gap:0.75rem;">
            <a href="<?= site_url('pacientes/editar/' . $paciente->id_paciente) ?>" class="btn-guardar">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="<?= site_url('pacientes') ?>" class="btn-exportar">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="grilla-panel">
        <div>
            <div class="panel-cuadro" style="margin-bottom:1rem;">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Datos personales</span>
                </div>
                <div style="padding:1.25rem;">
                    <?php
                    $campos = [
                        'Nombre completo' => $paciente->apellido . ', ' . $paciente->nombre,
                        'DNI'             => $paciente->dni,
                        'Fecha de nac.'   => $paciente->fecha_nacimiento
                            ? date('d/m/Y', strtotime($paciente->fecha_nacimiento)) : '—',
                        'Sexo'            => $paciente->sexo === 'M' ? 'Masculino'
                            : ($paciente->sexo === 'F' ? 'Femenino' : 'No binario'),
                        'Grupo sanguineo' => $paciente->grupo_sanguineo ?: '—',
                        'Telefono'        => $paciente->telefono ?: '—',
                        'Email'           => $paciente->email ?: '—',
                    ];
                    foreach ($campos as $etiqueta => $valor): ?>
                    <div class="campo-ficha">
                        <span class="campo-ficha__etiqueta"><?= $etiqueta ?></span>
                        <span class="campo-ficha__valor"><?= $valor ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Domicilio</span>
                </div>
                <div style="padding:1.25rem;">
                    <?php
                    $domicilio = trim(
                        ($paciente->calle ?: '') . ' ' .
                        ($paciente->numero ?: '')
                    );
                    $campos_dom = [
                        'Direccion'     => $domicilio ?: '—',
                        'Localidad'     => $paciente->localidad ?: '—',
                        'Codigo postal' => $paciente->codigo_postal ?: '—',
                        'Provincia'     => $paciente->provincia ?: '—',
                    ];
                    foreach ($campos_dom as $etiqueta => $valor): ?>
                    <div class="campo-ficha">
                        <span class="campo-ficha__etiqueta"><?= $etiqueta ?></span>
                        <span class="campo-ficha__valor"><?= $valor ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div>
            <div class="panel-cuadro">
                <div class="panel-cuadro__cabecera">
                    <span class="panel-cuadro__titulo">Cobertura medica</span>
                </div>
                <div style="padding:1.25rem;">
                    <div class="campo-ficha">
                        <span class="campo-ficha__etiqueta">Obra social</span>
                        <span class="campo-ficha__valor"><?= $paciente->obra_social ?: '—' ?></span>
                    </div>
                    <div class="campo-ficha">
                        <span class="campo-ficha__etiqueta">Nro de afiliado</span>
                        <span class="campo-ficha__valor"><?= $paciente->nro_afiliado ?: '—' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>