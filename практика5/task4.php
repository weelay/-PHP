<?php

$students = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];

usort($students, fn($a, $b) => $b['grade'] <=> $a['grade']);

echo "Рейтинг студентов:\n";

foreach ($students as $student) {
    echo $student['name'] . " — " . $student['grade'] . PHP_EOL;
}

$alphabet = $students;

usort($alphabet, fn($a, $b) => strcmp($a['name'], $b['name']));

echo "\nПо алфавиту:\n";

foreach ($alphabet as $student) {
    echo $student['name'] . PHP_EOL;
}

$greaterThan = fn($limit) => fn($student) => $student['grade'] > $limit;

$bestStudents = array_filter($students, $greaterThan(4.0));

echo "\nСтуденты с оценкой выше 4.0:\n";

foreach ($bestStudents as $student) {
    echo $student['name'] . " — " . $student['grade'] . PHP_EOL;
}

echo "Количество студентов: " . count($bestStudents);
?>