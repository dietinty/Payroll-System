<?php
session_start();

$xml = new DOMDocument();
if (!@$xml->load('http://localhost/php/view/employerXML.php')) {
    die("Failed to load employee data.");
}
$search_id = $_POST['emp_id'];
$found = null;

$employees = $xml->getElementsByTagName('employee');
foreach ($employees as $emp) {
    $id = $emp->getElementsByTagName('emp_id')->item(0)->nodeValue;
    if ($id == $search_id) {
        $found = [
            'emp_id'   => $emp->getElementsByTagName('emp_id')->item(0)->nodeValue,
            'name'     => $emp->getElementsByTagName('name')->item(0)->nodeValue,
            'position' => $emp->getElementsByTagName('position')->item(0)->nodeValue,
            'salary'   => $emp->getElementsByTagName('salary')->item(0)->nodeValue,
        ];
        break;
    }
}
if (!$found) die("Employee not found.");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
<h2>Payroll</h2>

<table border="1" cellpadding="8">
    <tr><td>ID</td><td><?= htmlspecialchars($found['emp_id']) ?></td></tr>
    <tr><td>Name</td><td><?= htmlspecialchars($found['name']) ?></td></tr>
    <tr><td>Position</td><td><?= htmlspecialchars($found['position']) ?></td></tr>
</table>

<table>
    <tbody>
        <tr>
            <h2>Payroll System</h2>
                <form action="../controller/crudcontroller.php" method="POST">
                <input type="hidden" name="action" value="compute">
                <input type="hidden" name="emp_id" value="<?= htmlspecialchars($found['emp_id']) ?>">

                <label for="daysOfWork">Days of Work:</label>
                <input type="text" id="daysOfWork" name="daysOfWork" required> </br></br>

                <select name="award" id ="award">
                <option value="">  Select Award  </option>
                <option value="No Award">No Award</option>
                <option value="Employee Of The Month">Employee of the Month</option>
                <option value="Team Player">Team Player</option>
                <option value="Perfect Attendance">Perfect Attendance</option></select></br></br>

                <button type="submit">Compute</button>
                </form>
        </tr>
    </tbody>
</table>
</body>
</html>