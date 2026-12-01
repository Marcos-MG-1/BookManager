
<?php

require_once __DIR__ . '/../config/database.php';

class Tienda
{
    private PDO $conexion;

    public function __construct()
    {
        $database = new Database();
        $this->conexion = $database->conectar();
    }

    // Obtener todas las tiendas
    public function obtenerTodas(): array
    {
        $sql = "SELECT * FROM tiendas ORDER BY id_tienda";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar una tienda por su ID
    public function obtenerPorId(string $id): array|false
    {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);
        $consulta->execute();

        return $consulta->fetch();
    }

    // Registrar una tienda
    public function crear(array $datos): bool
    {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad,
                 estado, pais, cod_postal, terminos)
                VALUES
                (:id, :nombre, :direccion, :ciudad,
                 :estado, :pais, :postal, :terminos)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $datos['id_tienda'],
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    // Actualizar una tienda
    public function actualizar(string $id, array $datos): bool
    {
        $sql = "UPDATE tiendas SET
                nombre_tienda = :nombre,
                direcc_tienda = :direccion,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :postal,
                terminos = :terminos
                WHERE id_tienda = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
            ':id' => $id
        ]);
    }

    // Eliminar una tienda
    public function eliminar(string $id): bool
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);

        return $consulta->execute();
    }
}
