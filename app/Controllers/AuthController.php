<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public function showLogin(): void
    {
        $this->view('auth.login');
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (Auth::attempt($email, $password, $this->db)) {
            Session::flash('success', 'Welcome back!');
            $this->redirect('home');
        }

        Session::flash('error', 'Invalid email or password.');
        Session::flash('old', ['email' => $email]);
        $this->redirect('auth.login');
    }

    public function showRegister(): void
    {
        $this->view('auth.register');
    }

    public function register(): void
    {
        $this->verifyCsrf();

        $errors = $this->validate([
            'first_name' => 'required|max:100',
            'last_name'  => 'required|max:100',
            'email'      => 'required|email|max:255',
            'password'   => 'required|min:8|confirmed',
        ]);

        if ($errors) {
            $this->flashErrors($errors);
        }

        if (User::findByEmail(trim($_POST['email'] ?? ''), $this->db) !== null) {
            $this->flashErrors(['email' => 'This email is already registered.']);
        }

        $user            = User::createNew($this->db);
        $user->firstName = trim($_POST['first_name']);
        $user->lastName  = trim($_POST['last_name']);
        $user->email     = trim($_POST['email']);
        $user->password  = $_POST['password'];  // save() will hash it
        $user->save();

        // Re-fetch the full row so Auth gets all columns (including timestamps)
        $row = $this->db->fetch('SELECT * FROM users WHERE id = ?', [$user->id]);
        Auth::login($row);

        Session::flash('success', 'Account created. Welcome!');
        $this->redirect('home');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        Session::flash('success', 'You have been signed out.');
        $this->redirect('auth.login');
    }
}
