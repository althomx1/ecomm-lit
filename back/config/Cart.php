<?php


require  __DIR__.'/Product';

class Cart { 
    /**
     * @var Product[] 
     */
    protected array $cart;

    public function __construct(){
        $this->cart = [];
    }

    public function addToCart(Product $product) { 
        $this->cart[] = $product; 
    }

    public function getCart(){
        return $this->cart;
    }

}


?>