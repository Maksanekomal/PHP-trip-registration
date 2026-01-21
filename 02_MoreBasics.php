
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .container{
        max-width: 80%;
        background-color: rgb(228, 195, 195);
        margin : auto;
        padding : 23px;
    }
</style>
<body>
    <div class="container">
        <h1>
            lets learn abut php
        </h1>
        
        <?php
        $age = 7;
        if($age>18){
            echo "you can go to party";
        }
        else if($age==7){
            echo "you are 7 yrs old";
        }
        else{
            echo "you can't go to party";
        }

        //loops
        $a = 0;
        while ($a <= 5) {
            echo "<br> the value of a is: ";
            echo $a;
            $a++;
            }


            //fun
            function print_number($number){
                echo "<br> Your number is ";
                echo $number;
            }
            print_number()
        ?>
    </div>


    
</body>
</html>