<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Upload;
use App\Models\Task;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    // -------------------------------------------------------------------------
    // Users
    // -------------------------------------------------------------------------

    public function users(): void
    {
        $currentUser = Auth::user($this->db);
        $users       = User::all($this->db);

        $this->view('admin.users', [
            'title'       => 'Admin — Users',
            'currentUser' => $currentUser,
            'users'       => $users,
        ]);
    }

    public function deleteUser(): void
    {
        $this->verifyCsrf();

        $id = (int) ($_GET['id'] ?? 0);

        // Prevent admin from deleting themselves
        if ($id === Auth::id()) {
            Session::flash('error', 'You cannot delete your own account.');
            $this->redirect('admin.users');
        }

        $user = User::find($id, $this->db);
        if ($user === null) {
            Session::flash('error', 'User not found.');
            $this->redirect('admin.users');
        }

        $user->delete();  // tasks cascade via FK

        Session::flash('success', 'User deleted.');
        $this->redirect('admin.users');
    }

    // -------------------------------------------------------------------------
    // Tasks
    // -------------------------------------------------------------------------

    public function tasks(): void
    {
        $currentUser = Auth::user($this->db);
        $tasks       = Task::all($this->db);

        $this->view('admin.tasks', [
            'title'       => 'Admin — Tasks',
            'currentUser' => $currentUser,
            'tasks'       => $tasks,
        ]);
    }

    public function editTask(): void
    {
        $task        = $this->getTask();
        $currentUser = Auth::user($this->db);

        $this->view('admin.task-edit', [
            'title'       => 'Admin — Edit Task',
            'currentUser' => $currentUser,
            'task'        => $task,
        ]);
    }

    public function updateTask(): void
    {
        $this->verifyCsrf();

        $task   = $this->getTask();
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

        if (!empty($_FILES['image']['name'])) {
            $taskDir = dirname(__DIR__, 2) . '/public/uploads/tasks';
            try {
                $oldPath         = $task->imagePath;
                $task->imagePath = Upload::store($_FILES['image'], $taskDir, '/uploads/tasks/');
                if ($oldPath) {
                    Upload::delete($oldPath, dirname(__DIR__, 2) . '/public');
                }
            } catch (\RuntimeException $e) {
                Session::flash('error', 'Image upload failed: ' . $e->getMessage());
                $this->redirect('admin.tasks.edit', ['id' => $task->id]);
            }
        }

        $task->update();

        Session::flash('success', 'Task updated.');
        $this->redirect('admin.tasks');
    }

    public function deleteTask(): void
    {
        $this->verifyCsrf();
        $task = $this->getTask();
        $task->delete();

        Session::flash('success', 'Task deleted.');
        $this->redirect('admin.tasks');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function getTask(): Task
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $task = Task::find($id, $this->db);

        if ($task === null) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/404.php';
            exit;
        }

        return $task;
    }
}
