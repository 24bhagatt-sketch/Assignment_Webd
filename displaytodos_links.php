<h1>Todo List</h1>

<!-- Add New Todo -->
<form method="POST">
    <input type="text" name="description" placeholder="Description" required>
    <input type="date" name="dueDate" required>
    <button type="submit" name="add">Add Todo</button>
</form>

<hr>

<h2>All Todos</h2>
<ul>
<?php foreach ($_SESSION['todos'] as $todo): ?>
    <li>
        <?= htmlspecialchars($todo->description) ?> 
        (Due: <?= $todo->formatDueDate() ?>)
        <?php if ($todo->isCompleted): ?>
            ✅ Completed
        <?php else: ?>
            <a href="?complete=<?= $todo->id ?>">Mark Completed</a>
        <?php endif; ?>
        | <a href="?editForm=<?= $todo->id ?>">Edit</a>
        | <a href="?delete=<?= $todo->id ?>" onclick="return confirm('Delete this todo?')">Delete</a>
    </li>
<?php endforeach; ?>
</ul>

<!-- Edit Form -->
<?php if (isset($_GET['editForm']) && isset($_SESSION['todos'][$_GET['editForm']])): 
    $editTodo = $_SESSION['todos'][$_GET['editForm']];
?>
    <h2>Edit Todo</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editTodo->id ?>">
        <input type="text" name="description" value="<?= htmlspecialchars($editTodo->description) ?>" required>
        <input type="date" name="dueDate" value="<?= $editTodo->dueDate ?>" required>
        <button type="submit" name="edit">Update</button>
    </form>
<?php endif; ?>
