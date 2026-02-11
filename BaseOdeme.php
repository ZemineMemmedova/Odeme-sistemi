<?php

abstract class BaseOdeme implements OdemeMetodu {
    public $mebleg;
    public $tarix;

   public function __construct($miqdar) {
    if ($miqdar <= 0) {
        die("XƏTA: Ödəniş məbləği 0-dan böyük olmalıdır!<br>");
    }
    $this->mebleg = $miqdar;
    $this->tarix = date('Y-m-d H:i:s');
}
    public function statusYoxla(){
        if ($this->mebleg > 0){
            echo "odeme ugurludur\n";
        }
        else {
            echo "odenis ugursuzdur\n";
        }
    }

   abstract public function ode();


    public function __destruct(){
        echo "odeme tarixi: " . $this->tarix;
    }
}