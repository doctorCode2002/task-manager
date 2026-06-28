<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ProfileController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function show(): void
    {
        echo 'stub';
    }

    public function update(): void
    {
        echo 'stub';
    }
}
