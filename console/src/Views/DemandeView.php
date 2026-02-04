<?php 
namespace App\Views;

use App\Entity\Client;
use App\Entity\Reservation;

class DemandeView{
   public static function saisieTelephone(): string{
      do {
        $tel = readline("Veuillez saisir le numéro de téléphone du client : ");
        if (trim($tel) === '') {
            echo "Le numéro de téléphone ne peut pas être vide. Veuillez réessayer.\n";
        }
      } while (trim($tel) === '');  
     return $tel;
   }
   public static function saisieClient(string $tel): Client{
      $nom = readline("Veuillez saisir le nom du client : ");
      $prenom = readline("Veuillez saisir le prénom du client : ");
      return new Client($nom, $prenom, $tel);
   }
   public static function saisieReservation(array $chambres): Reservation{
      $dateReservation = readline("Veuillez saisir la date de réservation (YYYY-MM-DD) : ");
      $dateDebut = readline("Veuillez saisir la date de début de séjour (YYYY-MM-DD) : ");
      $dateFin = readline("Veuillez saisir la date de fin de séjour (YYYY-MM-DD) : ");
      foreach($chambres as $index => $chambre){
         echo ($index + 1) . ". " . $chambre->getNumero() . " - " . $chambre->getType()->value . "\n";
      }
      $choix = (int)readline("Veuillez choisir une chambre par son numéro : ");
      // On suppose que l'utilisateur entre un numéro valide
      return new Reservation($dateReservation, $dateDebut, $dateFin, $chambres[$choix - 1]);
   }
   public static function afficherReservation(Reservation $reservation): void{
      echo "Reservation du client " . $reservation->getClient()->getNom() . " : \n";
      echo "Date de réservation : " . $reservation->getDateReservation() . "\n";
      echo "Date de début de séjour : " . $reservation->getDateDebut() . "\n";
      echo "Date de fin de séjour : " . $reservation->getDateFin() . "\n";
      echo "Chambre : " . $reservation->getChambre()->getNumero() . "\n";
      echo "Statut : " . $reservation->getStatut()->value . "\n";  
   }

   public static function afficherReservations(array $reservations): void{
      if (empty($reservations)) {
          echo "Aucune réservation trouvée pour ce client.\n";
          return;
      }
      foreach ($reservations as $reservation) {
          self::afficherReservation($reservation);
          echo "-----------------------\n";
      }
   }
}