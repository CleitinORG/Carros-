<?php

class Conexao {
    public static function getConexao() {
        return new PDO("mysql:host=localhost;dbname=automoveis;charset=utf8","root","");
    }
}


?>