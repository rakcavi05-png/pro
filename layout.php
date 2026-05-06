<?php function header_html($titulo) { ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?php echo $titulo; ?></title>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Sistema RRHH</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Tipos</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="tipos_lista.php">Listado</a></li>
                        <li><a class="dropdown-item" href="tipos_form.php">Nuevo Tipo</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Trabajadores</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="trabajadores_lista.php">Listado</a></li>
                        <li><a class="dropdown-item" href="trabajadores_form.php">Nuevo Trabajador</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
<?php } 

function footer_html() { ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } ?>