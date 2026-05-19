<?php


$members = [
    'Robert Plant',
    'Jimmy Page',
    'John Paul Jones'
];

$band = [
    ['name' => 'Robert Plant', 'role' => 'Vocalist', 'albums' => ['I', 'II', 'IV']],
    ['name' => 'Jimmy Page', 'role' => 'Guitarist', 'albums' => ['I', 'II', 'III', 'IV']],
    ['name' => 'John Paul Jones', 'role' => 'Bassist', 'albums' => ['I', 'II']],
    ['name' => 'John Bonham', 'role' => 'Drummer', 'albums' => []]
];

$groups = [['I', 'II'], ['III'], ['IV', 'I', 'II']];

foreach ($groups as $i => $g) { // The foreach loop iterates through each group in the $groups array. The $i variable holds the current index of the loop, and $g holds the current group being processed. Inside the loop, it uses the count() function to get the number of elements in the current group ($g) and the total number of groups (count($groups)). It then echoes this information in a formatted string.
    echo count($g) . ' of ' . count($groups) . "<br>";
}
// output:  
// 2 of 3
// 1 of 3
// 3 of 3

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
    <header class="bg-blue-600 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-bold">PHP</h1>
        </div>
    </header>
    <div class="container mx-auto p-4 mt-4">
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <ul class="mb-6">
                <!-- The foreach loop iterates through each member in the $members array, assigning the current member to the variable $member for each iteration. The loop continues until it has gone through all members in the array. -->
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <li><?= $band[$i]['name'] . ' - Reverse #: ' . (4 - $i) ?></li>
                <?php endfor; ?>
                <!-- output:  
                        Robert Plant - Reverse #: 4
                        Jimmy Page - Reverse #: 3
                        John Paul Jones - Reverse #: 2
                        John Bonham - Reverse #: 1 -->
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <ul class="mb-6">
                <!-- The foreach loop with index allows you to access both the index and the value of each element in the array. In this case, $index will hold the current index of the loop, and $member will hold the corresponding value from the $band array. The loop continues until it has gone through all members in the array. -->
                <?php foreach ($band as $index => $member): ?>
                    <!-- The if statement checks if the current index ($index) is in the array [1, 3]. If it is, it executes the code inside the if block, which echoes the member's name, role, total number of albums (using count() function on the 'albums' array), and the album index (which is the total number of albums out of 4). -->
                    <?php if (in_array($index, [1, 3])): ?>
                        <li>
                            <?= $member['name'] . ' - ' . $member['role'] . ' - Total Albums: ' . count($member['albums'])
                                . ' - Album Index: ' . count($member['albums']) . '/4' ?>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <!-- output:  
                        Jimmy Page - Guitarist - Total Albums: 4 - Album Index: 4/4
                        John Bonham - Drummer - Total Albums: 0 - Album Index: 0/4 -->
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <ul class="mb-6">
                <?php foreach ($band as $members) : ?>
                    <!-- The foreach loop iterates through each member in the $band array, assigning the current member to the variable $members for each iteration. The loop continues until it has gone through all members in the array. Inside the loop, it echoes the member's name and the count of their albums out of the total number of albums (which is determined by counting the 'albums' array for that member and dividing it by the total number of members in the band). -->
                    <li><?= $members['name'] . ': ' . count($members['albums']) . '/' . count($band) ?></li>
                <?php endforeach; ?>
                <!-- output:  
                        Robert Plant: 3/4
                        Jimmy Page: 4/4
                        John Paul Jones: 2/4
                        John Bonham: 0/4 -->
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <ul class="mb-6">
                <?php foreach ($band as $members) : ?>
                    <!-- only John Bonham's name will be displayed because in $member['name'], the last in the array will be looped -->
                    <li><?= $member['name'] . ': ' . count($members['albums']) . '/' . count($band) ?></li>
                <?php endforeach; ?>
                <!-- output:  
                        John Bonham: 3/4
                        John Bonham: 4/4
                        John Bonham: 2/4
                        John Bonham: 0/4 -->
            </ul>
        </div>
</body>

</html>