
<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$datosTienda = $tienda->obtenerPorId($id);

if (!$datosTienda) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tienda->eliminar($id);

        header('Location: index.php?mensaje=eliminada');
        exit;
    } catch (PDOException $e) {
        $error = 'No se pudo eliminar la tienda.';
    }
}

$tituloPagina = 'Eliminar tienda';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Eliminar tienda</h2>
    <p class="text-muted">Confirma si deseas eliminar este registro.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            <strong>¡Atención!</strong>
            Esta acción eliminará permanentemente la tienda seleccionada.
        </div>

        <h5 class="mb-4">Información completa de la tienda</h5>

        <div class="row g-4 mb-4">

            <div class="col-md-4">
                <strong>ID de tienda:</strong>
                <p><?= htmlspecialchars($datosTienda['id_tienda'] ?? '') ?></p>
            </div>

            <div class="col-md-8">
                <strong>Nombre de tienda:</strong>
                <p><?= htmlspecialchars($datosTienda['nombre_tienda'] ?? '') ?></p>
            </div>

            <div class="col-md-6">
                <strong>Dirección:</strong>
                <p><?= htmlspecialchars($datosTienda['direcc_tienda'] ?? '') ?></p>
            </div>

            <div class="col-md-6">
                <strong>Ciudad:</strong>
                <p><?= htmlspecialchars($datosTienda['ciudad'] ?? '') ?></p>
            </div>

            <div class="col-md-3">
                <strong>Estado:</strong>
                <p><?= htmlspecialchars($datosTienda['estado'] ?? '') ?></p>
            </div>

            <div class="col-md-3">
                <strong>País:</strong>
                <p><?= htmlspecialchars($datosTienda['pais'] ?? '') ?></p>
            </div>

            <div class="col-md-3">
                <strong>Código postal:</strong>
                <p><?= htmlspecialchars($datosTienda['cod_postal'] ?? '') ?></p>
            </div>

            <div class="col-md-3">
                <strong>Términos:</strong>
                <p><?= htmlspecialchars($datosTienda['terminos'] ?? '') ?></p>
            </div>

        </div>

        <form method="POST">
            <button type="submit" class="btn btn-danger">
                Sí, eliminar tienda
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
