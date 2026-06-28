<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Task;

class HomeController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function index(): void
    {
        $currentUser   = Auth::user($this->db);
        $recentPending = Task::recentPending((int) $currentUser['id'], $this->db);

        $this->view('home', [
            'title'         => 'Home',
            'currentUser'   => $currentUser,
            'recentPending' => $recentPending,
        ]);
    }
}
