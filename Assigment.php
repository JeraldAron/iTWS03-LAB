<?php

// Interface Playable
interface Playable
{
    public function play();
    public function pause();
}

// Abstract class Account
abstract class Account
{
    protected $username;
    protected $plan;

    public function __construct($username, $plan)
    {
        $this->username = $username;
        $this->plan = $plan;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getPlan()
    {
        return $this->plan;
    }
}

// Premium class extending Account and implementing Playable
class Premium extends Account implements Playable
{
    public function play()
    {
        echo "Playing music without ads for premium user " . $this->username . "<br>";
    }

    public function pause()
    {
        echo "Paused<br>";
    }
}

// Free class extending Account and implementing Playable
class Free extends Account implements Playable
{
    public function play()
    {
        echo "Playing music with ads for free user " . $this->username . "<br>";
    }

    public function pause()
    {
        echo "Paused<br>";
    }
}

// Example usage
$premiumUser = new Premium("john_doe", "Premium");
$freeUser = new Free("jane_doe", "Free");

echo "<h2>Premium User:</h2>";
$premiumUser->play();
$premiumUser->pause();

echo "<h2>Free User:</h2>";
$freeUser->play();
$freeUser->pause();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Spotify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Mini Spotify</h1>

        <?php
        include 'Assigment.php'; // Include the classes

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $plan = $_POST['plan'];
            $action = $_POST['action'];

            if ($plan == 'Premium') {
                $user = new Premium($username, $plan);
            } else {
                $user = new Free($username, $plan);
            }

            echo "<div class='mt-4 p-4 bg-blue-100 rounded'>";
            if ($action == 'play') {
                $user->play();
            } elseif ($action == 'pause') {
                $user->pause();
            }
            echo "</div>";
        }
        ?>

        <form method="POST" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="username" name="username" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="plan" class="block text-sm font-medium text-gray-700">Plan</label>
                <select id="plan" name="plan" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="Premium">Premium (No Ads)</option>
                    <option value="Free">Free (With Ads)</option>
                </select>
            </div>
            <div class="flex space-x-4">
                <button type="submit" name="action" value="play" class="flex-1 bg-green-500 text-white py-2 px-4 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">Play</button>
                <button type="submit" name="action" value="pause" class="flex-1 bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Pause</button>
            </div>
        </form>
    </div>
</body>

</html>