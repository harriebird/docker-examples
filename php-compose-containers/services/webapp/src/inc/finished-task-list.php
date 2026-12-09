<h2>Finished Tasks</h2>
<?php foreach($finished_tasks as $task):?>
<div class="card text-bg-success mb-3">
    <div class="card-body">
        <?php echo $task["task"]; ?>
    </div>
    <div class="btn-group" role="group" aria-label="Basic example">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit-modal-<?php echo $task["id"]; ?>">Edit Task</button>
        <a href="index.php?action=delete-task&id=<?php echo $task["id"]; ?>"  type="button" class="btn btn-danger">Delete Task</a>
    </div>
    <?php include "edittask-modal.php"; ?>
</div>
<?php endforeach; ?>
