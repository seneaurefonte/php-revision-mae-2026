<?php 

namespace  App\Entity;
class Chambre{
 
     private string $numero;
     private float $code;
     private TypeEnum $type;

     public function __construct( string $numero, string $code, TypeEnum $type){
        $this->numero = $numero;
        $this->code = $code;
        $this->type = $type;
      
    }

    public function getNumero(): string{
        return $this->numero;
    }

    public function getCode(): string{
        return $this->code;
    }

    public function setNumero( string $numero): void{
        $this->numero = $numero;
    }

    public function setCode( string $code): void{
        $this->code = $code;
    }
    public function getType(): TypeEnum{
        return $this->type;
    }

    
}