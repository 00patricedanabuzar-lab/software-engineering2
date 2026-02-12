<?php
echo "Exercise 1: The Basic Counter (for loop)<br>
Task: Learn how to repeat an action a specific number of times.<br>";
for ($i = 1; $i <= 20; $i++) {
    echo $i."<br>";
}

echo "Bonus: Print even numbers<br>";
for ($i = 2; $i <= 20; $i+=2) {
    echo $i."<br>";
}
echo "<hr>";

echo "Exercise 2: The Shopping List (foreach loop)<br>
Task: Create a list (array) of 5 items you can buy at a  grocery  store. Use a foreach loop to print  them as a bulleted list<br>";
$items = ["Rice", "Milk", "Eggs", "Sugar", "Butter"];

foreach ($items as $item) {
    echo "- ".$item."<br>";
}
echo  "<hr>";

echo "Exercise 3: The Rocket Countdown (while loop)<br>
Task: Start a variable at 10. Use while loop to count down to 1. After the loop  finishes, print the message: 'Blast off!'<br>";
$count = 10;

while ($count >= 1) {
    echo $count."<br>";
    $count--;
}

echo "Blast off!";
?>
