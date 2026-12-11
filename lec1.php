<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecture 1</title>
</head>
<body>
    <h1>Lecture 1</h1>
    <?php
        function f1($a, $b){
            return $a+$b;
        }

        echo "<h1>f1(3, 9)</h1>";

        echo "<h1>".f1(3, 9)."</h1>";

        echo "<h1>This is my first PHP Code!!!</h1>";

        $x = 30;

        if($x < 21){
            echo "<hr>";
            echo $x - 5;
            echo "<hr>";
        }else{
            echo "<hr>";
            echo $x + 5;
            echo "<hr>";
        }

        for($i=0; $i<20; $i++){
            echo "<h2>$i</h2>";
        }
    ?>
</body>
</html>