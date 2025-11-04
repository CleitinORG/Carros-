<?php

require_once "Conexao.php"; 
require_once "Automoveis.php";

class AutomoveisDAO {
    
    private $con;

    public function __construct() {
        $this->con = Conexao::getConexao(); 
    }

 public function adicionar(Automoveis $aut){
    $sql = "INSERT INTO carro (modelo, marca, placa, chassi, img) VALUES (?,?,?,?,?)";
    
    $stmt = $this->con->prepare($sql);
    $stmt->bindValue(1, $aut->getModelo());
    $stmt->bindValue(2, $aut->getMarca());
    $stmt->bindValue(3, $aut->getPlaca());
    $stmt->bindValue(4, $aut->getChassi());
    $stmt->bindValue(5, $aut->getImg());
    
    return $stmt->execute();
}


    public function listar(){
    $lista = [];
    $sql = "SELECT modelo, marca, placa, chassi FROM carro";
    $stmt = $this->con->query($sql);

    while($linha = $stmt->fetch(PDO::FETCH_ASSOC)){
        $lista[] = new Automoveis(
            $linha['modelo'],
            $linha['marca'],
            $linha['placa'],
            $linha['chassi'],
            null
        );
    }

    return $lista;
}


    public function procurar($placa) {
        $sql = "SELECT * FROM carro WHERE placa = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$placa]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            return new Automoveis($row['modelo'],$row['marca'],$row['placa'],$row['chassi'], null);
        }
        return null;
    }

    public function alterar(Automoveis $aut) {
        $sql = "UPDATE carro SET modelo=?, marca=?, chassi=? WHERE placa=?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([
            $aut->getModelo(),
            $aut->getMarca(),
            $aut->getChassi(),
            $aut->getPlaca()
        ]);
    }

    public function remover(Automoveis $aut) {
        $sql = "DELETE FROM carro WHERE placa = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$aut->getPlaca()]);
    }


public function listarImgs() {
    $lista = [];
    $sql = "SELECT img FROM carro WHERE img IS NOT NULL";
    $stmt = $this->con->query($sql);

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $lista[] = $row['img'];
    }

    return $lista;
}
}



?>