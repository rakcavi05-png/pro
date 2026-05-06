<?php 
require 'db.php';
require 'layout.php';

// Obtenemos algunas estadísticas rápidas para la pantalla de inicio
$totalTrabajadores = $pdo->query("SELECT count(*) FROM Trabajador")->fetchColumn();
$totalTipos = $pdo->query("SELECT count(*) FROM TipoTrabajador")->fetchColumn();

header_html("Panel de Control - RRHH");
?>

<div class="row text-center mt-5">
    <div class="col-12 mb-4">
        <h1 class="display-4">Bienvenida al Sistema de Gestión</h1>
        <p class="lead">Administración de personal y tipos de cargo.</p>
    </div>

    <!-- Card para Trabajadores -->
    <div class="col-md-6">
        <div class="card border-primary mb-3 shadow">
            <div class="card-header bg-primary text-white">Trabajadores</div>
            <div class="card-body text-primary">
                <h5 class="card-title">Total Registrados</h5>
                <p class="display-6"><?php echo $totalTrabajadores; ?></p>
                <a href="trabajadores_lista.php" class="btn btn-outline-primary">Ver Listado</a>
                <a href="trabajadores_form.php" class="btn btn-primary">Nuevo Registro</a>
            </div>
        </div>
    </div>

    <!-- Card para Tipos -->
    <div class="col-md-6">
        <div class="card border-dark mb-3 shadow">
            <div class="card-header bg-dark text-white">Configuración</div>
            <div class="card-body text-dark">
                <h5 class="card-title">Tipos de Trabajador</h5>
                <p class="display-6"><?php echo $totalTipos; ?></p>
                <a href="tipos_lista.php" class="btn btn-outline-dark">Gestionar Tipos</a>
            </div>
        </div>
    </div>
</div>

<?php footer_html(); ?>