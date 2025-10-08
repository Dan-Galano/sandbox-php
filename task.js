const taskForm = document.getElementById('taskForm');
const taskTitle = document.getElementById('taskTitle');
const taskDescription = document.getElementById('taskDescription');
const taskId = document.getElementById('taskId');
const tasksList = document.getElementById('tasksList');
const submitBtn = document.getElementById('submitBtn');
const cancelBtn = document.getElementById('cancelBtn');
const formTitle = document.getElementById('formTitle');

// API endpoint
const API_URL = 'api.task.php';

// load tasks on page load
document.addEventListener('DOMContentLoaded', loadTasks);

taskForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const task = {
        title: taskTitle.value,
        description: taskDescription.value
    };
    
    if (taskId.value) {
        // Update existing task
        task.id = taskId.value;
        await updateTask(task);
    } else {
        // Create new task
        await createTask(task);
    }
    
    resetForm();
    loadTasks();
});

cancelBtn.addEventListener('click', resetForm);

async function createTask(task) {
    try {
        const response = await fetch(API_URL, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'create',
                ...task
            })
        });
        
        const data = await response.json();
        console.log('test');
        
        
        if (data.success) {
            // alert('Task added successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to add task');
    }
}

async function loadTasks() {
    try {
        const response = await fetch(`${API_URL}?action=read`);
        const data = await response.json();
        
        if (data.success) {
            displayTasks(data.tasks);
        } else {
            console.error('Error loading tasks:', data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        tasksList.innerHTML = '<div class="empty-state">Failed to load tasks</div>';
    }
}

async function updateTask(task) {
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'update',
                ...task
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Task updated successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to update task');
    }
}

async function deleteTask(id) {
    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }
    
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'delete',
                id: id
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Task deleted successfully!');
            loadTasks();
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to delete task');
    }
}

function displayTasks(tasks) {
    if (tasks.length === 0) {
        tasksList.innerHTML = '<div class="empty-state">No tasks yet. Add your first task above!</div>';
        return;
    }
    
    tasksList.innerHTML = tasks.map(task => `
        <div class="task-item">
            <div class="task-header">
                <div class="task-title">${escapeHtml(task.title)}</div>
                <div class="task-actions">
                    <button class="btn btn-edit" onclick="editTask(${task.id}, '${escapeHtml(task.title)}', '${escapeHtml(task.description)}')">Edit</button>
                    <button class="btn btn-delete" onclick="deleteTask(${task.id})">Delete</button>
                </div>
            </div>
            <div class="task-description">${escapeHtml(task.description)}</div>
        </div>
    `).join('');
}

function editTask(id, title, description) {
    taskId.value = id;
    taskTitle.value = unescapeHtml(title);
    taskDescription.value = unescapeHtml(description);
    submitBtn.textContent = 'Update Task';
    cancelBtn.style.display = 'inline-block';
    formTitle.textContent = 'Edit Task';
    
    // scroll to form
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    taskForm.reset();
    taskId.value = '';
    submitBtn.textContent = 'Add Task';
    cancelBtn.style.display = 'none';
    formTitle.textContent = 'Add New Task';
}

// escape html to prevent xss
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// unescape html
function unescapeHtml(text) {
    const div = document.createElement('div');
    div.innerHTML = text;
    return div.textContent;
}