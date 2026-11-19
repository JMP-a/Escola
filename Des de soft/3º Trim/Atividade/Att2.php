<?php
    interface Funcionario{
        public function CalcularSalario();
        public function ExibirDados();
    }

    class Professor implements Funcionario{
        public $nome;
        public $salarioBase;
        public $horasExtras;

        public function CalcularSalario(): int{
            return $this->salarioBase+($this->horasExtras*30);
        }

        public function exibirDados(): void{
            echo $this->nome;
            echo "<br>";
            echo "Professor";
            echo "<br>";
            echo $this->salarioBase;
            echo "<br>";
            echo $this->horasExtras;
            echo "<br>";
            echo $this->CalcularSalario();
        }
    }

    echo "<br>";
    echo "<br>";
    echo "<br>";

    class Programador implements Funcionario{
        public $nome;
        public $salarioBase;
        public $horasExtras;

        public function CalcularSalario(): int{
            return $salarioFinal=$this->salarioBase+($this->horasExtras*30);
        }

        public function exibirDados(): void{
            echo $this->nome;
            echo "<br>";
            echo "Programador";
            echo "<br>";
            echo $this->salarioBase;
            echo "<br>";
            echo $this->horasExtras;
            echo "<br>";
            echo $this->CalcularSalario();
        }
    }

    $obj = new Professor();
    $obj->nome="João";

    

?>