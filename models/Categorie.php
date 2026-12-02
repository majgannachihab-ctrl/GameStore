<?php

class Categorie
{
  private PDO $db;

  public function __construct()
  {
    $this->db = getConnexion();
  }

  public function getAll(): array
  {
    return $this->db->query('SELECT * FROM categories ORDER BY nom ASC')->fetchAll();
  }

  public function getById(int $id): ?array
  {
    $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch();
    return $result ?: null;
  }

  public function create(string $nom): bool
  {
    $stmt = $this->db->prepare('INSERT INTO categories (nom) VALUES (:nom)');
    return $stmt->execute(['nom' => $nom]);
  }

  public function update(int $id, string $nom): bool
  {
    $stmt = $this->db->prepare('UPDATE categories SET nom = :nom WHERE id = :id');
    return $stmt->execute(['nom' => $nom, 'id' => $id]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
    return $stmt->execute(['id' => $id]);
  }
}