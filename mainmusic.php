<?php
require_once 'product.php';
require_once 'CDMusic.php';
require_once 'CDCabinet.php';

$obj_CDMusic = new CDMusic("Album 1", 100000, 10, "Alan Walker", "Genre 1");
echo "Nama CD Music: " . $obj_CDMusic->name . "<br>";
echo "Harga CD Music: " . $obj_CDMusic->price . "<br>";
echo "Diskon CD Music: " . $obj_CDMusic->discount . "<br>";
echo "Artist CD Music: " . $obj_CDMusic->artist . "<br>";
echo "Genre CD Music: " . $obj_CDMusic->genre . "<br><br>";

$obj_CDMusic = new CDMusic("Album 2", 150000, 15, "Justin Bieber", "Genre 2");
echo "Nama CD Music: " . $obj_CDMusic->name . "<br>";
echo "Harga CD Music: " . $obj_CDMusic->price . "<br>";
echo "Diskon CD Music: " . $obj_CDMusic->discount . "<br>";
echo "Artist CD Music: " . $obj_CDMusic->artist . "<br>";
echo "Genre CD Music: " . $obj_CDMusic->genre . "<br><br>";

$obj_CDCabinet = new CDCabinet("Cabinet 1", 500000, 20, "500GB", "Model A");
echo "Nama CD Cabinet: " . $obj_CDCabinet->name . "<br>";
echo "Harga CD Cabinet: " . $obj_CDCabinet->price . "<br>";
echo "Diskon CD Cabinet: " . $obj_CDCabinet->discount . "<br>";
echo "Kapasitas CD Cabinet: " . $obj_CDCabinet->capacity . "<br>";
echo "Model CD Cabinet: " . $obj_CDCabinet->model . "<br><br>";

$obj_CDCabinet = new CDCabinet("Cabinet 2", 750000, 25, "1TB", "Model B");
echo "Nama CD Cabinet: " . $obj_CDCabinet->name . "<br>";
echo "Harga CD Cabinet: " . $obj_CDCabinet->price . "<br>";
echo "Diskon CD Cabinet: " . $obj_CDCabinet->discount . "<br>";
echo "Kapasitas CD Cabinet: " . $obj_CDCabinet->capacity . "<br>";
echo "Model CD Cabinet: " . $obj_CDCabinet->model . "<br><br>";

?>