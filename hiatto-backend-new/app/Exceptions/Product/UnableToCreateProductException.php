<?php 
namespace App\Exceptions\Product;

class UnableToCreateProductException extends \Exception
{
    public function __construct($message = "Não foi possível criar o produto")
    {
        parent::__construct($message, 500);
    }
}
