<?php
// Name: Bright Bortey Sackey | Student ID: 22468444 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22468444', '  Bright Bortey Sackey  ');
echo "Record: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

$attempts = [
    ['DCIT 201', 85],
    ['DCIT 203', 72.5],
    ['MATH 223', 64],
    ['DCIT 205', 105],   // above 100
    ['DCIT 207', -1],    // below 0
    ['DCIT 201', 90],    // duplicate
    ['dcit201', 50],     // bad format
];
foreach ($attempts as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code = $score: $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}\n";
}
