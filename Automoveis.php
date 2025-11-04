<?php

class Automoveis {

    private $modelo;
    private $marca;
    private $placa;
    private $chassi;
    private $img;

    public function getModelo() {
        return $this->modelo;
    }
    public function setModelo($modelo) {
        $this->modelo = $modelo;
    }

    public function getMarca() {
        return $this->marca;
    }
    public function setMarca($marca) {
        $this->marca = $marca;
    }

    public function getPlaca() {
        return $this->placa;
    }
    public function setPlaca($placa) {
        $this->placa = $placa;
    }

    public function getChassi() {
        return $this->chassi;
    }
    public function setChassi($chassi) {
        $this->chassi = $chassi;
    }

    public function getImg() {
         return $this->img;
    }

    public function setImg($img) {
         $this->img = $img; 
    }


    public function __construct($modelo, $marca, $placa, $chassi, $img) {
        $this->modelo = $modelo;
        $this->marca = $marca;
        $this->placa = $placa;
        $this->chassi = $chassi;
        $this->img = $img;
    }

    public function toString() {
        return "Modelo: {$this->modelo} - Marca: {$this->marca} - Placa: {$this->placa} - Chassi: {$this->chassi}\n";
    }
}
