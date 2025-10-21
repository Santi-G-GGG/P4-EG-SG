<?php
function comprobar_nombre_usuario($nombre_usuario){
 //compruebo que el tamaño del string sea válido.
 if (strlen($nombre_usuario)<3 || strlen($nombre_usuario)>20){
    echo $nombre_usuario . " no es válido<br>";
    return false;  
 }else{
    return true;
 }
 }?>

<html>
<head><title>Ejercicio 4</title></head>
<body>
<?php
if (!isset($_POST['submit'])) {
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Nombre de usuario: <input name="usuario">
<input type="submit" name="submit" value="Ir">
</form>

<?php
}
else {
    $nombre_usuario = $_POST['usuario'];
    $permitidos = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_";
    if(comprobar_nombre_usuario($nombre_usuario)){
        for ($i=0; $i<strlen($nombre_usuario); $i++){
            if (strpos($permitidos, substr($nombre_usuario,$i,1))===false){
                echo $nombre_usuario . " no es válido<br>";
                return false;
            }
        }
        echo $nombre_usuario . " es válido<br>";
        return true;
    }
}
