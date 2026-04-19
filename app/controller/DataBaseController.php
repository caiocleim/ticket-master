<?php 

class DataBase{

    public function conectar(){

        $env = parse_ini_file(BASE_PATH . '/.env');

        $server = $env['DB_HOST'];
        $banco = $env['DB_DATABASE'];
        $user = $env['DB_USER'];
        $senha = $env['DB_PASSWORD'];

        try{
            return new mysqli($server,$user,$senha,$banco);
        }catch(Exception $erro){
            echo $erro;
        }

    }



}