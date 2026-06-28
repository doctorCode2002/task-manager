<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Upload;
use App\Models\Task;

class TaskController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function index(): void
    {
        $currentUser = Auth::user($this->db);
        $tasks       = Task::forUser((int) $currentUser['id'], $this->db);

        $this->view('tasks.index', [
            'title'       => 'My Tasks',
            'currentUser' => $currentUser,
            'tasks'       => $tasks,
        ]);
    }

    public function create(): void
    {
        $currentUser = Auth::user($this->db);
        $this->view('tasks.create', [
            'title'       => 'New Task',
            'currentUser' => $currentUser,
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $errors = $this->validate([
            'title'       => 'required|max:255',
            'description' => 'max:5000',
        ]);

        if ($errors) {
            $this->flashErrors($errors);
        }

        $currentUser = Auth::user($this->db);
        $task        = Task::createNew($this->db);
        $task->userId      = (int) $currentUser['id'];
        $task->title       = trim($_POST['title']);
        $task->description = trim($_POST['description'] ?? '') ?: null;

        if (!empty($_FILES['image']['name'])) {
            $taskDir = dirname(__DIR__, 2) . '/public/uploads/tasks';
            try {
                $task->imagePath = Upload::store($_FILES['image'], $taskDir, '/uploads/tasks/');
            } catch (\RuntimeException $e) {
                Session::flash('error', 'Image upload failed: ' . $e->getMessage());
                $this->redirect('tasks.create');
            }
        }

        $task->save();

        Session::flash('success', 'Task created.');
        $this->redirect('tasks');
    }

    public function edit(): void
    {
        $task        = $this->ownedTask();
        $currentUser = Auth::user($this->db);

        $this->view('tasks.edit', [
            'title'       => 'Edit Task',
            'currentUser' => $currentUser,
            'task'        => $task,
        ]);
    }

    public function update(): void
    {
        $this->verifyCsrf();

        $task   = $this->ownedTask();
        $errors = $this->validate([
            'title'       => 'required|max:255',
            'description' => 'max:5000',
        ]);

        if ($errors) {
            $this->flashErrors($errors);
        }

        $task->title       = trim($_POST['title']);
        $task->description = trim($_POST['description'] ?? '') ?: null;
        $task->status      = ($_POST['status'] ?? '') === 'completed' ? 'completed' : 'pending';

        $oldImagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $taskDir = dirname(__DIR__, 2) . '/public/uploads/tasks';
            try {
                $oldImagePath    = $task->imagePath;
                $task->imagePath = Upload::store($_FILES['image'], $taskDir, '/uploads/tasks/');
            } catch (\RuntimeException $e) {
                Session::flash('error', 'Image upload failed: ' . $e->getMessage());
                $this->redirect('tasks.edit', ['id' => $task->id]);
            }
        }

        $task->update();

        // Delete old image only after DB write succeeds
        if ($oldImagePath) {
            Upload::delete($oldImagePath, dirname(__DIR__, 2) . '/public');
        }

        Session::flash('success', 'Task updated.');
        $this->redirect('tasks');
    }

    public function delete(): void
    {
        $this->verifyCsrf();
        $task = $this->ownedTask();
        $task->delete();

        Session::flash('success', 'Task deleted.');
        $this->redirect('tasks');
    }

    public function toggle(): void
    {
        $this->verifyCsrf();
        $task = $this->ownedTask();
        $task->toggleStatus();

        Session::flash('success', 'Task status updated.');
        $this->redirect('tasks');
    }

    /** Fetch a task by ?id= and verify it belongs to the current user. */
    private function ownedTask(): Task
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $task = Task::find($id, $this->db);

        if ($task === null) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/404.php';
            exit;
        }

        if ($task->userId !== Auth::id()) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/403.php';
            exit;
        }

        return $task;
    }
}
