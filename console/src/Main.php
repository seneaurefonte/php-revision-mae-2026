<?php 
namespace App;

use App\Services\ChambreService;
use App\Services\ClientService;
use App\Services\ReservationService;
use App\Views\DemandeView;

class Main{
    private static ReservationService $reservationService;
    private static ChambreService $chambreService;
    private static ClientService $clientService;
     public static function run(){
       self::$reservationService = new ReservationService();
       self::$chambreService = new ChambreService();
        self::$clientService = new ClientService();
        do{
            $option = self::menu();
            switch($option){
                case 1:
                        $tel = DemandeView::saisieTelephone();
                        $client=self::$clientService->getClientByTel($tel);
                        if ($client === null) {
                            $client = DemandeView::saisieClient($tel);
                            self::$clientService->addClient($client);
                        }
                        $reservation = DemandeView::saisieReservation(self::$chambreService->getAllChambres());
                        $reservation->setClient($client);
                        self::$reservationService->addReservation($reservation);
                        echo "Réservation ajoutée avec succès!\n";

                    break;
                case 2:
                     $tel = DemandeView::saisieTelephone();
                        $reservations = self::$reservationService->getAllReservationsByClient($tel);
                        DemandeView::afficherReservations($reservations);
                    break;
                case 3:
                   
                    break;
                case 4:
                
                    break;
                case 5:
                    echo "Au revoir!\n";
                    break;
                default:
                    echo "Option invalide. Veuillez réessayer.\n";
            }
        }while($option !== 5);
        
     }

     public static function menu(): int{
        echo "1. Faire une Reservation\n";
        echo "2. Lister les Reservations d'un client\n";
        echo "3. Lister les Reservations d'un client et par statut \n";
        echo "4. Lister les details d'une Reservation d'un client\n";
        echo "5. Quitter\n";   
        return (int) readline("Choisissez une option: ");
     }
}
