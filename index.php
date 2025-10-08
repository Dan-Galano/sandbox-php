<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - CRUD App</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <div class="container">
        <a href="about" class="btn btn-primary" style="text-decoration: none">About</a>

        <h1>Sandbox</h1>
        
        <!-- Form to add/edit tasks -->
        <div class="form-container">
            <h2 id="formTitle">Add New Task</h2>
            <form id="taskForm">
                <input type="hidden" id="taskId">
                <div class="form-group">
                    <label for="taskTitle">Task Title:</label>
                    <input type="text" id="taskTitle" required>
                </div>
                <div class="form-group">
                    <label for="taskDescription">Description:</label>
                    <textarea id="taskDescription" rows="3" required></textarea>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary" id="submi tBtn">Add Task</button>
                    <button type="button" class="btn btn-secondary" id="cancelBtn" style="display:none;">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Tasks list -->
        <div class="tasks-container">
            <h2>All Tasks</h2>
            <div id="tasksList"></div>
        </div>
    </div>

    <script src="task.js"></script>
</body>
</html>