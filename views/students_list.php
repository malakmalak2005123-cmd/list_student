<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90e2; /* Nice Blue */
            --secondary-color: #357abd;
            --bg-color: #f4f7f6;
            --text-color: #333;
            --white: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 800px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .btn-add {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 10px 20px;
            text-decoration: none;
            border-radius: var(--radius);
            transition: background-color 0.3s ease;
            font-weight: 500;
            border: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-add:hover {
            background-color: var(--secondary-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            overflow: hidden;
            border-radius: var(--radius);
        }

        thead {
            background-color: var(--primary-color);
            color: var(--white);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #dddddd;
            transition: background-color 0.2s;
        }

        tbody tr:nth-of-type(even) {
            background-color: #f9f9f9;
        }

        tbody tr:last-of-type {
            border-bottom: 2px solid var(--primary-color);
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        .empty-state {
            text-align: center;
            color: #777;
            padding: 20px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            th, td {
                padding: 10px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student List</h1>
            <a href="/student_project/index.php/add" class="btn-add">+ Add Student</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($list_student)): ?>
                    <?php foreach ($list_student as $stu): ?>
                        <tr>
                            <td><?= htmlspecialchars($stu->getName()) ?></td>
                            <td><?= htmlspecialchars($stu->getEmail()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="empty-state">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>