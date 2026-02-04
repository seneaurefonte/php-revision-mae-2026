<?php 
namespace App\Services;
class ReservationService{
    // Méthodes de gestion des réservations
    private array $reservations = [];
    public function __construct()
    {
        // Initialisation des réservations si nécessaire
    }

    public function addReservation( $reservation): void
    {
        $this->reservations[] = $reservation;
    }

    public function getAllReservationsByClient(string $tel): array
    {
        $clientReservations = [];
        foreach ($this->reservations as $reservation) {
            if ($reservation->getClient()->getTel() === $tel) {
                $clientReservations[] = $reservation;
            }
        }
        return $clientReservations;
    }
}   