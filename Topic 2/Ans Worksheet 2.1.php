<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

		<title>Worksheet 1</title>
	</head>
	<body>
		<div class="container text-center">
			<hr/>
			<h1>Server Side Scripting - Worksheet 1</h1>
			<hr/>
			<?php
				//1
				echo "<h2>1</h2>";
				echo "Hello World<br/>";

				//2
				echo "<hr/>";
				echo "<h2>2</h2>";
				$foo = true;
				$age = 18;
				$height = 1.95;

				echo "Boolean foo is filled with: $foo";
				echo "<br/>I am $age years old";
				echo "<br/>I am $height m long";

				//3
				echo "<hr/>";
				echo "<h2>3</h2>";
				echo "<p>Hello from the php compiler!</p>";
				echo '<img src="submarine.jpg" alt="Submarine"/>';

				//4
				echo "<hr/>";
				echo "<h2>4</h2>";
				$expand = 77.33;
				$either = 80;

				echo "Arnold once said: \"I'll be back\"<br/>";
				echo "You deleted C:\\*.*?<br/>";
				echo "<br/>";
				echo 'Variables do not $expand $either';
				echo "<br/>However, when using double quotes, variables expand! $expand $either";


				//5
				echo "<hr/>";
				echo "<h2>5</h2>";
				define("CONST_1", "Hello World");
				define("CONST_2", "Blalala");

				echo "Value of Constant 1 is: ".CONST_1." and the value of Constant 2 is ".CONST_2;

				//6
				echo "<hr/>";
				echo "<h2>6</h2>";
				$name = "Joe Borg";
				$age = 20;

				echo "My name is $name and I am $age years old";

				//7
				echo "<hr/>";
				echo "<h2>7</h2>";

				$num1 = 10;
				$num2 = 5;

				echo "$num1 + $num2 = ".($num1 + $num2)."<br/>";
				echo "$num1 - $num2 = ".($num1 - $num2)."<br/>";
				echo "$num1 * $num2 = ".($num1 * $num2)."<br/>";
				echo "$num1 / $num2 = ".($num1 / $num2)."<br/>";

				//8
				echo "<hr/>";
				echo "<h2>8</h2>";

				$a = 20;
				$b = 10;
				$c = $b - $a;

				echo "Variable C's value is now ".$c;

				//9

				echo "<hr/>";
				echo "<h2>9</h2>";
				
				$name = "Joseph";
				$surname = "Borg";

				$fullname = "$name $surname";
				echo "Full name is $fullname";

				//10
				echo "<hr/>";
				echo "<h2>10</h2>";

				define("PI", 3.142);
				$radius = 5;

				$answer = PI * pow($radius, 2);
				//$answer = PI * $radius * $radius;

				echo "The answer of a circle with radius 5cm is $answer cm";

				//11
				echo "<hr/>";
				echo "<h2>11</h2>";

				$one_inch = 2.54;
				$answer2 = 50 / $one_inch;

				echo "50cm are equal to $answer2 inches";

				//* END *
			?>
		</div>
	</body>
</html>