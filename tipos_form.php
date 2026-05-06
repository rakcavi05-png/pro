<?php 
require 'db.php';
require 'layout.php';
header_html("Nuevo Tipo de Trabajador");

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['descripcionTipo'])) {
        $sql = "INSERT INTO TipoTrabajador (descripcionTipo) VALUES (?)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([$_POST['descripcionTipo']]);
            $mensaje = "<div class='alert alert-success shadow-sm'>Tipo de trabajador registrado correctamente.</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $mensaje = "<div class='alert alert-warning'>Por favor, completa el campo descripción.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Agregar Nuevo Puesto / Rol</h5>
            </div>
            <div class="card-body">
                <?php echo $mensaje; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="descripcionTipo" class="form-label">Descripción del Tipo</label>
                        <input type="text" 
                               name="descripcionTipo" 
                               id="descripcionTipo" 
                               class="form-control" 
                               placeholder="Ej: Administrador, Desarrollador, Soporte..." 
                               required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">Guardar Tipo</button>
                        <a href="tipos_lista.php" class="btn btn-outline-secondary">Volver al listado</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php footer_html(); ?>