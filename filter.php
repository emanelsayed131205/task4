<?php
require 'connection.php';

$user_id = 1;
$priority = 'High';

$query = "SELECT tasks.* FROM tasks JOIN projects ON tasks.project_id = projects.project_id  WHERE projects.user_id = ? AND tasks.priority = ? AND tasks.archived_flag = 0";

try {
    $stmt = $connection->prepare($query);
    $stmt->execute([$user_id, $priority]);
    $tasks = $stmt->fetchAll();

    echo "Non-Archived Tasks with $priority Priority for User ID: " . $user_id ;

    foreach ($tasks as $task) {
        echo "Task Name: " . $task['name'] . " - Status: " . $task['status'] . "<br>";
    }

} catch (PDOException $err) {
    echo "Error: " . $err->getMessage();
}
?>