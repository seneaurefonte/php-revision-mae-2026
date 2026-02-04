<?php
namespace  App\Entity;
class Reservation{
 
     private string $dateReservation;
     private string $dateDebut;
     private string $dateFin;
     private StatutEnum $statut;
     //ManyToOne
     private Client $client;
     private Chambre $chambre;


    public function __construct( string $dateReservation, string $dateDebut, string $dateFin, Chambre $chambre){
         $this->chambre = $chambre;
         $this->dateReservation = $dateReservation;
         $this->dateDebut = $dateDebut;
         $this->dateFin = $dateFin;
         $this->statut = StatutEnum::EN_ATTENTE;

    }

    public function getDateReservation(): string{
        return $this->dateReservation;
    }

    public function getDateDebut(): string{
        return $this->dateDebut;
    }

    public function getDateFin(): string{
        return $this->dateFin;
    }

    public function setDateReservation( string $dateReservation): void{
        $this->dateReservation = $dateReservation;
    }
    public function setDateDebut( string $dateDebut): void{
        $this->dateDebut = $dateDebut;
    }
    public function setDateFin( string $dateFin): void{
        $this->dateFin = $dateFin;
    }

    public function getClient(): Client{
        return $this->client;
    }
    //Affectation d'un client à une réservation
    public function setClient( Client $client): void{
        $this->client = $client;
    }
    public function getStatut(): StatutEnum{
        return $this->statut;
    }

    public function setStatut(StatutEnum $statut): void{
        $this->statut = $statut;
    }
    public function getChambre(): Chambre{
        return $this->chambre;
    }
    //Affectation d'une chambre à une réservation
    public function setChambre( Chambre $chambre): void{
        $this->chambre = $chambre;  
    }
    
}       