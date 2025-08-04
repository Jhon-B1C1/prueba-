<?php
    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $baseDeDatos = "ejemplo";     
    
    $enlace = mysqli_connect ($servidor, $usuario, $clave, $baseDeDatos);


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="#" name="ejemplo" method="post">


        <input type="text" name="nombre" placeholder="nombre"> 
        <input type="email" name="correo" placeholder="correo"> 
        <input type="text" name="telefono" placeholder="telefono"> 


        <input type="submit" name="Registro">

        <input type="reset" name="Limpiar">



        
    </form>

</body>
</html>


<?php
    if(isset($_POST['Registro'])){
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];




        $insertarDatos = "INSERT INTO datos VALUES ('$nombre', '$correo', '$telefono', '')";


        $ejecutarInsertar = mysqli_query($enlace, $insertarDatos);


    }

?>