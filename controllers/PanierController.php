<?php

class PanierController
{
  private Jeu $jeuModel;

  public function __construct()
  {
    $this->jeuModel = new Jeu();
  }

  private function sauvegarderCookiePanier(): void
  {
    // Le panier est aussi sauvegardé en cookie (30 jours) pour survivre
    // à la fermeture du navigateur, en plus de la session active.
    setcookie('panier', json_encode($_SESSION['panier']), time() + 30 * 24 * 3600, '/');
  }

  public function ajouter(): void
  {
    ClientController::verifierConnexionClient();

    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
      $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
      $this->sauvegarderCookiePanier();
    }

    header('Location: ' . BASE_URL . '/index.php?page=catalogue');
    exit;
  }

  public function retirer(): void
  {
    ClientController::verifierConnexionClient();

    $id = (int)($_GET['id'] ?? 0);
    unset($_SESSION['panier'][$id]);
    $this->sauvegarderCookiePanier();

    header('Location: ' . BASE_URL . '/index.php?page=panier');
    exit;
  }

  public function vider(): void
  {
    ClientController::verifierConnexionClient();

    $_SESSION['panier'] = [];
    $this->sauvegarderCookiePanier();

    header('Location: ' . BASE_URL . '/index.php?page=panier');
    exit;
  }

  public function afficher(): void
  {
    ClientController::verifierConnexionClient();

    $lignes = [];
    $total = 0.0;

    foreach ($_SESSION['panier'] as $jeuId => $quantite) {
      $jeu = $this->jeuModel->getById((int)$jeuId);
      if ($jeu) {
        $sousTotal = (float)$jeu['prix'] * $quantite;
        $total += $sousTotal;
        $lignes[] = ['jeu' => $jeu, 'quantite' => $quantite, 'sous_total' => $sousTotal];
      }
    }

    afficherPanier($lignes, $total);
  }

  public function confirmer(): void
  {
    ClientController::verifierConnexionClient();

    if (empty($_SESSION['panier'])) {
      header('Location: ' . BASE_URL . '/index.php?page=panier');
      exit;
    }

    $lignes = [];
    $total = 0.0;

    foreach ($_SESSION['panier'] as $jeuId => $quantite) {
      $jeu = $this->jeuModel->getById((int)$jeuId);
      if ($jeu) {
        $total += (float)$jeu['prix'] * $quantite;
        $lignes[] = [
          'jeu_id' => $jeu['id'],
          'quantite' => $quantite,
          'prix_unitaire' => $jeu['prix'],
        ];
      }
    }

    $commandeModel = new Commande();
    $commandeId = $commandeModel->creer($_SESSION['client_id'], $lignes, $total);

    // Panier vidé (session ET cookie) après confirmation
    $_SESSION['panier'] = [];
    setcookie('panier', '', time() - 3600, '/');

    afficherConfirmationCommande($commandeId, $total);
  }
}
