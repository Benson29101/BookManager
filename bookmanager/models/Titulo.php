<?php
class Titulo
{
    private PDO $db;

    // Encapsulamiento
    private ?string $id_titulo = null;
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '1';

    public function __construct(PDO $db) { $this->db = $db; }

    // Getters y Setters
    public function getIdTitulo(): ?string { return $this->id_titulo; }
    public function setIdTitulo(?string $v): void { $this->id_titulo = $v; }

    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $v): void { $this->titulo = trim($v); }

    public function getTipo(): string { return $this->tipo; }
    public function setTipo(string $v): void { $this->tipo = trim($v); }

    public function getIdPub(): string { return $this->id_pub; }
    public function setIdPub(string $v): void { $this->id_pub = trim($v); }

    public function getPrecio(): ?float { return $this->precio; }
    public function setPrecio(?float $v): void { $this->precio = $v; }

    public function getAvance(): ?float { return $this->avance; }
    public function setAvance(?float $v): void { $this->avance = $v; }

    public function getTotalVentas(): ?int { return $this->total_ventas; }
    public function setTotalVentas(?int $v): void { $this->total_ventas = $v; }

    public function getNotas(): string { return $this->notas; }
    public function setNotas(string $v): void { $this->notas = trim($v); }

    public function getFechaPub(): string { return $this->fecha_pub; }
    public function setFechaPub(string $v): void { $this->fecha_pub = trim($v); }

    public function getContrato(): string { return $this->contrato; }
    public function setContrato(string $v): void { $this->contrato = trim($v); }

    // Métodos CRUD y lógica
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON t.id_pub = p.id_pub ORDER BY t.id_titulo"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES (:id, :tit, :tipo, :idpub, :precio, :avance, :ventas, :notas, :fecha, :contrato)"
        );
        return $stmt->execute($this->mapear($d, false));
    }

    public function update(string $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE titulos SET titulo=:tit, tipo=:tipo, id_pub=:idpub, precio=:precio,
             avance=:avance, total_ventas=:ventas, notas=:notas, fecha_pub=:fecha, contrato=:contrato
             WHERE id_titulo=:id"
        );
        $params = $this->mapear($d, true);
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    private function mapear(array $d, bool $esUpdate): array
    {
        $params = [
            ':tit'      => $d['titulo'],
            ':tipo'     => $d['tipo'],
            ':idpub'    => $d['id_pub'],
            ':precio'   => ($d['precio'] === '') ? null : (float)$d['precio'],
            ':avance'   => ($d['avance'] === '') ? null : (float)$d['avance'],
            ':ventas'   => ($d['total_ventas'] === '') ? null : (int)$d['total_ventas'],
            ':notas'    => $d['notas'],
            ':fecha'    => $d['fecha_pub'] . ' 12:00:00',
            ':contrato' => $d['contrato'],
        ];
        if (!$esUpdate) { $params[':id'] = $d['id_titulo']; }
        return $params;
    }
}