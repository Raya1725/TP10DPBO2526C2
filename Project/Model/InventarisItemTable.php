<?php

class InventarisItemTable
{

    public function __construct(private PDO $db)
    {

    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM inventaris_item");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByIdInventaris(string $id_inventaris): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM inventaris_item WHERE id_inventaris = :id_inventaris");
        $stmt->execute([':id_inventaris' => $id_inventaris]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function getByIdItem(string $id_item): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM inventaris_item WHERE id_item = :id_item");
        $stmt->execute([':id_item' => $id_item]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    public function create(string $id_inventaris, string $id_item): bool
    {
        $stmt = $this->db->prepare("INSERT INTO inventaris_item (id_inventaris, id_item) VALUES (:id_inventaris, :id_item)");
        return $stmt->execute([
            ':id_inventaris' => $id_inventaris,
            ':id_item' => $id_item,
        ]);
    }

    public function updateIdInventaris(string $id_inventaris, $id_item): bool
    {
        $stmt = $this->db->prepare("UPDATE inventaris_item SET id_inventaris = :id_inventaris WHERE id_item = :id_item");
        return $stmt->execute([
            ':id_inventaris' => $id_inventaris,
            ':id_item' => $id_item,
        ]);
    }

    public function updateIdItem(string $id_inventaris, $id_item): bool
    {
        $stmt = $this->db->prepare("UPDATE inventaris_item SET id_item = :id_item WHERE id_inventaris = :id_inventaris");
        return $stmt->execute([
            ':id_item' => $id_item,
            ':id_inventaris' => $id_inventaris,
        ]);
    }

    public function deleteFromIdInventaris(string $id_inventaris): bool
    {
        $stmt = $this->db->prepare("DELETE FROM inventaris_item WHERE id_inventaris = :id_inventaris");
        return $stmt->execute([
            ':id_inventaris' => $id_inventaris,
        ]);
    }

    public function deleteFromIdItem(string $id_item): bool
    {
        $stmt = $this->db->prepare("DELETE FROM inventaris_item WHERE id_item = :id_item");
        return $stmt->execute([
            ':id_item' => $id_item,
        ]);
    }
}