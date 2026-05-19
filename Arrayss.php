<?php
$ids = [10, 22, 16, 67, 34];
$user = ['user1', 'user2', 'user3'];
$output = count($ids);
$sorted_ids = rsort($ids);
array_push($ids, 100);


for ($i = 0; $i < count($ids); $i++) {
    echo $ids[$i] . '<br>';
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Array Functions</title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">PHP</h1>
        </div>
    </header>
    <div class="container mx-auto p-4 mt-4">
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <!-- Output -->
            <p class="text-xl"><?= $output ?></p>
            <h2 class="text-xl font-semibold my-4">IDs Array</h2>
            <p><?= print_r($ids, true) ?></p>
        </div>
    </div>
</body>

</html>