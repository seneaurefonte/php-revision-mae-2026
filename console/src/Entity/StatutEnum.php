<?php 
namespace  App\Entity;
enum StatutEnum: string{
    case ACCEPTER = 'ACCEPTER';
    case REJETER = 'REJETER';
    case EN_ATTENTE = 'EN_ATTENTE';
}