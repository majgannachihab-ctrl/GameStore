<?php

require_once __DIR__ . '/config.php';

// Models
require_once __DIR__ . '/models/Utilisateur.php';
require_once __DIR__ . '/models/Categorie.php';
require_once __DIR__ . '/models/Jeu.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/models/Commande.php';

// Views
require_once __DIR__ . '/views/auth.php';
require_once __DIR__ . '/views/categories.php';
require_once __DIR__ . '/views/client.php';
require_once __DIR__ . '/views/jeux.php';
require_once __DIR__ . '/views/panier.php';

// Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CategorieController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/JeuController.php';
require_once __DIR__ . '/controllers/PanierController.php';
