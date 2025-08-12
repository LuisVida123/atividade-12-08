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
    public function ligarLimpador() {
        echo "Limpador ligado";
    }
}

class Caminhao extends Veiculo {
    public function carregarcarga() {
        echo "Carga carregada com sucesso!";
    }
}

$carro = new Carro();
$carro->modelo = "Gol";
$carro->cor = "Vermelho";
$carro->ano = 2018;
$carro->andar();
echo "<br>";
$carro->ligarLimpador();

$r440 = new Caminhao();
$r440 ->modelo = "scania";
$r440->cor = "branco";
$r440->ano = 2015;
$r440->andar();
echo "<br>";
$r440->carregarcarga();


