<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Upload;
use App\Models\User;

class ProfileController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function show(): void
    {
        $currentUser = Auth::user($this->db);
        $user        = User::find((int) $currentUser['id'], $this->db);

        $this->view('profile.edit', [
            'title'       => 'My Profile',
            'currentUser' => $currentUser,
            'user'        => $user,
        ]);
    }

    public function update(): void
    {
        $this->verifyCsrf();

        $currentUser = Auth::user($this->db);
        $user        = User::find((int) $currentUser['id'], $this->db);

        $errors = $this->validate([
            'first_name' => 'required|max:100',
            'last_name'  => 'required|max:100',
            'email'      => 'required|email|max:255',
        ]);

        // Email uniqueness check (allow same email for current user)
        $emailOwner = User::findByEmail(trim($_POST['email'] ?? ''), $this->db);
        if ($emailOwner !== null && $emailOwner->id !== $user->id) {
            $errors['email'] = 'This email is already in use.';
        }

        if ($errors) {
            $this->flashErrors($errors);
        }

        $user->firstName = trim($_POST['first_name']);
        $user->lastName  = trim($_POST['last_name']);
        $user->email     = trim($_POST['email']);

        $oldAvatarPath = null;
        if (!empty($_FILES['avatar']['name'])) {
            $avatarDir = dirname(__DIR__, 2) . '/public/uploads/avatars';
            try {
                $oldAvatarPath    = $user->avatarPath;
                $user->avatarPath = Upload::store($_FILES['avatar'], $avatarDir, '/uploads/avatars/');
            } catch (\RuntimeException $e) {
                Session::flash('error', 'Avatar upload failed: ' . $e->getMessage());
                $this->redirect('profile');
            }
        }

        $user->update();

        // Delete old avatar only after DB write succeeds
        if ($oldAvatarPath) {
            Upload::delete($oldAvatarPath, dirname(__DIR__, 2) . '/public');
        }

        // Refresh session cache so nav reflects the updated name/email
        Auth::login($this->db->fetch('SELECT * FROM users WHERE id = ?', [$user->id]));

        Session::flash('success', 'Profile updated.');
        $this->redirect('profile');
    }
}
