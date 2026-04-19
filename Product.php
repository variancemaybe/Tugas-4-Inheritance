<?php
class Product
{
    public $name;
    public $price;
    public $discount;

    public function __construct($name, $price, $discount)
        {
            $this->name = $name;
            $this->price = $price;
            $this->discount = $discount;
        }

public function getName()
{
    return $this->name;
}

public function getPrice()
{
    return $this->price;
}

public function getDiscount()
{
    return $this->discount;
}
}

?>