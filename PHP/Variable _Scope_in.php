<html>
<head>

</head>
<body>

    <?php
        $x=6;
        echo "<h1>Gobal scope variable x is: $x </h1>";
        function Test(){
            echo "This is the value of x inside the function: " .$x. "<br>";

        }
        Test();
        echo "This is the value of x outside the function: " .$x ."<br>";
        

        function Test2(){
            $y= 10;
            echo "<h1>Local scope variable y is: $y </h1>";
            echo "This is the value of y inside the function: " .$y. "<br>";
        }
        Test2();
        echo "This is the value of y outside the function: " .$y. "<br>";
    
        echo "<h1>Static scope</h1>";

        function Test3(){
            static $z= 0;
            echo "This is the value of z inside the function: " .$z. "<br>";
            $z++;
        }       
        Test3();
        echo "<br>";
        Test3();
        echo "<br>";
        Test3(); 

        echo "<h1>Global Variables</h1>";

        $a=10;
        $b=20;

        function Test4(){
            global $a,$b;
            $b= $a + $b;

        }
        Test4();
        echo "The value of b is: " .$b. "<br>";

    ?>

</body>
</html>