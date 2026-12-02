
<!DOCTYPE html>
<html>
<head>
    <title>Employee Details</title>
</head>
<body>

<h2>EMPLOYEE DETAILS</h2>

<form method="POST">

    Employee ID:
    <input type="number" name="emp_id" required>
    <br><br>

    Employee Name:
    <input type="text" name="emp_name" required>
    <br><br>

    Designation:
    <input type="text" name="designation" required>
    <br><br>

    Salary:
    <input type="number" name="salary" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    <input type="submit" name="submit" value="Save Employee">

</form>

<?php

$conn = mysqli_connect(
    "localhost", "root", "", "employee_db"
);

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['submit'])) {

    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $email = $_POST['email'];

    // Check duplicate Employee ID or Email
    $check = "SELECT * FROM employees
              WHERE emp_id = ? OR email = ?";

    $stmt = mysqli_prepare($conn, $check);

    mysqli_stmt_bind_param(
        $stmt, "is", $emp_id, $email
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color:red;'>
        Employee ID already exists!
        Duplicate entry is not allowed.
        </p>";

    } else {

        $sql = "INSERT INTO employees
        (emp_id, emp_name, designation, salary, email)
        VALUES (?, ?, ?, ?, ?)";

        $insert = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $insert, "issis",
            $emp_id, $emp_name, $designation,
            $salary, $email
        );

        if (mysqli_stmt_execute($insert)) {

            echo "<p style='color:green;'>
            SUCCESS: Employee details inserted successfully!
            </p>";

        } else {

            echo "<p style='color:red;'>
            Error inserting employee details.
            </p>";
        }

        mysqli_stmt_close($insert);
    }

    mysqli_stmt_close($stmt);
}

?>

<h2>ALL EMPLOYEE DETAILS</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Employee ID</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Salary</th>
    <th>Email</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM employees");

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>" . htmlspecialchars($row['emp_id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['emp_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['designation']) . "</td>";
    echo "<td>" . htmlspecialchars($row['salary']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";

    echo "</tr>";
}

mysqli_close($conn);

?>

</table>

</body>
</html>

