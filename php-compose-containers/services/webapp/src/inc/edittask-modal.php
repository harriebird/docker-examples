<div class="modal fade" id="edit-modal-<?php echo $task["id"]; ?>" tabindex="-1" aria-labelledby="edit-modal-<?php echo $task["id"]; ?>-title" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="edit-modal-<?php echo $task["id"]; ?>-title">Edit Task</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $task["id"]; ?>">
                    <div class="mb-3">
                        <label for="task" class="form-label">Task Name</label>
                        <textarea class="form-control" name="task" rows="3"><?php echo $task["task"]; ?></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" name="action" value="edit-task">Save Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
