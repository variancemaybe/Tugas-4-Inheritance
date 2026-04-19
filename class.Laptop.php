<?php
class Laptop
{
public $pemilik;
public $merk;
public $ukuran_layar;

    function __construct()
    {
        $this->merk = "IBM";
    }

function HidupkanLaptop()
  {
    echo "Laptop dihidupkan!";
  }
  function MatikanLaptop()
  {
    echo "Laptop dimatikan!";
  }


  public function getPemilik()
  {
    return $this->pemilik;
  }
  public function setPemilik($pemilik)
  {
    $this->pemilik = $pemilik;
  }

  function __destruct()
{
    echo "Pemilik laptop: ($this->merk)
    adalah ($this->pemilik).";
}

}
?> 