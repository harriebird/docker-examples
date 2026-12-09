<?php
require "config.php";

function connect_db() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT;
    return mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
}

function add_task($task) {
    $query = "INSERT INTO tasks(task) VALUES('$task')";
    return mysqli_query(connect_db(), $query);
}

function get_finished_tasks() {
    $query = "SELECT * FROM tasks WHERE datetime_start IS NOT NULL AND datetime_end IS NOT NULL ORDER BY datetime_added";
    return mysqli_query(connect_db(), $query);
}

function get_ongoing_tasks() {
    $query = "SELECT * FROM tasks WHERE datetime_start IS NOT NULL AND datetime_end IS NULL ORDER BY datetime_added DESC";
    return mysqli_query(connect_db(), $query);
}

function get_unstarted_tasks() {
    $query = "SELECT * FROM tasks WHERE datetime_start IS NULL AND datetime_end IS NULL ORDER BY datetime_added";
    return mysqli_query(connect_db(), $query);
}

function delete_task($id) {
    $query = "DELETE FROM tasks WHERE id=$id";
    return mysqli_query(connect_db(), $query);
}

function edit_task($id, $new_task) {
    $query = "UPDATE tasks SET task='$new_task' WHERE id=$id";
    return mysqli_query(connect_db(), $query);
}

function do_task($id) {
    $query = "UPDATE tasks SET datetime_start=NOW() WHERE id=$id";
    return mysqli_query(connect_db(), $query);
}

function finish_task($id) {
    $query = "UPDATE tasks SET datetime_end=NOW() WHERE id=$id";
    return mysqli_query(connect_db(), $query);
}
