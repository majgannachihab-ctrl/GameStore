<?php

class AuthController
{

  private Utilisateur $utilisateurModel;

  public function __construct()
  {
    $this->utilisateurModel = new Utilisateur();
  }

  public function afficherLogin(?string $erreur = null): void
  {
    // On relit le cookie "dernier_login" pour pré-remplir le champ identifiant
    $dernierLogin = $_COOKIE['dernier_login'] ?? '';
    afficherPageLogin($erreur, $dernierLogin);
  }

  public function connexion(): void
  {
    $login = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($login === '' || $motDePasse === '') {
      $this->afficherLogin("Veuillez remplir tous les champs.");
      return;
    }

    $utilisateur = $this->utilisateurModel->verifierConnexion($login, $motDePasse);

    if (!$utilisateur) {
      $this->afficherLogin("Identifiants incorrects.");
      return;
    }

    // ---- SESSION : sert à savoir qu'on est connecté sur toutes les pages ----
    $_SESSION['admin_id'] = $utilisateur['id'];
    $_SESSION['admin_login'] = $utilisateur['login'];

    // ---- COOKIE : mémorise l'identifiant pendant 30 jours pour le pré-remplir ----
    setcookie('dernier_login', $login, time() + 30 * 24 * 3600, '/');

    header('Location: ' . BASE_URL . '/index.php?page=jeux');
    exit;
  }

  public function deconnexion(): void
  {
    // On vide la session (déconnexion), mais on garde le cookie "dernier_login"
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . '/index.php?page=login');
    exit;
  }

  public static function verifierAuthentification(): void
  {
    if (empty($_SESSION['admin_id'])) {
      header('Location: ' . BASE_URL . '/index.php?page=login');
      exit;
    }
  }
}
