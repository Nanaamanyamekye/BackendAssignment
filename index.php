
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
    //$x=5;local scope
    function myText() {
        //static $x=5;//local scope
       // echo  $x;
       
        //$x++;
       // $x = 5;
       // $y = 10;

            //global $x, $y;
            //$z = $x + $y;

           // echo (rand(1,100));
           // echo "hell
           // o world! Life is what you make and not what we make so trust in your capabilities";

          //<td>name</td>
          //<td>age</td>
          //<td>programme</td>
           $students = [
            [
                "Ama",
                 20,
                 "BTech CS"

            ],
            [
               "Kojo",
                "22",
                "BTech CS"
            ]
        ];
           
             foreach($students as $student){
               foreach($student as $value){
                  echo "$value" . " "                 
               }
               echo "<br>";
               echo "<br>";
           }


        

        //echo $z;
    }
        myText();
       // myText();
        //myText();
        //echo "variable x outside the function is: $x";
        // echo "<p>hello</p>"
    
    ?>
</body>
</html>