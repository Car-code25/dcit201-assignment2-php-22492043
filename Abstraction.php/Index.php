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

 $foodItem1 = new FoodItem("Canned Peas", 40, "PUEYNN", "2026-07-12");
 $foodItem2 = new FoodItem("Tasty tom", 20, "RRIU98", "2024-08-19");
 $electronicItem1 = new ElectronicItem("Binatone Blender", 600, "OUTIO", 8);
 $smartPhone1  = new SmartPhone("Samsung Galaxy Zflip", 4500, "GALAYIUY", 5, "240GB");

 echo $foodItem1->getSummary();
 echo $foodItem2->getSummary();
 echo $electronicItem1->getSummary();
 echo $smartPhone1->getSummary();

 echo $foodItem1->isExpired("2026-07-12");
 echo $foodItem2->isExpired("2023-07-08");

 echo $smartPhone1->addDiscount(20);

 if($smartPhone1 instanceof Product){
     echo "Smart phone is a product";
 }

 else{
     echo "Smart phone is not a product";
 }

 echo get_parent_class($smartPhone1);


require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$payments = [
        new MobileMoney(Network::MTN, "0241234567"),
        new CardPayment("1234567890123456"),
        new CashPayment(),
        new BankTransfer("GCB")
];

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n";
    $totalFees += $payment->getFee(200);
}

echo "Total fees: GHS " . $totalFees . "\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}


require_once "Exportable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $filepath = "output/" . $basename . "." . $e->getExtension();

    file_put_contents($filepath, $e->export($rows));

    return $filepath;
}


$rows = [
        ["Name" => "John", "Age" => 20],
        ["Name" => "Peter", "Age" => 22],
        ["Name" => "Mary", "Age" => 21]
];

$csv = new CsvExporter("Student Report", "2026-12-28");

$markdown = new MarkdownExporter("Student Report", "2026-12-28");

echo saveReport($csv, $rows, "students_csv");

echo "\n";

echo saveReport($markdown, $rows, "students_markdown");


require_once "Exportable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }
    $filepath = "output/" . $basename . "." . $e->getExtension();
    file_put_contents($filepath, $e->export($rows));
    return $filepath;
}

$rows = [["Name" => "John", "Mathematics" => 85, "Science" => 90], ["Name" => "Peter", "Mathematics" => 78, "Science" => 82], ["Name" => "Mary", "Mathematics" => 92, "Science" => 88]];
try {
    $report = new ReportExporter("Student Scores", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}
$csv = new CsvExporter("Student Scores", "2026-12-28");
$markdown = new MarkdownExporter("Student Scores", "2026-12-28");
echo "CSV REPORT\n";
echo $csv->export($rows);
echo "\n\nMARKDOWN REPORT\n";
echo $markdown->export($rows);
echo "\n\nSAVING REPORTS\n";
echo saveReport($csv, $rows, "student_scores_csv");
echo "\n";
echo saveReport($markdown, $rows, "student_scores_markdown");
