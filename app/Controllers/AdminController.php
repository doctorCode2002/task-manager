<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AdminController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function users(): void
    {
        echo 'stub';
    }

    public function deleteUser(): void
    {
        echo 'stub';
    }

    public function tasks(): void
    {
        echo 'stub';
    }

    public function editTask(): void
    {
        echo 'stub';
    }

    public function updateTask(): void
    {
        echo 'stub';
    }

    public function deleteTask(): void
    {
        echo 'stub';
    }
}
