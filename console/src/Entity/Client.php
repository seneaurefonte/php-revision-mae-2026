<?php
namespace  App\Entity;
class Client{
 
    private string $nom;
    private string $prenom;
    private string $tel;

    public function __construct( string $nom, string $prenom, string $tel){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->tel = $tel;
    }

    public function getTel(): string{
        return $this->tel;
    }

    public function getNom(): string{
        return $this->nom;
    }

    public function getPrenom(): string{
        return $this->prenom;
    }

    public function setTel( string $tel): void{
        $this->tel = $tel;
    }
    public function setNom( string $nom): void{
        $this->nom = $nom;
    }
    public function setPrenom( string $prenom): void{
        $this->prenom = $prenom;
    }
}
