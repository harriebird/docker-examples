<h2>Ongoing Tasks</h2>
<?php foreach($ongoing_tasks as $task):?>
<div class="card text-bg-primary mb-3">
    <div class="card-body">
        <?php echo $task["task"]; ?>
    </div>
    <div class="btn-group" role="group" aria-label="Basic example">
        <a href="index.php?action=finish-task&id=<?php echo $task["id"]; ?>" class="btn btn-primary">Finish Task</a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit-modal-<?php echo $task["id"]; ?>">Edit Task</button>
        <a href="index.php?action=delete-task&id=<?php echo $task["id"]; ?>" type="button" class="btn btn-danger">Delete Task</a>
    </div>
    <?php include "edittask-modal.php"; ?>
</div>
<?php endforeach; ?>
