<?php 
namespace App\Services;

    use App\Entity\Chambre;
use App\Entity\TypeEnum;

class ChambreService{
    // Méthodes de gestion des chambres
    private array $chambres = [];
   public function __construct()
   {
       $this->initChambres();
   }

   private function initChambres(): void
   {
    for ($i = 1; $i <= 10; $i++) {
        $numero = "CHAMBRE" . strval($i);
        $code = 50.0 + ($i * 10);
        $type = match (true) {
            $i <= 4 => TypeEnum::INDIVIDUELLE,
            $i <= 7 => TypeEnum::ADEUX,
            default => TypeEnum::SUITE,
        };
        $chambre = new Chambre($numero, strval($code), $type);
        $this->chambres[] = $chambre;
    }
   } 
   
   public function getAllChambres(): array
   {
       return $this->chambres;
   }

}
