<?php
declare(strict_types=1);

/**
 * Modelo POO para la tabla `titulos` y consulta de `publicadores`.
 */
class Titulo
{
    private PDO $db;

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '0';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Obtiene todos los títulos junto con el nombre de su editorial.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                       t.total_ventas, t.notas, t.fecha_pub, t.contrato, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un título por su identificador.
     *
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $sql = 'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                       t.total_ventas, t.notas, t.fecha_pub, t.contrato, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Consulta los publicadores disponibles para el selector de editoriales.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublicadores(): array
    {
        $sql = 'SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Verifica en base de datos si el identificador de editorial existe.
     */
    public function publicadorExiste(string $idPub): bool
    {
        $sql = 'SELECT 1 FROM publicadores WHERE id_pub = :id_pub LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_pub' => $idPub]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Inserta un nuevo título en la base de datos.
     *
     * @param array<string, mixed> $datos
     */
    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        $sql = 'INSERT INTO titulos (
                    id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                ) VALUES (
                    :id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato
                )';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ]);
    }

    /**
     * Actualiza un título existente conservando su identificador original.
     *
     * @param array<string, mixed> $datos
     */
    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id;
        $this->hydrate($datos);

        $sql = 'UPDATE titulos
                SET titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato
                WHERE id_titulo  = :id_titulo';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
            ':id_titulo'    => $id,
        ]);
    }

    /**
     * Elimina un título por su identificador.
     */
    public function delete(string $id): bool
    {
        $sql = 'DELETE FROM titulos WHERE id_titulo = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    /**
     * Valida y normaliza los datos del formulario de título.
     *
     * @param array<string, mixed> $input
     * @return array{datos: array<string, mixed>, errores: array<int, string>}
     */
    public function validar(array $input, bool $esCreacion = true): array
    {
        $precioRaw = trim((string) ($input['precio'] ?? ''));
        $avanceRaw = trim((string) ($input['avance'] ?? ''));
        $ventasRaw = trim((string) ($input['total_ventas'] ?? ''));
        $fechaRaw  = trim((string) ($input['fecha_pub'] ?? ''));

        $datos = [
            'id_titulo'        => trim((string) ($input['id_titulo'] ?? '')),
            'titulo'           => trim((string) ($input['titulo'] ?? '')),
            'tipo'             => trim((string) ($input['tipo'] ?? '')),
            'id_pub'           => trim((string) ($input['id_pub'] ?? '')),
            'precio'           => $precioRaw === '' ? null : $precioRaw,
            'avance'           => $avanceRaw === '' ? null : $avanceRaw,
            'total_ventas'     => $ventasRaw === '' ? null : $ventasRaw,
            'notas'            => trim((string) ($input['notas'] ?? '')),
            'fecha_pub'        => $fechaRaw,
            'fecha_pub_input'  => $fechaRaw,
            'contrato'         => trim((string) ($input['contrato'] ?? '')),
        ];

        $errores = [];

        if ($esCreacion) {
            if ($datos['id_titulo'] === '') {
                $errores[] = 'El campo ID de título es obligatorio.';
            } elseif (mb_strlen($datos['id_titulo'], 'UTF-8') > 6) {
                $errores[] = 'El ID de título no puede superar los 6 caracteres.';
            } elseif ($this->getById($datos['id_titulo']) !== null) {
                $errores[] = 'Ya existe un título con el ID especificado.';
            }
        }

        if ($datos['titulo'] === '') {
            $errores[] = 'El campo Título es obligatorio.';
        } elseif (mb_strlen($datos['titulo'], 'UTF-8') > 60) {
            $errores[] = 'El Título no puede superar los 60 caracteres.';
        }

        if ($datos['tipo'] === '') {
            $errores[] = 'El campo Tipo es obligatorio.';
        } elseif (mb_strlen($datos['tipo'], 'UTF-8') > 15) {
            $errores[] = 'El Tipo no puede superar los 15 caracteres.';
        }

        if ($datos['id_pub'] === '') {
            $errores[] = 'Debe seleccionar una editorial válida.';
        } elseif (mb_strlen($datos['id_pub'], 'UTF-8') > 4 || !$this->publicadorExiste($datos['id_pub'])) {
            $errores[] = 'La editorial seleccionada no existe en la base de datos.';
        }

        if ($precioRaw !== '') {
            if (!is_numeric($precioRaw) || (float) $precioRaw < 0) {
                $errores[] = 'El Precio debe ser un número mayor o igual a cero.';
            } else {
                $datos['precio'] = (float) $precioRaw;
            }
        }

        if ($avanceRaw !== '') {
            if (!is_numeric($avanceRaw) || (float) $avanceRaw < 0) {
                $errores[] = 'El Avance debe ser un número válido mayor o igual a cero.';
            } else {
                $datos['avance'] = (float) $avanceRaw;
            }
        }

        if ($ventasRaw !== '') {
            $ventasInt = filter_var($ventasRaw, FILTER_VALIDATE_INT);
            if ($ventasInt === false || $ventasInt < 0) {
                $errores[] = 'El Total de ventas debe ser un número entero válido.';
            } else {
                $datos['total_ventas'] = $ventasInt;
            }
        }

        if (mb_strlen($datos['notas'], 'UTF-8') > 255) {
            $errores[] = 'Las Notas no pueden superar los 255 caracteres.';
        }

        $fechaSql = $this->normalizarFecha($fechaRaw);
        if ($fechaSql === null) {
            $errores[] = 'La Fecha de publicación debe tener un formato de fecha y hora válido.';
        } else {
            $datos['fecha_pub'] = $fechaSql;
        }

        if (!in_array($datos['contrato'], ['0', '1'], true)) {
            $errores[] = 'El campo Contrato debe ser 0 (No) o 1 (Sí).';
        }

        return ['datos' => $datos, 'errores' => $errores];
    }

    /**
     * Convierte una fecha de formulario (`datetime-local` o SQL) al formato `Y-m-d H:i:s`.
     */
    private function normalizarFecha(string $fecha): ?string
    {
        if ($fecha === '') {
            return null;
        }

        $formatos = ['Y-m-d\TH:i:s', 'Y-m-d\TH:i', 'Y-m-d H:i:s', 'Y-m-d H:i'];
        foreach ($formatos as $formato) {
            $dt = DateTimeImmutable::createFromFormat($formato, $fecha);
            if ($dt instanceof DateTimeImmutable && $dt->format($formato) === $fecha) {
                return $dt->format('Y-m-d H:i:s');
            }
        }

        return null;
    }

    /**
     * Asigna los datos del arreglo a las propiedades privadas del modelo.
     *
     * @param array<string, mixed> $datos
     */
    private function hydrate(array $datos): void
    {
        $this->id_titulo    = (string) ($datos['id_titulo'] ?? '');
        $this->titulo       = (string) ($datos['titulo'] ?? '');
        $this->tipo         = (string) ($datos['tipo'] ?? '');
        $this->id_pub       = (string) ($datos['id_pub'] ?? '');
        $this->precio       = $datos['precio'] === null ? null : (float) $datos['precio'];
        $this->avance       = $datos['avance'] === null ? null : (float) $datos['avance'];
        $this->total_ventas = $datos['total_ventas'] === null ? null : (int) $datos['total_ventas'];
        $this->notas        = (string) ($datos['notas'] ?? '');
        $this->fecha_pub    = (string) ($datos['fecha_pub'] ?? '');
        $this->contrato     = (string) ($datos['contrato'] ?? '0');
    }
}
