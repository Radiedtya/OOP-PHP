<?php
// constanta memiliki 2 cara / keywoard
// 1. define("NAME", "VALUE");
// 2. const NAME = VALUE;
// untuk define tidak bisa di dalam class
// define("NAMA","Radit");
// echo NAMA;

// echo "<br>";

// const UMUR = 16;
// echo UMUR;


// class Coba {
//     const NAMA = 'Radit';
// }

// echo Coba::NAMA;


// function coba() {
//     return __FUNCTION__;
// }
// echo coba();

class Coba {
    public $kelas = __CLASS__;
}

$obj = new Coba();
echo $obj->kelas;



?>