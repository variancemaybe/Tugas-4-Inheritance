<?php
class burung extends hewan
{
    public $sayap;

    public function berpindah ()
    {
        echo "saya terbang";
    }

    public function makan()
    {
        echo "saya makan dengan mematuk";
    }

    public function warna_kulit()
    {
        echo "saya memiliki warna kulit berwarna cerah";
    }
}