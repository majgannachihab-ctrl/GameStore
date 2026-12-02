<?php

class Jeu
{
  private PDO $db;

  public function __construct()
  {
    $this->db = getConnexion();
  }

  public function getAll(string $recherche = ''): array
  {
    $sql = 'SELECT j.*, c.nom AS categorie_nom
                FROM jeux j
                LEFT JOIN categories c ON j.categorie_id = c.id';

    $params = [];
    if ($recherche !== '') {
      $sql .= ' WHERE j.titre LIKE :recherche';
      $params['recherche'] = '%' . $recherche . '%';
    }
    $sql .= ' ORDER BY j.id DESC';

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
  }

  public function getById(int $id): ?array
  {
    $stmt = $this->db->prepare(
      'SELECT j.*, c.nom AS categorie_nom
             FROM jeux j
             LEFT JOIN categories c ON j.categorie_id = c.id
             WHERE j.id = :id'
    );
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch();
    return $result ?: null;
  }

  public function create(array $data): bool
  {
    $stmt = $this->db->prepare(
      'INSERT INTO jeux (titre, description, prix, date_sortie, image, categorie_id)
             VALUES (:titre, :description, :prix, :date_sortie, :image, :categorie_id)'
    );
    return $stmt->execute([
      'titre'        => $data['titre'],
      'description'  => $data['description'],
      'prix'         => $data['prix'],
      'date_sortie'  => $data['date_sortie'],
      'image'        => $data['image'],
      'categorie_id' => $data['categorie_id'],
    ]);
  }

  public function update(int $id, array $data): bool
  {
    $sql = 'UPDATE jeux SET titre = :titre, description = :description,
                prix = :prix, date_sortie = :date_sortie, categorie_id = :categorie_id';
    $params = [
      'titre'        => $data['titre'],
      'description'  => $data['description'],
      'prix'         => $data['prix'],
      'date_sortie'  => $data['date_sortie'],
      'categorie_id' => $data['categorie_id'],
      'id'           => $id,
    ];

    if (!empty($data['image'])) {
      $sql .= ', image = :image';
      $params['image'] = $data['image'];
    }

    $sql .= ' WHERE id = :id';
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($params);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->db->prepare('DELETE FROM jeux WHERE id = :id');
    return $stmt->execute(['id' => $id]);
  }
}