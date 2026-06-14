<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="contenido-principal">
    <div class="cabecera-pagina">
        <div>
            <h1 class="cabecera-pagina__titulo"><?= $sede ?></h1>
            <p class="cabecera-pagina__subtitulo">¿Qué tipo de atención necesitás?</p>
        </div>
    </div>

    <div class="grilla-opciones">

        <a href="<?= base_url('guardia/' . $id_sede) ?>" class="tarjeta-opcion">
            <div class="tarjeta-opcion__icono tarjeta-opcion__icono--urgente">
                <i class="bi bi-activity"></i>
            </div>
            <div class="tarjeta-opcion__nombre">Guardia</div>
            <div class="tarjeta-opcion__descripcion">
                Emergencias y urgencias médicas sin turno previo.
            </div>
        </a>

        <a href="<?= base_url('consultorios/' . $id_sede) ?>" class="tarjeta-opcion">
            <div class="tarjeta-opcion__icono tarjeta-opcion__icono--consulta">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="tarjeta-opcion__nombre">Consultorios</div>
            <div class="tarjeta-opcion__descripcion">
                Turnos programados con médico. Traé tu número de turno.
            </div>
        </a>

        <a href="<?= base_url('panel/' . $id_sede) ?>" class="tarjeta-opcion">
            <div class="tarjeta-opcion__icono tarjeta-opcion__icono--personal">
                <i class="bi bi-person-badge"></i>
            </div>
            <div class="tarjeta-opcion__nombre">Personal</div>
            <div class="tarjeta-opcion__descripcion">
                Acceso al sistema interno con tus credenciales.
            </div>
        </a>

    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>