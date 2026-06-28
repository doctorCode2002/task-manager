<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class HomeController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function index(): void
    {
        echo 'Home stub';
    }
}
