<?php 
require 'db.php';
require 'layout.php';
header_html("Registro de Trabajador");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO Trabajador (usuario, password, nombre, apellidos, fechaNacimiento, celular, email, direccion, idTipoTrabajador) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['usuario'], password_hash($_POST['password'], PASSWORD_DEFAULT),
        $_POST['nombre'], $_POST['apellidos'], $_POST['fechaNacimiento'],
        $_POST['celular'], $_POST['email'], $_POST['direccion'], $_POST['idTipoTrabajador']
    ]);
    echo "<div class='alert alert-success'>Guardado con éxito</div>";
}

$tipos = $pdo->query("SELECT * FROM TipoTrabajador")->fetchAll();
?>

<div class="card shadow">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Usuario</label>
                    <input type="text" name="usuario" class="form-control" maxlength="15" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Apellidos</label><input type="text" name="apellidos" class="form-control"></div>
                <div class="col-md-4 mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
                <div class="col-md-4 mb-3"><label>Dirección</label><input type="text" name="direccion" class="form-control"></div>
                <div class="col-md-4 mb-3">
                    <label>Tipo</label>
                    <select name="idTipoTrabajador" class="form-select">
                        <?php foreach($tipos as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= $t['descripcionTipo'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3"><label>Celular</label><input type="text" name="celular" class="form-control"></div>
                <div class="col-md-4 mb-3"><label>F. Nacimiento</label><input type="date" name="fechaNacimiento" class="form-control"></div>
            </div>
            <button class="btn btn-primary w-100">Registrar Trabajador</button>
        </form>
    </div>
</div>

<?php footer_html(); ?>