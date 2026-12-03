<?php
declare(strict_types=1);

/**
 * Modelo POO para la tabla `tiendas`.
 */
class Tienda
{
    private PDO $db;

    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Obtiene todas las tiendas ordenadas por nombre.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                ORDER BY nombre_tienda ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una tienda por su identificador.
     *
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                WHERE id_tienda = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Inserta una nueva tienda en la base de datos.
     *
     * @param array<string, string> $datos
     */
    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        $sql = 'INSERT INTO tiendas (
                    id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                ) VALUES (
                    :id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos
                )';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ]);
    }

    /**
     * Actualiza una tienda existente conservando su identificador original.
     *
     * @param array<string, string> $datos
     */
    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id;
        $this->hydrate($datos);

        $sql = 'UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda   = :id_tienda';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
            ':id_tienda'     => $id,
        ]);
    }

    /**
     * Elimina una tienda por su identificador.
     */
    public function delete(string $id): bool
    {
        $sql = 'DELETE FROM tiendas WHERE id_tienda = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    /**
     * Valida y normaliza los datos de entrada para crear o editar una tienda.
     *
     * @param array<string, mixed> $input
     * @return array{datos: array<string, string>, errores: array<int, string>}
     */
    public function validar(array $input, bool $esCreacion = true): array
    {
        $datos = [
            'id_tienda'     => trim((string) ($input['id_tienda'] ?? '')),
            'nombre_tienda' => trim((string) ($input['nombre_tienda'] ?? '')),
            'direcc_tienda' => trim((string) ($input['direcc_tienda'] ?? '')),
            'ciudad'        => trim((string) ($input['ciudad'] ?? '')),
            'estado'        => strtoupper(trim((string) ($input['estado'] ?? ''))),
            'pais'          => strtoupper(trim((string) ($input['pais'] ?? ''))),
            'cod_postal'    => trim((string) ($input['cod_postal'] ?? '')),
            'terminos'      => trim((string) ($input['terminos'] ?? '')),
        ];

        $errores = [];
        $reglas = [
            'nombre_tienda' => ['Nombre de la tienda', 40],
            'direcc_tienda' => ['Dirección', 40],
            'ciudad'        => ['Ciudad', 15],
            'estado'        => ['Estado', 2],
            'pais'          => ['País', 3],
            'cod_postal'    => ['Código postal', 5],
            'terminos'      => ['Términos', 6],
        ];

        if ($esCreacion) {
            if ($datos['id_tienda'] === '') {
                $errores[] = 'El campo ID de tienda es obligatorio.';
            } elseif (mb_strlen($datos['id_tienda'], 'UTF-8') > 4) {
                $errores[] = 'El ID de tienda no puede superar los 4 caracteres.';
            } elseif ($this->getById($datos['id_tienda']) !== null) {
                $errores[] = 'Ya existe una tienda con el ID especificado.';
            }
        }

        foreach ($reglas as $campo => [$etiqueta, $max]) {
            if ($datos[$campo] === '') {
                $errores[] = "El campo {$etiqueta} es obligatorio.";
            } elseif (mb_strlen($datos[$campo], 'UTF-8') > $max) {
                $errores[] = "El campo {$etiqueta} no puede superar los {$max} caracteres.";
            }
        }

        return ['datos' => $datos, 'errores' => $errores];
    }

    /**
     * Asigna los datos del arreglo a las propiedades privadas del modelo.
     *
     * @param array<string, string> $datos
     */
    private function hydrate(array $datos): void
    {
        $this->id_tienda     = (string) ($datos['id_tienda'] ?? '');
        $this->nombre_tienda = (string) ($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = (string) ($datos['direcc_tienda'] ?? '');
        $this->ciudad        = (string) ($datos['ciudad'] ?? '');
        $this->estado        = (string) ($datos['estado'] ?? '');
        $this->pais          = (string) ($datos['pais'] ?? '');
        $this->cod_postal    = (string) ($datos['cod_postal'] ?? '');
        $this->terminos      = (string) ($datos['terminos'] ?? '');
    }
}
