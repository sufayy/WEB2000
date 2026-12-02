


<!DOCTYPE html>
<html>
<head>
    <title>Book Information</title>
</head>
<body>

<h2>BOOK INFORMATION</h2>

<form method="POST">
    Book Number:
    <input type="number" name="book_no" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Edition:
    <input type="number" name="edition" required><br><br>

    Publisher:
    <input type="text" name="publisher" required><br><br>

    <input type="submit" name="submit" value="Save Book">
</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $check = mysqli_query(
        $conn,
        "SELECT * FROM book_details WHERE book_no='$book_no'"
    );

    if (mysqli_num_rows($check) > 0) {

        echo "<p>Error: Book Number already exists!</p>";

    } else {

        $sql = "INSERT INTO book_details
                (book_no, title, edition, publisher)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "isss",
            $book_no, $title, $edition, $publisher
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<p>Book details inserted successfully!</p>";
        } else {
            echo "<p>Error inserting book details.</p>";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<h2>ALL BOOK DETAILS</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Book Number</th>
    <th>Title</th>
    <th>Edition</th>
    <th>Publisher</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM book_details");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
    echo "</tr>";
}

mysqli_close($conn);

?>

</table>

</body>
</html>

