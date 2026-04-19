<?php
class TicketController{

    public function buscarTodosTickets($conexao){

        $sql = "SELECT * FROM ticket";

        $stmt = $conexao->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $dados = $resultado->fetch_all(MYSQLI_ASSOC);

        return $dados;



    }


}