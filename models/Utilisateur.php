<?php

class Utilisateur
{
  private PDO $db;

  public function __construct()
  {
    $this->db = getConnexion();
  }

  public function verifierConnexion(string $login, string $motDePasse): ?array
  {
    $stmt = $this->db->prepare('SELECT * FROM utilisateurs WHERE login = :login LIMIT 1');
    $stmt->execute(['login' => $login]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
      return $utilisateur;
    }
    return null;
  }
}