<?php 
namespace App\Exceptions\Derivation;

class DerivationNotFoundException extends \Exception
{
    public function __construct($code = null)
    {
        $message = $code ? "Derivação com código {$code} não encontrada" : "Derivação não encontrada";
        parent::__construct($message, 404);
    }
}
