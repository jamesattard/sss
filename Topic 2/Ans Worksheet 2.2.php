<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

		<title>Worksheet 2</title>
	</head>
	<body>
		<div class="container text-center">
			<hr/>
			<h1>Server Side Scripting - Worksheet 2</h1>
			<hr/>
			<?php
				//q12 
				echo "<h2>Q12</h2>";
				$arrayMarks = array(40,50,45,60,50);
				$countMarks = count($arrayMarks);
				$sum = array_sum($arrayMarks);
				$mean = $sum/$countMarks;
				
				echo "Count marks: $countMarks<br/>";
				echo "Sum marks: $sum<br/>";
				echo "Average mark is $mean<br/>";

				function calc($array) {
					$countMarks = count($array);
					$sum = array_sum($array);
					$mean = $sum/$countMarks;

					return $mean;
				}

				//using the function
				$meanFunc = calc($arrayMarks);
				echo "Average mark (using function) is $meanFunc<br>";
				echo "<hr/>";

				//q13
				echo "<h2>Q13</h2>";
				$age = 40;
				if ($age > 18) {
					echo "You may enter the club<br>";
				}
				else {
					echo "You are not old enough to enter the club!<br>";
				}
			
				$password = "ginger";
				if ($password == "ginger") {
					echo "Password correct!";
				}
				else {
					echo "Password incorrect, please try again!";
				}

				echo "<hr/>";

				//q14
				echo "<h2>Q14</h2>";
				$randomNumber = rand(1,10);
				if ($randomNumber == 7) {
					echo "You Won!";
				}
				else {
					echo "Random number was $randomNumber. You lose, try again!";
				}
				echo "<hr/>";

				//q15
				echo "<h2>Q15</h2>";
				$randNum1 = rand(1,3);
				$randNum2 = rand(1,3);
				$randNum3 = rand(1,3);

				echo "Random numbers: $randNum1, $randNum2, $randNum3<br>";
				if ($randNum1 == $randNum2 && $randNum2 == $randNum3 && $randNum1 == $randNum3) {
					echo "You won! All numbers are equal!";
				}
				echo "<hr/>";

				//q16
				echo "<h2>Q16</h2>";
				echo "For loop (1 - 10)<br>";
				for ($i = 1; $i <= 10; $i++) {
					print $i."<br>";
				}
				echo "<br/>For Loop (10 - 1)<br>";
				for ($i = 10; $i >= 1; $i--) {
					print $i."<br>";
				}
				echo "<hr/>";

				//q17
				echo "<h2>Q17</h2>";
				echo "Even numbers (1 - 50)<br>";
				for ($i = 2; $i <= 50; $i+=2) {
					print $i."<br>";
				}
				echo "<hr/>";

				//q18
				echo "<h2>Q18</h2>";
				
				for ($i =1; $i <= 10; $i+=1) {
					echo $i;
					if ($i < 10)
						echo "..";
				}
				echo " (for loop) <br/>";
				$i = 1;
				while ($i <= 10) {
					echo $i;
					if ($i < 10)
						echo "..";
					$i++;
				}
				echo " (while loop)<br>";
				$i = 1;
				do {
					echo $i;
					if ($i < 10)
						echo "..";
					$i++;
				} while ($i <= 10);
				echo " (do while loop)<br>";
				echo "<hr/>";

				//q19
				echo "<h2>Q19</h2>";
				echo "<br/>For Loop: <br/>";
				for ($i =1; $i <= 10; $i+=1) {
					echo "$i * 8 = ".($i*8)."<br/>";
				}
				echo "<br/>While loop:<br/>";
				$i = 1;
				while ($i <= 10) {
					echo "$i * 8 = ".($i*8)."<br/>";
					$i++;
				}
				echo "<br/>Do While loop:<br/>";
				$i = 1;
				do {
					echo "$i * 8 = ".($i*8)."<br/>";
					$i++;
				}while ($i <= 10);
				echo "<hr/>";

				//q20
				echo "<h2>Q20</h2>";
				$arrayNumbers = array();

				for ($i =1; $i <= 10; $i+=1) {
					$arrayNumbers[] = rand(1,10);
				}
				
				for ($i =0; $i <= count($arrayNumbers)-1; $i+=1) {
					echo "Array element $i. Value contained is ".$arrayNumbers[$i]."<br/>";
				}

				echo "<hr/>";

				//q21
				echo "<h2>Q21</h2>";
				$x = 6;
				
				while ($x <= 20) {
					echo $x."<br/>";
					$x+=2;
				}
				echo "<hr/>";

				//q22
				echo "<h2>Q22</h2>";
				$i = 100;
				
				while ($i >= 0) {
					echo $i."<br/>";
					$i-=10;
				}
				echo "<hr/>";
				
				//q23
				echo "<h2>Q23</h2>";
				$x = 6;
				
				do {
					echo $x."<br/>";
					$x+=2;
				} while ($x <= 20);
				echo "<hr/>";

				//q24
				echo "<h2>Q24</h2>";
				$i = 100;
				
				do {
					echo $i."<br/>";
					$i-=10;
				} while ($i >= 0);
				echo "<hr/>";

				//q25
				echo "<h2>Q25</h2>";
				
				for ($i = 0; $i <= 5; $i++) {
					
					if ($i % 2 == 0)
						$color = "red";
					else
						$color = "green";
					
					echo '<div style="background-color: '.$color.'">'.$i.'</div>'; 
				}
				echo "<hr/>";

				//q26
				echo "<h2>Q26</h2>";
				$counter = 1;
				while (true) {
					echo "Counter is $counter<br/>";
					if ($counter == 10)
						break;
					$counter++;
				}
					
				echo "<hr/>";

				//q27
				echo "<h2>Q27</h2>";
				
				for ($i = 0; $i <= 4; $i+=1) {
					if ($i == 2)
						continue;
					echo $i." ";
				}
					
				echo "<hr/>";

				//q28
				echo "<h2>Q28</h2>";
				$destination = rand(1,10);
				
				switch ($destination) {
					case 1:
						echo "Going to Las Vegas<br/>";
						break;
					case 2:
						echo "Going to Amsterdam<br/>";
						break;
					case 3:
						echo "Going to Egypt<br/>";
						break;
					case 4:
						echo "Going to Tokyo<br/>";
						break;
					default:
						echo "Going nowhere";
				}
				echo "<hr/>";
				
			?>
		</div>
	</body>
</html>