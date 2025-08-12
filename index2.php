<?php
class Veiculo {
    public $modelo;
    public $cor;
    public $ano;

    public function andar() {
        echo "Andou";
    }

    public function parar() {
        echo "Parou";
    }
}

class Carro extends Veiculo {
    
    public $tipoCombustivel;

    public function ligarLimpador() {
        echo "Limpador ligado";
        echo "<br>";
    }

    public function mostrarCombustivel(){
        echo "Combustivel: $this->tipoCombustivel";
        echo "<br>";
    }
}

class Moto extends Veiculo {
    public function darGrau() {
         echo "Deu grau";
         
     }
    public function andar() {
        echo "Moto está em movimento";
        echo "<br>";
    }
}


class Caminhao extends Veiculo {
    public function carregarcarga() {
        echo "Carga carregada com sucesso!";
        echo "<br>";
    }
}

$carro = new Carro();
$carro->modelo = "Gol";
$carro->cor = "Vermelho";
$carro->ano = 2018;
$carro->tipoCombustivel = "gasolina";
$carro->andar();
echo "<br>";
$carro->ligarLimpador();
$carro-> mostrarCombustivel();

$r440 = new Caminhao();
$r440->modelo = "scania";
$r440->cor = "branco";
$r440->ano = 2015;
$r440->andar();
echo "<br>";
$r440->carregarcarga();

$hornet = new moto();
$hornet->modelo = "honda";
$hornet->cor = "verde";
$hornet->ano = 2015;
$hornet->darGrau();
echo "<br>";
$hornet->andar();


