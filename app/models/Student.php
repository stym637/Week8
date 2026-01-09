<?php

class Student
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM students");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $course)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $course]);
    }

    public function update($id, $name, $email, $course)
    {
        $stmt = $this->db->prepare(
            "UPDATE students SET name=?, email=?, course=? WHERE id=?"
        );
        $stmt->execute([$name, $email, $course, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id=?");
        $stmt->execute([$id]);
    }
}
