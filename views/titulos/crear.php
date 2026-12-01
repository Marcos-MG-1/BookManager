
<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$publicadores = $titulo->obtenerPublicadores();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'id_titulo' => trim($_POST['id_titulo'] ?? ''),
        'titulo' => trim($_POST['titulo'] ?? ''),
        'tipo' => trim($_POST['tipo'] ?? ''),
        'id_pub' => trim($_POST['id_pub'] ?? ''),
        'precio' => ($_POST['precio'] ?? '') === '' ? null : $_POST['precio'],
        'avance' => ($_POST['avance'] ?? '') === '' ? null : $_POST['avance'],
        'total_ventas' => ($_POST['total_ventas'] ?? '') === '' ? null : $_POST['total_ventas'],
        'notas' => trim($_POST['notas'] ?? ''),
        'fecha_pub' => $_POST['fecha_pub'] ?? '',
        'contrato' => $_POST['contrato'] ?? ''
    ];

    if (
        $datos['id_titulo'] === '' ||
        $datos['titulo'] === '' ||
        $datos['tipo'] === '' ||
        $datos['id_pub'] === '' ||
        $datos['notas'] === '' ||
        $datos['fecha_pub'] === '' ||
        $datos['contrato'] === ''
    ) {
        $error = 'Completa todos los campos obligatorios.';

    } elseif (
        $datos['precio'] !== null &&
        (!is_numeric($datos['precio']) || $datos['precio'] < 0)
    ) {
        $error = 'El precio debe ser un número igual o mayor que cero.';

    } elseif (
        $datos['avance'] !== null &&
        !is_numeric($datos['avance'])
    ) {
        $error = 'El avance debe ser un número válido.';

    } elseif (
        $datos['total_ventas'] !== null &&
        filter_var($datos['total_ventas'], FILTER_VALIDATE_INT) === false
    ) {
        $error = 'El total de ventas debe ser un número entero.';

    } elseif (
        strlen($datos['id_titulo']) > 6 ||
        strlen($datos['titulo']) > 60 ||
        strlen($datos['tipo']) > 15
    ) {
        $error = 'Verifica la longitud de los campos.';

    } else {

        try {
            $titulo->crear($datos);

            header('Location: index.php?mensaje=creado');
            exit;

        } catch (PDOException $e) {
            $error = 'No se pudo registrar el título. Verifica que el ID no esté repetido y que los datos sean correctos.';
        }
    }
}

$tituloPagina = 'Registrar nuevo título';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Registrar nuevo título</h2>
    <p class="text-muted">
        Completa los datos del título que deseas registrar.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">ID del título *</label>
                    <input
                        type="text"
                        name="id_titulo"
                        class="form-control"
                        maxlength="6"
                        required
                        value="<?= htmlspecialchars($_POST['id_titulo'] ?? '') ?>">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre del título *</label>
                    <input
                        type="text"
                        name="titulo"
                        class="form-control"
                        maxlength="60"
                        required
                        value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo *</label>
                    <input
                        type="text"
                        name="tipo"
                        class="form-control"
                        maxlength="15"
                        required
                        value="<?= htmlspecialchars($_POST['tipo'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Publicador *</label>

                    <select name="id_pub" class="form-select" required>

                        <option value="">Selecciona un publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>

                            <option
                                value="<?= htmlspecialchars($publicador['id_pub']) ?>"
                                <?= (($_POST['id_pub'] ?? '') === $publicador['id_pub']) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($publicador['nombre_pub']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precio</label>
                    <input
                        type="number"
                        name="precio"
                        class="form-control"
                        min="0"
                        step="0.01"
                        value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Avance</label>
                    <input
                        type="number"
                        name="avance"
                        class="form-control"
                        step="0.01"
                        value="<?= htmlspecialchars($_POST['avance'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total de ventas</label>
                    <input
                        type="number"
                        name="total_ventas"
                        class="form-control"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($_POST['total_ventas'] ?? '') ?>">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Notas *</label>
                    <textarea
                        name="notas"
                        class="form-control"
                        rows="3"
                        required><?= htmlspecialchars($_POST['notas'] ?? '') ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha de publicación *</label>
                    <input
                        type="date"
                        name="fecha_pub"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($_POST['fecha_pub'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contrato *</label>

                    <select name="contrato" class="form-select" required>

                        <option value="">Selecciona una opción</option>

                        <option value="1"
                            <?= (($_POST['contrato'] ?? '') === '1') ? 'selected' : '' ?>>
                            Sí
                        </option>

                        <option value="0"
                            <?= (($_POST['contrato'] ?? '') === '0') ? 'selected' : '' ?>>
                            No
                        </option>

                    </select>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Guardar título
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
