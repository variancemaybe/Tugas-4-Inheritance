<?php
class kucing extends hewan
{
    public function berpindah ()
    {
        echo "saya merangkak denngan 4 kaki";
    }

    public function warna_kulit()
    {
        echo "saya memiliki warna kulit belang";
    }

    set public function getJml_kaki()
    {
        return $this->jml_kaki;
    }
}