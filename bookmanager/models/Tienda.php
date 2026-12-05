<?php
class Tienda
{
    private PDO $db;
    
    // Encapsulamiento
    private ?string $id_tienda = null;
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db) { $this->db = $db; }

    // Getters y Setters
    public function getIdTienda(): ?string { return $this->id_tienda; }
    public function setIdTienda(?string $v): void { $this->id_tienda = $v; }
    
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function setNombreTienda(string $v): void { $this->nombre_tienda = trim($v); }

    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function setDireccTienda(string $v): void { $this->direcc_tienda = trim($v); }

    public function getCiudad(): string { return $this->ciudad; }
    public function setCiudad(string $v): void { $this->ciudad = trim($v); }

    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $v): void { $this->estado = trim($v); }

    public function getPais(): string { return $this->pais; }
    public function setPais(string $v): void { $this->pais = trim($v); }

    public function getCodPostal(): string { return $this->cod_postal; }
    public function setCodPostal(string $v): void { $this->cod_postal = trim($v); }

    public function getTerminos(): string { return $this->terminos; }
    public function setTerminos(string $v): void { $this->terminos = trim($v); }

    // Métodos CRUD
    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY id_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id, :nom, :dir, :ciudad, :estado, :pais, :cp, :term)"
        );
        return $stmt->execute([
            ':id' => $d['id_tienda'], ':nom' => $d['nombre_tienda'],
            ':dir' => $d['direcc_tienda'], ':ciudad' => $d['ciudad'],
            ':estado' => $d['estado'], ':pais' => $d['pais'],
            ':cp' => $d['cod_postal'], ':term' => $d['terminos']
        ]);
    }

    public function update(string $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tiendas SET nombre_tienda=:nom, direcc_tienda=:dir, ciudad=:ciudad,
             estado=:estado, pais=:pais, cod_postal=:cp, terminos=:term WHERE id_tienda=:id"
        );
        return $stmt->execute([
            ':id' => $id, ':nom' => $d['nombre_tienda'],
            ':dir' => $d['direcc_tienda'], ':ciudad' => $d['ciudad'],
            ':estado' => $d['estado'], ':pais' => $d['pais'],
            ':cp' => $d['cod_postal'], ':term' => $d['terminos']
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }
}