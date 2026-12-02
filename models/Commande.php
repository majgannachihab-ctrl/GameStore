<?php

class Commande
{
  private PDO $db;

  public function __construct()
  {
    $this->db = getConnexion();
  }

  /**
   * Crée une commande et ses lignes à partir du panier.
   * $lignes = [ ['jeu_id' => int, 'quantite' => int, 'prix_unitaire' => float], ... ]
   */
  public function creer(int $clientId, array $lignes, float $total): int
  {
    $this->db->beginTransaction();

    $stmt = $this->db->prepare(
      'INSERT INTO commandes (client_id, total) VALUES (:client_id, :total)'
    );
    $stmt->execute(['client_id' => $clientId, 'total' => $total]);
    $commandeId = (int)$this->db->lastInsertId();

    $stmtLigne = $this->db->prepare(
      'INSERT INTO commande_lignes (commande_id, jeu_id, quantite, prix_unitaire)
             VALUES (:commande_id, :jeu_id, :quantite, :prix_unitaire)'
    );
    foreach ($lignes as $ligne) {
      $stmtLigne->execute([
        'commande_id'   => $commandeId,
        'jeu_id'        => $ligne['jeu_id'],
        'quantite'      => $ligne['quantite'],
        'prix_unitaire' => $ligne['prix_unitaire'],
      ]);
    }

    $this->db->commit();
    return $commandeId;
  }
}