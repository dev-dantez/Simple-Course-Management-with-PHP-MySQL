<?php
require_once 'functions.php';

$title = $description = "";
$edit_mode = false;
$edit_id = null;

// Handle add/edit form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    if (isset($_POST["edit_id"])) {
        // Edit mode
        $edit_id = intval($_POST["edit_id"]);
        updateCourse($edit_id, $title, $description);
        header("Location: index.php");
        exit;
    } else {
        // Add mode
        if (!empty($title) && !empty($description)) {
            addCourse($title, $description);
            header("Location: index.php");
            exit;
        }
    }
}

// Handle delete
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    deleteCourse($id);
    header("Location: index.php");
    exit;
}

// Handle edit
if (isset($_GET["edit"])) {
    $edit_id = intval($_GET["edit"]);
    $course = getCourse($edit_id);
    if ($course) {
        $title = $course["title"];
        $description = $course["description"];
        $edit_mode = true;
    }
}

$courses = getCourses();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Course Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f4f4f4; }
        form { margin-bottom: 20px; }
        .actions a { margin-right: 8px; }
        .form-row { margin-bottom: 12px; }
    </style>
</head>
<body>
    <h2><?php echo $edit_mode ? "Edit Course" : "Add a New Course"; ?></h2>
    <form method="post">
        <div class="form-row">
            <label>Title:</label><br>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>" style="width:50%;">
        </div>
        <div class="form-row">
            <label>Description:</label><br>
            <textarea name="description" required rows="3" style="width:50%;"><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <?php if ($edit_mode): ?>
            <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
            <button type="submit">Update Course</button>
            <a href="index.php">Cancel</a>
        <?php else: ?>
            <button type="submit">Add Course</button>
        <?php endif; ?>
    </form>

    <h2>All Courses</h2>
    <table>
        <tr>
            <th>ID</th><th>Title</th><th>Description</th><th>Actions</th>
        </tr>
        <?php if ($courses): foreach ($courses as $course): ?>
            <tr>
                <td><?php echo $course["id"]; ?></td>
                <td><?php echo htmlspecialchars($course["title"]); ?></td>
                <td><?php echo nl2br(htmlspecialchars($course["description"])); ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $course["id"]; ?>">Edit</a>
                    <a href="?delete=<?php echo $course["id"]; ?>" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="4">No courses found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>