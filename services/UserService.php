<?php

require_once '../config/database.php';
require_once '../models/User.php';
require_once '../models/Notice.php';

class UserService {

    private $connexion;

    public function __construct($connexion) {
        $this->connexion = $connexion;
    }

    // ─────────────────────────────────────────
    // Récupérer le profil d'un membre par son id
    // Retourne un objet User ou null si non trouvé
    // ─────────────────────────────────────────
    public function getProfile(int $userId) {

        // On cherche le user avec son id
        $requete = $this->connexion->prepare(
            'SELECT * FROM users WHERE id = :id'
        );

        $requete->execute([':id' => $userId]);

        // On récupère la ligne sous forme de tableau associatif
        $donnees = $requete->fetch(PDO::FETCH_ASSOC);

        // Si aucun user trouvé on retourne null
        if (!$donnees) {
            return null;
        }

        // On crée l'objet User à partir des données de la BDD
        $user = new User(
            $donnees['id'],
            $donnees['username'],
            $donnees['email'],
            $donnees['password'],
            $donnees['created_at']
        );

        // On retourne l'objet User
        return $user;
    }

    // ─────────────────────────────────────────
    // Récupérer toutes les notices d'un membre
    // Retourne un tableau d'objets Notice
    // ─────────────────────────────────────────
    public function getNotices(int $userId) {

        // On cherche toutes les notices du user
        // ORDER BY created_at DESC = plus récentes en premier
        $requete = $this->connexion->prepare(
            'SELECT * FROM notices
             WHERE user_id = :user_id
             ORDER BY created_at DESC'
        );

        $requete->execute([':user_id' => $userId]);

        // On récupère toutes les lignes d'un coup
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        // On crée un tableau vide qui accueillera nos objets Notice
        $notices = [];

        // Pour chaque ligne on crée un objet Notice
        // et on l'ajoute dans le tableau $notices
        foreach ($lignes as $ligne) {

            // On crée l'objet Notice
            $notice = new Notice(
                $ligne['id'],
                $ligne['user_id'],
                $ligne['title'],
                $ligne['description'],
                $ligne['filename'],
                $ligne['created_at']
            );

            // On l'ajoute au tableau
            array_push($notices, $notice);
        }

        // On retourne le tableau d'objets Notice
        return $notices;
    }
}