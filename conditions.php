<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions</title>
</head>
<body>
    <h1>AGE TEST PROGRAM</h1>
    <P>
        <?php

            $age = 17; // Change this value to test different ages~

    if ($age == 0) {
            echo "You are not yet born.";
        }
    elseif ($age >= 20 && $age < 60) {
            echo "Account created successfully.";
        }
    elseif ($age < 20) {
            echo "You are not allowed to create an account.";
        }
    else {
        echo "You are a senior citizen.";
}

?>
    </P>
</body>
</html>