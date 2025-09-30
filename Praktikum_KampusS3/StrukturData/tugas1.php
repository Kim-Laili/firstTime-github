<?php
class Orderan {
    public $nama_barang;
    public $jumlah;

    function __construct($nama_barang, $jumlah){
        $this->nama_barang = $nama_barang;
        $this->jumlah = $jumlah;
    }
}

class Stack {
    private $Orderan;

    function __construct() {
        $this->Orderan = array();
    }

    function push($Orderan) {
        array_push($this->Orderan, $Orderan);
    }

    function pop(){

        if(!empty($this->Orderan)){
            return array_pop($this->Orderan);
        } else{
            return null;
        }
    }

    function count(){
        return count($this->Orderan);
    }
}

$stack = new Stack();

$stack->push(new Orderan("barang 1", 2));
$stack->push(new Orderan("barang 2", 3));
$stack->push(new Orderan("barang 3", 1));

echo "Jumlah orderan di stack: " . $stack->count() . "\n";

$stack->pop();

echo "Jumlah orderan di stack setelah dihapus: " . $stack->count() . "\n";
?>
