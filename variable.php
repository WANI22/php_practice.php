<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Variables in PHP</h1>
    <p>
       <?php
// STRING VARIABLES
$name = "Wani Henry";
$food = "chipps";
$email = "henryko@gmail.com";

// INTEGER VARIABLES
$age = 23;
$users = 500;
$quantity = 20;

// FLOAT VARIABLES
$GPA = 4.6;
$price = 20.99;
$tax_rate = 0.09; // 9%

// BOOLEAN VARIABLES
$employed = true;
$online = false;
$for_sale = true;

// CALCULATIONS
$total_price = $price * $quantity;
$tax_amount = $price * $tax_rate;
$total_with_tax_single = $price + $tax_amount;
$total_with_tax_all = $total_price + ($total_price * $tax_rate);

// OUTPUT
echo "This is $name <br>";
echo "This is my $age year old <br><br>";
echo "Hello Mr. $name <br>";
echo "I like $food <br>";
echo "Email me on $email <br>";
echo "My name is $name and I am $age years old. <br><br>";

echo "The price of the $food is $$price <br>";
echo "You are $age years old and your email is $email <br>";
echo "There are $users users and the quantity is $quantity <br><br>";

echo "The total price of the order is $$total_price <br>";
echo "You would like to order $quantity $food"."s and the total price is $$total_price <br><br>";

echo "Your GPA is $GPA <br>";
echo "Your $food is $$price <br>";
echo "The tax is " . ($tax_rate * 100) . "% <br>";
echo "The total price with tax (1 $food) is $$total_with_tax_single <br>";
echo "The total price for $quantity $food"."s with tax is $$total_with_tax_all <br><br>";

echo "Online status: " . ($online ? "Online" : "Offline") . "<br>";
echo "Employment status: " . ($employed ? "Employed" : "Unemployed") . "<br>";
echo "For sale: " . ($for_sale ? "Yes" : "No") . "<br><br>";

echo "You have ordered $quantity chipps and the total price with tax is $$total_with_tax_all <br>";
echo "You have ordered $quantity x chipps <br>";
echo "Your total price with tax is $$total_with_tax_all <br>";

?>
    </p>
</body>
</html>