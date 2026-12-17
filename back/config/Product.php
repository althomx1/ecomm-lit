<?php 

require __DIR__.'/Category.php';



class Product { 

    private String $title; 
    private Category $category; 
    private float $price; 
    private String $description; 

    public function __construct($title, $category, $price, $description){
         $this->title = $title;
         $this->category = $category;
         $this->price = $price; 
         $this->description = $description; 
    }








    
}

   


?>
