<?php
$dayoftheweek = date('l');
switch ($dayoftheweek) {
    case 'Monday':
        $message = "Monday Blues";
        $color = "blue";
        break;
    case 'Tuesday':
        $message = "It's taco Tuesday!";
        $color = "green";
        break;
    case 'Wednesday':
        $message = "It's Wellness Wednesday!";
        $color = "yellow";
        break;
    case 'Thursday':
        $message = "It's  Thrownback Thursday!";
        $color = "purple";
        break;
    case 'Friday':
        $message = "Thank God It's Friday!";
        $color = "orange";
        break;
    case 'Saturday':
        $message = "It's Saturday!";
        $color = "pink";
        break;
    case 'Sunday':
        $message = "It's Sunday!";
        $color = "red";
        break;
    default:
        $message = "Invalid day of the week.";
        $color = "black";
} ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What Day Is It?</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: <?php echo $color; ?>;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
    </style>
</head>

<body>
    <h1><?php echo $message; ?></h1>
</body>

</html>