<?php

require_once '../config/database.php';
require_once '../models/Notice.php';

class NoticeService {

private $connexion;

public function __construct($connexion) {
  $this->connexion = $connexion;
}

public function getAllNotices() {
// On cherche toutes les notices 
$requete = $this->connexion->prepare(
  'SELECT * FROM notices ORDER BY created_at DESC'
);
// On execute la requête
$requete->execute();
// On récupère toutes les lignes
$lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
// On crée un tableau vide pour accueillir les notices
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

public function getNoticeByID(int $id) {
// on cherche toutes les notices
// On prépare la requête
$requete = $this->connexion->prepare(
  'SELECT * FROM notices WHERE id = :id'
);

// On execute la requête 
$requete->execute([':id' => $id]);

// On récupère la ligne sous forme de tableau associatif
$donnees = $requete->fetch(PDO::FETCH_ASSOC);

// Si aucun notices n'est trouvées
if (!$donnees) {
  return null;
}

$notice = new Notice(
  $donnees['id'],
  $donnees['user_id'],
  $donnees['title'],
  $donnees['description'],
  $donnees['filename'],
  $donnees['created_at']
);

return $notice;

}

}