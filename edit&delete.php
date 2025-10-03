<?php
session_start();
require_once 'Todo.php';

if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

if (isset($_POST['add'])) {
    $desc = $_POST['description'];
    $due = $_POST['dueDate'];
    $todo = new Todo($desc, $due);
    $todo->id = uniqid();
    $_SESSION['todos'][$todo->id] = $todo;
}

if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    if (isset($_SESSION['todos'][$id])) {
        $_SESSION['todos'][$id]->markAsCompleted();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($_SESSION['todos'][$id]);
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    if (isset($_SESSION['todos'][$id])) {
        $_SESSION['todos'][$id]->description = $_POST['description'];
        $_SESSION['todos'][$id]->dueDate = $_POST['dueDate'];
    }
}
?>
