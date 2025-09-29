 <?php
// First question

echo "Twinkle, Twinkle little star." . "<br>";

$word1 = "Twinkle";
$word2 = "star";

echo "$word1, $word1 little $word2." . "<br>";

$word1 = "Shine";
$word2 = "moon";
echo "$word1, $word1 little $word2." . "<br>";

// Second question

$x = 10;
$y = 7;
echo "$x + $y = " . ($x + $y) . "<br>";
echo "$x - $y = " . ($x - $y) . "<br>";
echo "$x * $y = " . ($x * $y) . "<br>";
echo "$x / $y = " . ($x / $y) . "<br>";
echo "$x % $y = " . ($x % $y) . "<br>";

// Third question

$value = 8;
echo "Value is now $value." . "<br>";
$value += 2;
echo "Add 2. Value is now $value." . "<br>";
$value -= 4;
echo "Subtract 4. Value is now $value." . "<br>";
$value *= 5;
echo "Multiply by 5. Value is now $value." . "<br>";
$value /= 3;
echo "Divide by 3. Value is now $value." . "<br>";
$value++;
echo "Increment value by one. Value is now $value." . "<br>";
$value--;
echo "Decrement value by one. Value is now $value." . "<br>";

//Fourth question

$name = "Harry";
$age = 28;
$nothing = NULL;
var_dump($name);
echo "<br>";
echo $name . "<br>";
var_dump($age);
echo "<br>";
var_dump($nothing);
echo "<br>";

// Fifth question

$around = "around";
echo 'What goes ' . $around . ' , comes ' . $around . '.' . "<br>";

$current_month = date('F', time());
if ($current_month == "August") {
    echo "It's August, so it's really hot.";
} else {
    echo "Not August, so at least not in the peak of the heat.";
}
?>
