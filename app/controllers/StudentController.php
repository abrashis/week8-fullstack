<?php
namespace App\Controllers;

use App\Models\Student;
use Illuminate\View\Factory;

class StudentController
{
    private Student $student;
    private Factory $view;

    public function __construct(Student $student, Factory $view)
    {
        $this->student = $student;
        $this->view = $view;
    }

    public function index(): void
    {
        $students = $this->student->all();
        echo $this->view->make('students.index', compact('students'))->render();
    }

    public function create(): void
    {
        echo $this->view->make('students.create')->render();
    }

    public function store(array $data): void
    {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $course = trim($data['course'] ?? '');

        if ($name !== '' && $email !== '' && $course !== '') {
            $this->student->create($name, $email, $course);
        }
        header('Location: ?page=index');
    }

    public function edit(int $id): void
    {
        $student = $this->student->find($id);
        if (!$student) {
            header('Location: ?page=index');
            return;
        }
        echo $this->view->make('students.edit', compact('student'))->render();
    }

    public function update(int $id, array $data): void
    {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $course = trim($data['course'] ?? '');
        if ($name !== '' && $email !== '' && $course !== '') {
            $this->student->update($id, $name, $email, $course);
        }
        header('Location: ?page=index');
    }

    public function delete(int $id): void
    {
        $this->student->delete($id);
        header('Location: ?page=index');
    }
}
