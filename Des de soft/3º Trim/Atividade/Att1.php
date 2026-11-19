<?php
    interface Veiculo{
        public function ligar();
        public function acelerar(int $vel);
        public function frear(int $vel);
    }

    class Carro implements Veiculo{
        public $marca;
        public $modelo;
        public $velocidade;
        public $ligado = false;

        public function ligar(): void {
            $this->ligado = true;
        }

        public function acelerar(int $vel): void {

            if ($this->ligado==true) {
                $this->velocidade+=$vel;

                if ($this->velocidade>=180){
                    $this->velocidade=180;
                }
            }
            else {
                echo "ligue o carro antes";
            }
        }
        public function frear(int $vel): void {

            if ($this->ligado==true) {
                $this->velocidade-=$vel;

                if ($velocidade<=0){
                    $this->velocidade=0;
                }
            }
            else {
                echo "ligue o carro antes";
            }
        }
    }

    class Moto implements Veiculo{
        public $marca;
        public $modelo;
        public $velocidade;
        public $ligado = false;

        public function ligar(): void {
            $this->ligado = true;
        }

        public function acelerar(int $vel): void {

            if ($this->ligado==true) {
                $this->velocidade+=$vel;

                if ($this->velocidade>=160){
                    $this->velocidade=160;
                }
            }
            else {
                echo "ligue o carro antes";
            }
        }
        public function frear(int $vel): void {

            if ($this->ligado==true) {
                $this->velocidade-=$vel;

                if ($velocidade<=0){
                    $this->velocidade=0;
                }
            }
            else {
                echo "ligue o carro antes";
            }
        }
    }

    $obj = new Carro();
    $obj->ligado=true;
    $obj->acelerar(40);
    echo $obj->velocidade;
    echo $obj->acelerar(200);
    echo $obj->velocidade;
    
    echo "<br>";
    $obj = new Moto();
    $obj->ligado=true;
    $obj->acelerar(40);
    
    echo $obj->velocidade;
    echo $obj->acelerar(200);
    echo $obj->velocidade;
    ?>