<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    public function list()
    {
        $studentdata = include __DIR__ . '/../data/students.php';
        if (!is_array($studentdata)) $studentdata = [];

        $list_student = [];
        foreach ($studentdata as $stu) {
            $list_student[] = new Student($stu['name'], $stu['email']);
        }

        include __DIR__ . '/../views/students_list.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (!empty($name) && !empty($email)) {
                $studentdata = include __DIR__ . '/../data/students.php';
                if (!is_array($studentdata)) 
                    $studentdata = [];

                $studentdata[] = ['name' => $name, 'email' => $email];

                file_put_contents(
                    __DIR__ . '/../data/students.php',
                    '<?php return ' . var_export($studentdata, true) . ';'
                );

                header("Location: /student_project/");
                exit();
            }
        }

        include __DIR__ . '/../views/student_form.php';
    }
}
