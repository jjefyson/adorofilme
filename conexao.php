
<?php


try{
$conn= new mysqli('localhost', 'root', '', 'adoroFilme');
}catch(Exception $e){
    echo 'Erro de começão'. $e->getMessage() . "</br>";
    echo 'Erro de começão'. $e->getCode() . "</br>";
    echo 'Erro de começão'. $e->getLine() . "</br>";
    echo 'Erro de começão'. $e->getFile() . "</br>";
}
