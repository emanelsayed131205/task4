<?php
require 'connection.php'; 

$user_id = 1; 

$query = "SELECT * FROM projects LEFT JOIN tasks ON projects.project_id = tasks.project_id WHERE projects.user_id = ?";

try {
    $stmt = $connection->prepare($query);
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll();

    echo "Projects Report for User ID: " . $user_id ;

   while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        $projectName = $row['name']; 
        $taskName = !empty($row['description']) ? $row['description'] : "No Task Found"; 

        echo "Project: " . $projectName . " | Task: " . $taskName ;
    }

} catch (PDOException $err) {
    echo "Error: " . $err->getMessage();
}
?>