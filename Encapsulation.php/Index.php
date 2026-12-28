//Carmichael Ntim    //22492043         //Question 1

<?php


require_once "StudentRecord.php";

try {

    $student = new StudentRecord("12345678", "John Mensah");

    echo "<h2>Student Information</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br><br>";

    echo "<h3>Adding Scores</h3>";

    var_dump($student->addScore("DCIT 201", 85));
    echo "<br>";

    var_dump($student->addScore("MATH 121", 78));
    echo "<br>";

    var_dump($student->addScore("STAT 111", 92));
    echo "<br>";

    echo "<h3>Testing Invalid Scores</h3>";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 202", 105));
    echo "<br>";

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90));
    echo "<br>";

    echo "Bad course code: ";
    var_dump($student->addScore("dcit201", 80));
    echo "<br>";

    echo "<h3>Student Results</h3>";

    echo "Number of courses: " . $student->getCourseCount() . "<br>";

    echo "Average score: " . $student->getAverage() . "<br>";

    echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "<br>";
    echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "<br>";
    echo "STAT 111 Grade: " . $student->getGrade("STAT 111") . "<br>";

    echo "<h3>Testing Empty Name</h3>";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "<br>";
    }

    echo "<h3>Testing Private Property</h3>";

    try {
        echo $student->scores;
    } catch (Error $e) {
        echo "Error: Cannot access private scores property.<br>";
    }

    echo "<h3>Testing Readonly Property</h3>";

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Error: Cannot modify readonly student ID.<br>";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}