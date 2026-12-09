<?php
require "inc/database.php";

if(isset($_POST["action"])) {
    if($_POST["action"] == "add-task") {
        add_task(htmlentities(($_POST["task"])));
    }
    elseif($_POST["action"] == "edit-task" && isset($_POST["id"])) {
        edit_task($_POST["id"], htmlentities($_POST["task"]));
    }
}

if(isset($_GET["action"]) && isset($_GET["id"])) {
    if($_GET["action"] == "do-task") {
        do_task(htmlentities($_GET["id"]));
    }
    if($_GET["action"] == "finish-task") {
        finish_task(htmlentities($_GET["id"]));
    }
    elseif($_GET["action"] == "delete-task") {
        delete_task(htmlentities($_GET["id"]));
    }
}

$unstarted_tasks = get_unstarted_tasks();
$ongoing_tasks = get_ongoing_tasks();
$finished_tasks = get_finished_tasks();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Todo App</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<body>
    <?php include "inc/top-nav.php"; ?>
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-md-4 mt-3">
                <?php include "inc/new-task-list.php"; ?>
            </div>
            <div class="col-md-4 mt-3">
                <?php include "inc/ongoing-task-list.php"; ?>
            </div>
            <div class="col-md-4 mt-3">
                <?php include "inc/finished-task-list.php"; ?>
            </div>
        </div>
    </div>
    <?php include "inc/addtask-modal.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
        integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</html>
