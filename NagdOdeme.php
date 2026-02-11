<?php
class NagdOdeme extends BaseOdeme{
    public function ode(){
        echo "\n" . $this->mebleg . " azn nagd odeme edildi\n";
        $this->statusYoxla();
   }
}