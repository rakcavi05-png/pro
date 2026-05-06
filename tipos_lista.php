<?php 
require 'db.php';
require 'layout.php';
header_html("Lista de Tipos");

if(isset($_GET['del'])) {
    $stmt = $pdo->prepare("DELETE FROM TipoTrabajador WHERE id = ?");
    $stmt->execute([$_GET['del']]);
    header("Location: tipos_lista.php");
}

$tipos = $pdo->query("SELECT * FROM TipoTrabajador")->fetchAll();
?>

<h3>Catálogo de Puestos</h3>
<table class="table table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr><th>ID</th><th>Descripción</th><th>Acciones</th></tr>
    </thead>
    <tbody>
        <?php foreach($tipos as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= $t['descripcionTipo'] ?></td>
            <td>
                <a href="tipos_lista.php?del=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Borrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php footer_html(); ?>