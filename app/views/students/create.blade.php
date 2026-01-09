@extends('layouts.master')

@section('content')

<form method="POST" action="index.php?page=store">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit">Save</button>
</form>

@endsection
