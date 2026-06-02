<!DOCTYPE html>
<html>
<head>
    <title>Payroll System Login Page</title>
</head>

<h1>Payroll System Login Page</h1>
<body>
    <form action="../controller/controller.php" method="POST">
        <label>Employee Number:</label><br>
        <input type="text" name="emp_id" id="emp_id" placeholder="Enter your employee number" required>
        <br><br>
        <label>Password:</label><br>
        <input type="password" name="password" id="password" placeholder="Enter your password" required>
        <br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>