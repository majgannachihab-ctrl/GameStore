<?php

class ClientController
{
  private Client $clientModel;

  public function __construct()
  {
    $this->clientModel = new Client();
  }

  public function afficherLogin(?string $erreur = null): void
  {
    $dernierEmail = $_COOKIE['dernier_email_client'] ?? '';
    afficherPageLoginClient($erreur, $dernierEmail);
  }

  public function connexion(): void
  {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
      $this->afficherLogin("Veuillez remplir tous les champs.");
      return;
    }

    $client = $this->clientModel->verifierConnexion($email, $motDePasse);

    if (!$client) {
      $this->afficherLogin("Email ou mot de passe incorrect.");
      return;
    }

    // ---- SESSION : identifie le client connecté sur toutes les pages ----
    $_SESSION['client_id'] = $client['id'];
    $_SESSION['client_nom'] = $client['nom'];

    // ---- COOKIE : mémorise l'email 30 jours pour préremplir le prochain login ----
    setcookie('dernier_email_client', $email, time() + 30 * 24 * 3600, '/');

    header('Location: ' . BASE_URL . '/index.php?page=catalogue');
    exit;
  }

  public function afficherInscription(?string $erreur = null, array $valeurs = []): void
  {
    afficherPageInscriptionClient($erreur, $valeurs);
  }

  public function inscrire(): void
  {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $valeurs = ['nom' => $nom, 'email' => $email];

    if ($nom === '' || $email === '' || $motDePasse === '') {
      $this->afficherInscription("Veuillez remplir tous les champs.", $valeurs);
      return;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $this->afficherInscription("Email invalide.", $valeurs);
      return;
    }
    if (strlen($motDePasse) < 6) {
      $this->afficherInscription("Le mot de passe doit contenir au moins 6 caractères.", $valeurs);
      return;
    }
    if ($motDePasse !== $confirmation) {
      $this->afficherInscription("Les mots de passe ne correspondent pas.", $valeurs);
      return;
    }
    if ($this->clientModel->emailExiste($email)) {
      $this->afficherInscription("Un compte existe déjà avec cet email.", $valeurs);
      return;
    }

    $this->clientModel->inscrire($nom, $email, $motDePasse);

    // Connexion automatique après inscription
    $client = $this->clientModel->verifierConnexion($email, $motDePasse);
    $_SESSION['client_id'] = $client['id'];
    $_SESSION['client_nom'] = $client['nom'];
    setcookie('dernier_email_client', $email, time() + 30 * 24 * 3600, '/');

    header('Location: ' . BASE_URL . '/index.php?page=catalogue');
    exit;
  }

  public function deconnexion(): void
  {
    // On retire uniquement les infos client de la session (le panier cookie reste,
    // il sera restauré automatiquement à la prochaine connexion).
    unset($_SESSION['client_id'], $_SESSION['client_nom']);
    header('Location: ' . BASE_URL . '/index.php?page=catalogue');
    exit;
  }

  public static function verifierConnexionClient(): void
  {
    if (empty($_SESSION['client_id'])) {
      header('Location: ' . BASE_URL . '/index.php?page=client-login');
      exit;
    }
  }
}
