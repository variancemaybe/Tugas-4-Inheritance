<?php
class CDMusic extends Product
{
    public $artist;
    public $genre;


    public function __construct($name, $price, $discount, $artist, $genre) {
        parent::__construct($name, $price, $discount);
        $this->artist = $artist;
        $this->genre = $genre;
        $this->price = $this->price + ($this->price * 0.10);
        $this->discount = $this->discount + 5;
    }
}

?>