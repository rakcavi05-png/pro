<?php 
require 'db.php';
require 'layout.php';
header_html("Nómina de Trabajadores");

$sql = "SELECT t.*, tp.descripcionTipo FROM Trabajador t 
        INNER JOIN TipoTrabajador tp ON t.idTipoTrabajador = tp.id";
$res = $pdo->query($sql)->fetchAll();
?>

<h3>Listado General</h3>
<div class="table-responsive">
    <table class="table table-hover bg-white">
        <thead class="table-secondary">
            <tr>
                <th>Usuario</th><th>Nombre Completo</th><th>Puesto</th><th>Email</th><th>Celular</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($res as $r): ?>
            <tr>
                <td><?= $r['usuario'] ?></td>
                <td><?= $r['nombre'] . " " . $r['apellidos'] ?></td>
                <td><span class="badge bg-info text-dark"><?= $r['descripcionTipo'] ?></span></td>
                <td><?= $r['email'] ?></td>
                <td><?= $r['celular'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php footer_html(); ?>