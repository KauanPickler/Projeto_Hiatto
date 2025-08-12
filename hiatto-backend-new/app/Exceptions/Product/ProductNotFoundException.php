<?php 

namespace App\Exceptions\Product;

class ProductNotFoundException extends \Exception
{
    public function __construct($code = null)
    {
        $message = $code ? "Produto com código {$code} não encontrado" : "Produto não encontrado";
        parent::__construct($message, 404);
    }
}

