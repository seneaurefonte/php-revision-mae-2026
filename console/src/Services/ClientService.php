<?php 
namespace App\Services;

use App\Entity\Client;

class ClientService{
    private array $clients = [];
    public function __construct()
    {
        // Initialisation des clients si nécessaire
    }

    public function addClient( Client $client): void
    {
        $this->clients[] = $client;
    }

    public function getClientByTel( string $tel): Client|null
    {
        foreach ($this->clients as $client) {
            if ($client->getTel() === $tel) {
                return $client;
            }
        }
        return null; // Retourne null si le client n'est pas trouvé
    }   
}   