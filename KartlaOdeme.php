<?php
class KartlaOdeme extends BaseOdeme {
    public function ode() {
        echo "\n" . $this->mebleg . " azn kartinizdan cixilir...\n";

        $this->statusYoxla(); 
    }
}