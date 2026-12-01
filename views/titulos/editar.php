
<?php

require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$publicadores = $titulo->obtenerPublicadores();

$error = '';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$datosTitulo = $titulo->obtenerPorId($id);

if (!$datosTitulo) {
    die('El título que intentas editar no existe.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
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
        strlen($datos['titulo']) > 60 ||
        strlen($datos['tipo']) > 15
    ) {
        $error = 'Verifica la longitud de los campos.';

    } else {

        try {
            $titulo->actualizar($id, $datos);

            header('Location: index.php?mensaje=actualizado');
            exit;

        } catch (PDOException $e) {
            $error = 'No se pudo actualizar el título. Verifica los datos.';
        }
    }
}

// Función para conservar los datos escritos en el formulario
function valor(string $campo, array $datosTitulo): string
{
    return htmlspecialchars(
        (string) ($_POST[$campo] ?? $datosTitulo[$campo] ?? '')
    );
}

$tituloPagina = 'Editar título';
$paginaActiva = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">

    <h2 class="fw-bold">Editar título</h2>

    <p class="text-muted">
        Modifica los datos del título seleccionado.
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

                    <label class="form-label">ID del título</label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($datosTitulo['id_titulo']) ?>"
                        disabled>

                </div>

                <div class="col-md-8">

                    <label class="form-label">Nombre del título *</label>

                    <input
                        type="text"
                        name="titulo"
                        class="form-control"
                        maxlength="60"
                        required
                        value="<?= valor('titulo', $datosTitulo) ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Tipo *</label>

                    <input
                        type="text"
                        name="tipo"
                        class="form-control"
                        maxlength="15"
                        required
                        value="<?= valor('tipo', $datosTitulo) ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Publicador *</label>

                    <select name="id_pub" class="form-select" required>

                        <option value="">Selecciona un publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>

                            <option
                                value="<?= htmlspecialchars($publicador['id_pub']) ?>"
                                <?= (
                                    ($_POST['id_pub'] ?? $datosTitulo['id_pub'])
                                    === $publicador['id_pub']
                                ) ? 'selected' : '' ?>>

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
                        value="<?= valor('precio', $datosTitulo) ?>">

                </div>

                <div class="col-md-4">

                    <label class="form-label">Avance</label>

                    <input
                        type="number"
                        name="avance"
                        class="form-control"
                        step="0.01"
                        value="<?= valor('avance', $datosTitulo) ?>">

                </div>

                <div class="col-md-4">

                    <label class="form-label">Total de ventas</label>

                    <input
                        type="number"
                        name="total_ventas"
                        class="form-control"
                        min="0"
                        step="1"
                        value="<?= valor('total_ventas', $datosTitulo) ?>">

                </div>

                <div class="col-md-12">

                    <label class="form-label">Notas *</label>

                    <textarea
                        name="notas"
                        class="form-control"
                        rows="3"
                        required><?= valor('notas', $datosTitulo) ?></textarea>

                </div>

                <div class="col-md-6">

                    <label class="form-label">Fecha de publicación *</label>

                    <input
                        type="date"
                        name="fecha_pub"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars(
                            $_POST['fecha_pub'] ??
                            date('Y-m-d', strtotime($datosTitulo['fecha_pub']))
                        ) ?>">

                </div>

                <div class="col-md-6">

                    <label class="form-label">Contrato *</label>

                    <select name="contrato" class="form-select" required>

                        <option value="">Selecciona una opción</option>

                        <option
                            value="1"
                            <?= (($_POST['contrato'] ?? $datosTitulo['contrato']) === '1') ? 'selected' : '' ?>>
                            Sí
                        </option>

                        <option
                            value="0"
                            <?= (($_POST['contrato'] ?? $datosTitulo['contrato']) === '0') ? 'selected' : '' ?>>
                            No
                        </option>

                    </select>

                </div>

            </div>

            <div class="mt-4 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
