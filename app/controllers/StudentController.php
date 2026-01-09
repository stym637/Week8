<?php

use Illuminate\View\Factory as ViewFactory;

class StudentController
{
    private $student;
    private $view;

    public function __construct(Student $student, ViewFactory $view)
    {
        $this->student = $student;
        $this->view = $view;
    }

    public function index()
    {
        $students = $this->student->all();
        echo $this->view->make('students.index', compact('students'))->render();
    }

    public function create()
    {
        echo $this->view->make('students.create')->render();
    }

    public function store()
    {
        $this->student->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    public function edit($id)
    {
        $student = $this->student->find($id);
        echo $this->view->make('students.edit', compact('student'))->render();
    }

    public function update($id)
    {
        $this->student->update(
            $id,
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    public function delete($id)
    {
        $this->student->delete($id);
        header("Location: index.php");
    }
}
