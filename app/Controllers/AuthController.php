<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AuthController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function showLogin(): void
    {
        echo 'stub';
    }

    public function login(): void
    {
        echo 'stub';
    }

    public function showRegister(): void
    {
        echo 'stub';
    }

    public function register(): void
    {
        echo 'stub';
    }

    public function logout(): void
    {
        echo 'stub';
    }
}
