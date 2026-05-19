<?php

$listings = [
    [
        'id' => 1,
        'title' => 'Software Engineer',
        'description' => 'We are seeking for a skilled software engineer to join our team.',
        'salary' => 80000,
        'location' => 'Japan',
        'tags' => ['PHP', 'JavaScript', 'MySQL']
    ],
    [
        'id' => 2,
        'title' => 'Web Developer',
        'description' => 'We are looking for a talented web developer to create and maintain our website.',
        'salary' => 60000,
        'location' => 'Canada',
        'tags' => ['HTML', 'CSS', 'JavaScript']
    ],
    [
        'id' => 3,
        'title' => 'Data Analyst',
        'description' => 'We are in need of a data analyst to analyze and interpret complex data sets.',
        'salary' => 70000,
        'location' => 'Europe',
        'tags' => ['Python', 'SQL', 'Data Visualization']
    ],
    [
        'id' => 4,
        'title' => 'Web Designer',
        'description' => 'We are seeking a creative web designer to develop visually appealing and user-friendly websites.',
        'salary' => 55000,
        'location' => 'Los Angeles',
        'tags' => ['UI/UX Design', 'Figma', 'Adobe XD']
    ],
    [
        'id' => 5,
        'title' => 'Mobile App Developer',
        'description' => 'We are looking for a skilled mobile app developer to build cross-platform applications.',
        'salary' => 85000,
        'location' => 'New York',
        'tags' => ['React Native', 'iOS', 'Android']
    ]
];

//helper function
function formatSalary($salary)
{
    return '$' . number_format($salary, 2);
}
//anonymous function
$formattedSalary = function ($salary) {
    return '$' . number_format($salary, 2);
};
// arrow function
$formattedSalary = fn($salary) => '$' . number_format($salary, 2);


function filterByLocation($listings, $location)
{
    return array_filter($listings, function ($job) use ($location) {
        return strnatcasecmp($job['location'], $location) === 0;
    });
}
if (isset($_GET['location'])) {
    $location = $_GET['location'];
    $listings = filterByLocation($listings, $location);
}
else {
    $filteredLocations = array_filter($listings, function ($job) {
        return strnatcasecmp($job['location'], 'New York') === 0;
    });
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Job Listings</title>
</head>

<body class="bg-gray-100">

    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">Job Listings</h1>
        </div>
    </header>

    <div class="container mx-auto p-4 mt-4">
        <!-- Output -->
        <?php foreach ($listings as $index => $job): ?>
            <div class="md my-4">
                <div class="p-4 
                <?php if ($index % 2 === 0): ?>
                    bg-pink-300
                    <?php else: ?>bg-cyan-300
                        <?php endif; ?>
                    rounded-lg shadow-md">

                    <h2 class="text-xl font-semibold"><?php echo $job['title']; ?></h2>
                    <p class="text-gray-700 text-lg mt-2"><?php echo $job['description']; ?></p>

                    <ul class="mt-4">
                        <li class="mb-2">
                            <strong>Salary: </strong>
                            <?= $formattedSalary($job['salary']); ?>
                        </li>
                        <li class="mb-2">
                            <strong>Location: </strong>
                            <?php echo $job['location']; ?>
                            <?php echo ($job['location'] === 'New York') ? '<span class="inline-block bg-green-400 text-white px-3 py-1 rounded-full text-sm font-semibold ml-2">Remote</span>' : '<span class="inline-block bg-blue-400 text-white px-3 py-1 rounded-full text-sm font-semibold ml-2">Onsite</span>'; ?>
                        </li>
                        <?php if ($index !== 2): ?>
                            <li class="mb-2">
                                <strong>Tags: </strong>
                                <?php echo implode(', ', $job['tags']); ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>

</html>