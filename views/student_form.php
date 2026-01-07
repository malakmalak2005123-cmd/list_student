<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
</head>

<body>
    <h1>Add New Student</h1>

    <form method="POST" action="/student_project/index.php/add">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Save Student</button>
    </form>

    <br>
    <a href="./">Cancel</a>
</body>

</html>