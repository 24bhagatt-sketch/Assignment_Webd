<hr>
<h2>Due Today</h2>
<ul>
<?php
$today = date('Y-m-d');
foreach ($_SESSION['todos'] as $todo):
    if ($todo->dueDate === $today): ?>
        <li>
            <?= htmlspecialchars($todo->description) ?> 
            (Due: <?= $todo->formatDueDate() ?>)
            <?= $todo->isCompleted ? "✅ Completed" : "<a href='?complete={$todo->id}'>Mark Completed</a>" ?>
        </li>
<?php endif; endforeach; ?>
</ul>
