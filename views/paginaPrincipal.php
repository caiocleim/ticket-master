
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HP Tasks</title>
    <link rel="stylesheet" href="css/paginaPrincipal.css">
</head>
<body>

    <a href="/buscar">Buscar</a>


    <?php
        if(isset($dados)){

            foreach($dados as $dado){

                echo $dado['titulo'];


            }



        }




    ?>






    </form>



</body>
</html>