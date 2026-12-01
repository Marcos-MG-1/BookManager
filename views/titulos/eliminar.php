
<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

$error = '';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$datosTitulo = $titulo->obtenerPorId($id);

if (!$datosTitulo) {
    die('El título que intentas eliminar no existe.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $titulo->eliminar($id);

        header('Location: index.php?mensaje=eliminado');
        exit;

    } catch (PDOException $e) {
        $error = 'No se pudo eliminar el título. Verifica si tiene registros relacionados.';
    }
}

$tituloPagina = 'Eliminar título';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">

    <h2 class="fw-bold text-danger">Eliminar título</h2>

    <p class="text-muted">
        Confirma si deseas eliminar el título seleccionado.
    </p>

</div>

<div class="card border-0 shadow-sm mx-auto" style="max-width: 750px;">

    <div class="card-body p-4">

        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <div class="alert alert-warning">

            <h5 class="fw-bold">¿Estás seguro de eliminar este título?</h5>

            <p class="mb-3">
                Esta acción no se puede deshacer.
            </p>

            <hr>

            <p>
                <strong>ID:</strong>
                <?= htmlspecialchars($datosTitulo['id_titulo']) ?>
            </p>

            <p>
                <strong>Título:</strong>
                <?= htmlspecialchars($datosTitulo['titulo']) ?>
            </p>

            <p>
                <strong>Tipo:</strong>
                <?= htmlspecialchars($datosTitulo['tipo']) ?>
            </p>

            <p class="mb-0">
                <strong>Publicador:</strong>
                <?= htmlspecialchars($datosTitulo['id_pub']) ?>
            </p>

        </div>

        <form method="POST">

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-danger">
                    Sí, eliminar
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
