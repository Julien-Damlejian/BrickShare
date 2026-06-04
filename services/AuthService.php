<?php

// On inclut le fichier de connexion à la base de données
// et le Model User dont on aura besoin
require_once '../config/database.php';
require_once '../models/User.php';

class AuthService {

    // La connexion à la base de données
    // sera stockée ici pour être utilisée
    // dans toutes les fonctions de la classe
    private $connexion;

    // Le constructeur reçoit la connexion PDO
    // et la stocke dans la propriété $connexion
    public function __construct($connexion) {
        $this->connexion = $connexion;
    }

    // ─────────────────────────────────────────
    // Fonction d'inscription d'un nouvel utilisateur
    // Reçoit username, email et password
    // Retourne true si succès, false si échec
    // ─────────────────────────────────────────
    public function register(string $username, string $email, string $password) {

        // Étape 1 : Vérifier si l'email existe déjà en base de données
        // On prépare la requête SQL avec un paramètre :email
        // Le ? ou :nom sont des marqueurs de paramètres,
        // c'est la sécurité de PDO contre les injections SQL
        $requete = $this->connexion->prepare(
            'SELECT id FROM users WHERE email = :email'
        );

        // On exécute la requête en passant la vraie valeur
        $requete->execute([':email' => $email]);

        // Si on trouve un résultat, l'email existe déjà
        if ($requete->fetch()) {
            return false;
        }

        // Étape 2 : Hasher le mot de passe
        // PASSWORD_BCRYPT est l'algorithme de hashage utilisé
        // C'est une constante PHP, comme celles de PDO
        $motDePasseHashe = password_hash($password, PASSWORD_BCRYPT);

        // Étape 3 : Insérer le nouvel utilisateur en base de données
        $requete = $this->connexion->prepare(
            'INSERT INTO users (username, email, password)
             VALUES (:username, :email, :password)'
        );

        // On exécute avec les vraies valeurs
        // Note : created_at est rempli automatiquement par MariaDB
        $requete->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $motDePasseHashe
        ]);

        // Étape 4 : On retourne true pour indiquer le succès
        return true;
    }

    // ─────────────────────────────────────────
    // Fonction de connexion d'un utilisateur
    // Reçoit email et password
    // Retourne true si succès, false si échec
    // ─────────────────────────────────────────
    public function login(string $email, string $password) {

        // Étape 1 : Chercher l'utilisateur par son email
        $requete = $this->connexion->prepare(
            'SELECT * FROM users WHERE email = :email'
        );

        $requete->execute([':email' => $email]);

        // On récupère la ligne trouvée sous forme de tableau associatif
        // fetch(PDO::FETCH_ASSOC) retourne un tableau clé => valeur
        // ex: ['id' => 1, 'username' => 'Pierre', ...]
        $donnees = $requete->fetch(PDO::FETCH_ASSOC);

        // Si aucun utilisateur trouvé avec cet email
        // on retourne false immédiatement
        if (!$donnees) {
            return false;
        }

        // Étape 2 : Vérifier le mot de passe
        // password_verify() compare le mot de passe saisi
        // avec le hash stocké en base de données
        // Elle retourne true si ça correspond, false sinon
        $motDePasseValide = password_verify($password, $donnees['password']);

        if (!$motDePasseValide) {
            return false;
        }

        // Étape 3 : Démarrer la session PHP
        // session_start() doit être appelé avant
        // toute utilisation de $_SESSION
        session_start();

        // On stocke les informations essentielles
        // du user dans la session
        // On ne stocke jamais le mot de passe en session !
        $_SESSION['user_id']  = $donnees['id'];
        $_SESSION['username'] = $donnees['username'];

        // Étape 4 : On retourne true pour indiquer le succès
        return true;
    }
    // ─────────────────────────────────────────
    // Fonction de déconnexion d'un utilisateur
    // Détruit complètement la session active
    // ─────────────────────────────────────────
    public function logout() {

        // Étape 1 : Démarrer la session pour pouvoir y accéder
        session_start();

        // Étape 2 : Vider toutes les données de la session
        // $_SESSION devient un tableau vide []
        $_SESSION = [];

        // Étape 3 : Détruire complètement la session côté serveur
        session_destroy();

        // On retourne true pour confirmer la déconnexion
        return true;
    }
}