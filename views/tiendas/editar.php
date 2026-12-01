
<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$datosActuales = $tienda->obtenerPorId($id);

if (!$datosActuales) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    if ($datos['nombre_tienda'] === '') {
        $error = 'El nombre de la tienda es obligatorio.';
    } elseif (
        strlen($datos['nombre_tienda']) > 40 ||
        strlen($datos['direcc_tienda']) > 40 ||
        strlen($datos['ciudad']) > 15 ||
        strlen($datos['estado']) > 2 ||
        strlen($datos['pais']) > 3 ||
        strlen($datos['cod_postal']) > 5 ||
        strlen($datos['terminos']) > 6
    ) {
        $error = 'Verifica la longitud de los campos.';
    } else {
        try {
            $tienda->actualizar($id, $datos);
            header('Location: index.php?mensaje=actualizada');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudieron actualizar los datos de la tienda.';
        }
    }
}

function valorCampo($campo, $datosActuales)
{
    return htmlspecialchars(
        $_POST[$campo] ?? $datosActuales[$campo] ?? ''
    );
}

$tituloPagina = 'Editar tienda';
$paginaActiva = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Editar tienda</h2>
    <p class="text-muted">Modifica la información de la tienda seleccionada.</p>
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
                    <label class="form-label">ID de tienda</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($id) ?>"
                        disabled
                    >
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre de tienda *</label>
                    <input
                        type="text"
                        name="nombre_tienda"
                        class="form-control"
                        maxlength="40"
                        required
                        value="<?= valorCampo('nombre_tienda', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-12">
                    <label class="form-label">Dirección</label>
                    <input
                        type="text"
                        name="direcc_tienda"
                        class="form-control"
                        maxlength="40"
                        value="<?= valorCampo('direcc_tienda', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ciudad</label>
                    <input
                        type="text"
                        name="ciudad"
                        class="form-control"
                        maxlength="15"
                        value="<?= valorCampo('ciudad', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input
                        type="text"
                        name="estado"
                        class="form-control"
                        maxlength="2"
                        value="<?= valorCampo('estado', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">País</label>
                    <input
                        type="text"
                        name="pais"
                        class="form-control"
                        maxlength="3"
                        value="<?= valorCampo('pais', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Código postal</label>
                    <input
                        type="text"
                        name="cod_postal"
                        class="form-control"
                        maxlength="5"
                        value="<?= valorCampo('cod_postal', $datosActuales) ?>"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Términos</label>
                    <input
                        type="text"
                        name="terminos"
                        class="form-control"
                        maxlength="6"
                        placeholder="Ej. Net 30"
                        value="<?= valorCampo('terminos', $datosActuales) ?>"
                    >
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
