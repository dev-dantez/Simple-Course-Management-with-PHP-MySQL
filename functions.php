<?php
require_once 'config.php';

// Add a new course
function addCourse($title, $description) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO courses (title, description) VALUES (?, ?)");
    return $stmt->execute([$title, $description]);
}

// Get all courses
function getCourses() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get a course by ID
function getCourse($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update a course
function updateCourse($id, $title, $description) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ? WHERE id = ?");
    return $stmt->execute([$title, $description, $id]);
}

// Delete a course
function deleteCourse($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    return $stmt->execute([$id]);
}
?>