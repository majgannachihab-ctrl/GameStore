<?php

class CategorieController
{
  private Categorie $categorieModel;

  public function __construct()
  {
    AuthController::verifierAuthentification();
    $this->categorieModel = new Categorie();
  }

  public function liste(): void
  {
    $categories = $this->categorieModel->getAll();
    afficherListeCategories($categories);
  }

  public function afficherAjout(?string $erreur = null): void
  {
    afficherFormulaireCategorie('ajouter', null, $erreur);
  }

  public function ajouter(): void
  {
    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '') {
      $this->afficherAjout("Le nom de la catégorie est obligatoire.");
      return;
    }

    $this->categorieModel->create($nom);
    header('Location: ' . BASE_URL . '/index.php?page=categories');
    exit;
  }

  public function afficherModification(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $categorie = $this->categorieModel->getById($id);

    if (!$categorie) {
      header('Location: ' . BASE_URL . '/index.php?page=categories');
      exit;
    }
    afficherFormulaireCategorie('modifier', $categorie, null);
  }

  public function modifier(): void
  {
    $id = (int)($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '') {
      $categorie = $this->categorieModel->getById($id);
      afficherFormulaireCategorie('modifier', $categorie, "Le nom de la catégorie est obligatoire.");
      return;
    }

    $this->categorieModel->update($id, $nom);
    header('Location: ' . BASE_URL . '/index.php?page=categories');
    exit;
  }

  public function supprimer(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $this->categorieModel->delete($id);
    header('Location: ' . BASE_URL . '/index.php?page=categories');
    exit;
  }
}