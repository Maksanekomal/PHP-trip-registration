
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP 

    </title>
</head>
<body>
    <div class="container">
        This is my first php website 
        <?php
        echo "Hello world and this is printed using php";

        // Single line comment
        /*
        this 
        is 
        a
        multi
        line
        comment
        */

       
        $variable1 = 2;
        $variable2 = 4;

        echo $variable1;
        echo $variable2;

        echo $variable1 + $variable2;
        


        //operators in php
        //arithmetic 

         echo "<br>";
        echo "The value of variable1 + variable2 is";
        echo "<br>";
        echo $variable1 + $variable2;
         echo "<br>";
                  echo "<br>";
        echo "The value of variable1 - variable2 is";
        echo "<br>";
        echo $variable1 - $variable2;
         echo "<br>";
                  echo "<br>";
        echo "The value of variable1 * variable2 is";
        echo "<br>";
        echo $variable1 * $variable2;
         echo "<br>";
                  echo "<br>";
        echo "The value of variable1 / variable2 is";
        echo "<br>";
        echo $variable1 / $variable2;
         echo "<br>";

         $newVar = $variable1;
         $newVar += 1;
         echo "The value of new variable is ";
         echo $newVar;
         echo "<br>";

         //comparison Operator

         echo "The value of 1==4 is ";
         echo var_dump(1==4);
        echo "<br>";
         echo "The value of 1!=4 is ";
         echo var_dump(1!=4);
echo "<br>";
         echo "The value of 1>=4 is ";
         echo var_dump(1>=4);
echo "<br>";
         echo "The value of 1<=4 is ";
         echo var_dump(1<=4);
         echo "<br>";

         //inc / dec
         
        
         echo $variable1++;
echo "<br>";
          echo $variable2--;
          echo "<br>";
         echo ++$variable1;
         echo "<br>";
         echo --$variable2;

         echo "<br>";


         //logical

         $myVar =(true) and (true);
         echo var_dump($myVar);
echo "<br>";
$var = "this is a string";
echo var_dump($var);
        
        ?>
</div>    
</body>
</html>