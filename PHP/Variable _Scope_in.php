<html>
<head>

</head>
<body>

    <?php
        $x=6;
        echo "<h1>Gobal scope variable x is: $x </h1>";

        echo "<h3>The Global scoped variable x is not accessible inside the function Test() because it is defined outside the function.</h3>";

        function Test(){
            echo "This is the value of x inside the function: " .$x. "<br>";

        }
        Test();
        echo "This is the value of x outside the function: " .$x ."<br>";
        

        function Test2(){
            $y= 10;
            echo "<h1>Local scope variable y is: $y </h1>";

            echo "<h3>The Local scoped variable y is not accessible outside the function Test2() because it is defined inside the function.</h3>";

            echo "This is the value of y inside the function: " .$y. "<br>";
        }
        Test2();
        echo "This is the value of y outside the function: " .$y. "<br>";
    
        echo "<h1>Static scope</h1>";

        echo "<h3>The static scoped variable z is accessible inside the function Test3() because it is defined inside the function and retains its value between function calls.</h3>";    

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

        echo "<h1>'global' Keywords</h1>";

        $a=10;
        $b=20;

        function Test4(){
            global $a,$b;
            $b= $a + $b;

        }
        Test4();
        echo "The value of b is: " .$b. "<br>";

        echo "<h1>Super Global Variables</h1>";

        $c=90;
        $d=100;

        function Test5(){
            $GLOBALS['d']= $GLOBALS['c'] + $GLOBALS['d'];
        }
        Test5();
        echo "The value of d is: " .$d. "<br>";
    ?>

</body>
</html>