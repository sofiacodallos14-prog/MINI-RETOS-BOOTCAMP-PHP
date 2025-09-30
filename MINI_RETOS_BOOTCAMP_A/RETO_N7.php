<!--INDEX HTML-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora basica en PHP</title>
</head> 
<body> <!--comienza el contenido visible de la pagina-->
    <h2> CALCULADORA BASICA</h2>
    <form method="post">
        <label for="a">Numero 1: </label>
        <input type="number" step="any" name="a" id="a" required></input>
        <br><br> <!--dos saltos de linea para separacion visual-->
        <label for="b"> Numero 2:</label> 
        <input type="number" step="any" name="b" id="b" required>
        <br><br>
        <select name="operacion" id="operacion" required>
        <!--cada <option> tiene un value y un texto visible-->
            <option value="suma">Suma (+)</option><!--valor suma string que se usara en php-->
            <option value="resta">Resta (-)</option>
            <option value="multiplicacion"> multiplicacion (x)</option>
            <option value="divison">Division (÷)</option>
            </select>
            <br><br>

            <input type="submit" value="Calcular"></input> <!--submit : boton que enviara el formulario-->
            <!--calcular: texto que aparecera en el boton-->

            <hr> <!--regla horizontal: separacion visual entre formulario y resultado -->
    </form>

    <?php 
    function calcular($a,$b,$operacion){//definicion de 3 parametros 
        //switch: selecciona un bloque segun el valor exacto de $operacion
        switch($operacion){
            case "suma": //coincide con el option suma
            return $a+$b; // operador + (suma) return sale la funcion y entrega el resultado 
            // no se hace break por que return ya corta la ejecion
            case "resta": 
            return $a-$b; // operador - (resta)
            case "multiplicacion": 
            return $a*$b; //operador * (multiplicacion)
            case "division":
            return ($b!=0)?$a/$b : "error: division por cero" ;
            default: // si $operacion tiene un valor no previsto
            return "operacion no validada"; //mensaje de error por buena practica 

        }
    }

    /* PROCESAMIENTO DEL FORMULARIO: solo se ejecuta si el usuario acaba de enviar (POST)*/
    if($_SERVER["REQUEST_METHOD"]==="POST"){ //metodo HTTP 

        //$_POST es un array superglobal con los datos de formulario (clave=name del input)
        //convertimos a float para asegurar tipo numerico en operaciones (los inputs llegan como cadena)

        $a=isset($_POST["a"])? (float)$_POST["a"]:0.0; //conversiona numero decimal
        $b=isset($_POST["b"])? (float)$_POST["b"]:0.0;
        $operacion=isset($_POST["operacion"]) ?$_POST["operacion"]:""; //string con operacion elegida

        //LLAMA A LA FUNCION CON LOS DATOS CAPTURADOS
        $resultado=calcular($a,$b,$operacion); //$resultado puede ser numero o texto de error 

        //echo imprime HTMl htmlspecialchars evita que, si $resultado fuese texto con caracteres especiales, rompa el HTML 
        //(defensa basica XSS, aun que aqui solo imprimimos numeros o mensajes controlados)
        echo"<h3>Resultado: " . htmlspecialchars((string)$resultado, ENT_QUOTES, "UTF-8") . "</h3>";}
    ?>
</body> <!--cierra el contenido visible-->
</html> <!--fin del dicumento HTML-->



