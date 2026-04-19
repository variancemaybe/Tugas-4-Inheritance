<?php
require_once 'class.Laptop.php';
$obj_Laptop = new Laptop();
$obj_Laptop->setPemilik("Tata");
$obj_Laptop->hidupkanLaptop();
echo "<br>";
echo "Pemilik laptop adalah " . $obj_Laptop->getPemilik() . "<br>";
echo "Merk laptop adalah " . $obj_Laptop->merk . "<br>";
$obj_Laptop->matikanLaptop();
?>