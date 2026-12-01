
<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$titulos = $titulo->obtenerTodos();

$mensaje = $_GET['mensaje'] ?? '';

$tituloPagina = 'Gestión de Títulos';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Gestión de Títulos</h2>
        <p class="text-muted">
            Listado de títulos registrados en BookManager.
        </p>
    </div>

    <a href="/bookmanager/views/titulos/crear.php" class="btn btn-primary">
        + Nuevo título
    </a>

</div>

<?php if ($mensaje === 'creado'): ?>

    <div class="alert alert-success">
        El título se registró correctamente.
    </div>

<?php elseif ($mensaje === 'actualizado'): ?>

    <div class="alert alert-success">
        Los datos del título se actualizaron correctamente.
    </div>

<?php elseif ($mensaje === 'eliminado'): ?>

    <div class="alert alert-success">
        El título se eliminó correctamente.
    </div>

<?php endif; ?>

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Publicador</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Fecha de publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($titulos) > 0): ?>

                        <?php foreach ($titulos as $fila): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($fila['id_titulo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($fila['titulo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($fila['tipo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($fila['nombre_pub']) ?>
                                </td>

                                <td>
                                    <?= $fila['precio'] !== null
                                        ? '$' . number_format((float) $fila['precio'], 2)
                                        : 'No definido' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string) ($fila['total_ventas'] ?? 0)) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($fila['fecha_pub']) ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="/bookmanager/views/titulos/editar.php?id=<?= urlencode($fila['id_titulo']) ?>"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <a href="/bookmanager/views/titulos/eliminar.php?id=<?= urlencode($fila['id_titulo']) ?>"
                                           class="btn btn-sm btn-danger">
                                            Eliminar
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay títulos registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
