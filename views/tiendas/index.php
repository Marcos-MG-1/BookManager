
<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$tiendas = $tienda->obtenerTodas();

$mensaje = $_GET['mensaje'] ?? '';

$tituloPagina = 'Gestión de Tiendas';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Gestión de Tiendas</h2>
        <p class="text-muted">
            Listado de tiendas registradas en BookManager.
        </p>
    </div>

    <a href="/views/tiendas/crear.php" class="btn btn-primary">
        + Nueva tienda
    </a>
</div>

<?php if ($mensaje === 'creada'): ?>
    <div class="alert alert-success">
        La tienda se registró correctamente.
    </div>
<?php elseif ($mensaje === 'actualizada'): ?>
    <div class="alert alert-success">
        Los datos se actualizaron correctamente.
    </div>
<?php elseif ($mensaje === 'eliminada'): ?>
    <div class="alert alert-success">
        La tienda se eliminó correctamente.
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($tiendas) > 0): ?>

                        <?php foreach ($tiendas as $fila): ?>

                            <tr>
                                <td><?= htmlspecialchars($fila['id_tienda']) ?></td>
                                <td><?= htmlspecialchars($fila['nombre_tienda']) ?></td>
                                <td><?= htmlspecialchars($fila['direcc_tienda']) ?></td>
                                <td><?= htmlspecialchars($fila['ciudad']) ?></td>
                                <td><?= htmlspecialchars($fila['estado']) ?></td>
                                <td><?= htmlspecialchars($fila['pais']) ?></td>
                                <td><?= htmlspecialchars($fila['cod_postal']) ?></td>
                                <td><?= htmlspecialchars($fila['terminos']) ?></td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="/views/tiendas/editar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <a href="/views/tiendas/eliminar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                                           class="btn btn-sm btn-danger">
                                            Eliminar
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No hay tiendas registradas.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
