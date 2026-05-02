<?php
require 'connection.php';

if (isset($_POST['submit'])) {

    $project_name = $_POST['project_name'];
    $user_id = $_POST['user_id'];
    $task_name = $_POST['task_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $priority = $_POST['priority'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    if (empty($project_name) || empty($task_name) || empty($start_date) || empty($end_date)) {
        echo "All required fields must be filled.";
        exit();
    }

    try {
        $connection->beginTransaction();

        $sql_project = "INSERT INTO projects (name, user_id) VALUES (:project_name, :user_id)";
        $query_p = $connection->prepare($sql_project);
        $query_p->execute([
            ':project_name' => $project_name,
            ':user_id'   => $user_id
        ]);

        $new_project_id = $connection->lastInsertId();
        
        $sql_task = "INSERT INTO tasks (name, description, start_date, end_date, priority, category, status, archived_flag, project_id)
                     VALUES (:name, :desc, :start, :end, :priority, :cat, :status, :archived, :project_id)";

        $query_t = $connection->prepare($sql_task);
        $query_t->execute([
            ':name'     => $task_name,
            ':desc'     => $description,
            ':start'    => $start_date,
            ':end'      => $end_date,
            ':priority' => $priority,
            ':cat'      => $category,
            ':status'   => $status,
            ':archived' => 0,
            ':project_id' => $new_project_id
        ]);

        $connection->commit();
        header("Location: user.php");
        exit();

    } catch (PDOException $err) {
        $connection->rollBack();
        echo "Error occurred: " . $err->getMessage();
    }
}