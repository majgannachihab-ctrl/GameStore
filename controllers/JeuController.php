<?php

class JeuController
{
  private Jeu $jeuModel;
  private Categorie $categorieModel;

  public function __construct()
  {
    AuthController::verifierAuthentification();
    $this->jeuModel = new Jeu();
    $this->categorieModel = new Categorie();
  }

  public function liste(): void
  {
    $rechercheGet = trim($_GET['recherche'] ?? '');

    // ---- COOKIE : on mémorise la dernière recherche pendant 7 jours ----
    if ($rechercheGet !== '') {
      setcookie('dernier_recherche', $rechercheGet, time() + 7 * 24 * 3600, '/');
    }

    // Le champ affiché reprend la recherche en cours, sinon la dernière mémorisée
    $rechercheAffichee = $rechercheGet !== '' ? $rechercheGet : ($_COOKIE['dernier_recherche'] ?? '');

    $jeux = $this->jeuModel->getAll($rechercheGet);
    afficherListeJeux($jeux, $rechercheAffichee);
  }

  public function afficherAjout(?string $erreur = null): void
  {
    $categories = $this->categorieModel->getAll();
    afficherFormulaireJeu('ajouter', $categories, null, $erreur);
  }

  public function ajouter(): void
  {
    $erreur = $this->validerFormulaire($_POST);
    if ($erreur) {
      $this->afficherAjout($erreur);
      return;
    }

    $image = $this->traiterUpload();

    $this->jeuModel->create([
      'titre'        => trim($_POST['titre']),
      'description'  => trim($_POST['description'] ?? ''),
      'prix'         => (float)$_POST['prix'],
      'date_sortie'  => $_POST['date_sortie'] ?: null,
      'image'        => $image,
      'categorie_id' => (int)$_POST['categorie_id'],
    ]);

    header('Location: ' . BASE_URL . '/index.php?page=jeux');
    exit;
  }

  public function afficherModification(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $jeu = $this->jeuModel->getById($id);
    $categories = $this->categorieModel->getAll();

    if (!$jeu) {
      header('Location: ' . BASE_URL . '/index.php?page=jeux');
      exit;
    }
    afficherFormulaireJeu('modifier', $categories, $jeu, null);
  }

  public function modifier(): void
  {
    $id = (int)($_POST['id'] ?? 0);
    $erreur = $this->validerFormulaire($_POST);
    $categories = $this->categorieModel->getAll();

    if ($erreur) {
      $jeu = $this->jeuModel->getById($id);
      afficherFormulaireJeu('modifier', $categories, $jeu, $erreur);
      return;
    }

    $image = $this->traiterUpload();

    $this->jeuModel->update($id, [
      'titre'        => trim($_POST['titre']),
      'description'  => trim($_POST['description'] ?? ''),
      'prix'         => (float)$_POST['prix'],
      'date_sortie'  => $_POST['date_sortie'] ?: null,
      'image'        => $image,
      'categorie_id' => (int)$_POST['categorie_id'],
    ]);

    header('Location: ' . BASE_URL . '/index.php?page=jeux');
    exit;
  }

  public function supprimer(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $this->jeuModel->delete($id);
    header('Location: ' . BASE_URL . '/index.php?page=jeux');
    exit;
  }

  public function details(): void
  {
    header('Content-Type: application/json');
    $id = (int)($_GET['id'] ?? 0);
    $jeu = $this->jeuModel->getById($id);

    if (!$jeu) {
      http_response_code(404);
      echo json_encode(['erreur' => 'Jeu introuvable']);
      exit;
    }

    echo json_encode($jeu);
    exit;
  }

  private function validerFormulaire(array $data): ?string
  {
    if (trim($data['titre'] ?? '') === '') {
      return "Le titre est obligatoire.";
    }
    if (!isset($data['prix']) || !is_numeric($data['prix']) || (float)$data['prix'] < 0) {
      return "Le prix doit être un nombre positif.";
    }
    if (empty($data['categorie_id'])) {
      return "Veuillez sélectionner une catégorie.";
    }
    return null;
  }

  private function traiterUpload(): ?string
  {
    if (empty($_FILES['image']['name'])) {
      return null;
    }

    $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionsAutorisees, true)) {
      return null;
    }

    $nomFichier = uniqid('jeu_', true) . '.' . $extension;
    $cheminDestination = UPLOAD_DIR . $nomFichier;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $cheminDestination)) {
      return $nomFichier;
    }
    return null;
  }
}