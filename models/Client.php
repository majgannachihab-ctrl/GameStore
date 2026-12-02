<?php

class Client
{
  private PDO $db;

  public function __construct()
  {
    $this->db = getConnexion();
  }

  public function emailExiste(string $email): bool
  {
    $stmt = $this->db->prepare('SELECT id FROM clients WHERE email = :email');
    $stmt->execute(['email' => $email]);
    return (bool)$stmt->fetch();
  }

  public function inscrire(string $nom, string $email, string $motDePasse): bool
  {
    $stmt = $this->db->prepare(
      'INSERT INTO clients (nom, email, mot_de_passe) VALUES (:nom, :email, :mdp)'
    );
    return $stmt->execute([
      'nom'   => $nom,
      'email' => $email,
      'mdp'   => password_hash($motDePasse, PASSWORD_BCRYPT),
    ]);
  }

  public function verifierConnexion(string $email, string $motDePasse): ?array
  {
    $stmt = $this->db->prepare('SELECT * FROM clients WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $client = $stmt->fetch();

    if ($client && password_verify($motDePasse, $client['mot_de_passe'])) {
      return $client;
    }
    return null;
  }
}