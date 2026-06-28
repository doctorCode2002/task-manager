<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class TaskController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function index(): void
    {
        echo 'stub';
    }

    public function create(): void
    {
        echo 'stub';
    }

    public function store(): void
    {
        echo 'stub';
    }

    public function edit(): void
    {
        echo 'stub';
    }

    public function update(): void
    {
        echo 'stub';
    }

    public function delete(): void
    {
        echo 'stub';
    }

    public function toggle(): void
    {
        echo 'stub';
    }
}
