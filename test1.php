<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

    </style>
</head>
<body>
    <ul>
    <?php
    $oceny = array(
        "Matematyka" => 2,
        "Informatyka"=> 5,
        "Język polski"=> 6,
        "Biologia" => 6,
        "Muzyka" => 6
    );
    $srednia = 0;
    $zagrozenie = '';
    foreach($oceny as $klucz=>$ocena) {
        echo "<li>";
        echo "przedmiot: " . $klucz  . " ocena: " . $ocena;
        echo "</li>";
        $srednia += $ocena;
        if($ocena == 1) {
            $zagrozenie = true;
        }
          
    }

    echo "<p>Średnia ocen: " . $srednia / sizeof($oceny) . "</p>";

    
    

    if($srednia / sizeof($oceny) >= 4.75) {
        echo "<p>Gratulacje! Przysługuje Ci pasek </p>";
    }else if($zagrozenie != true) {
        echo "<p>Zdałeś do następnej klasy </p>";
    }else {
        echo "<p>Niestety, musisz poprawić oceny </p>";
    }
        
    ?>
    </ul>   
        

</body>
</html>