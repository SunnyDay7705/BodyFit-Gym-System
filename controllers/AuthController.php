<?php
/**
 * Auth Controller - Login / Logout / Register
 */

class AuthController extends Controller
{
    private AdminModel $adminModel;
    private MemberModel $memberModel;

    public function __construct()
    {
        $this->adminModel  = new AdminModel();
        $this->memberModel = new MemberModel();
    }
public function login(): void
{
    if (isLoggedIn()) {
        $this->redirect(isAdmin() ? 'admin/dashboard' : 'member/dashboard');
    }

    $error = null;

    if ($this->isPost()) {
        $email    = $this->post('email');
        $password = $this->post('password');

        // Check admin first
        $user = $this->adminModel->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user']    = $user;
            $_SESSION['user_id'] = $user['admin_id'];
            $_SESSION['role']    = ROLE_ADMIN;
            $this->redirect('admin/dashboard');
            return;
        }

        // Then check member
        $user = $this->memberModel->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user']    = $user;
            $_SESSION['user_id'] = $user['member_id'];
            $_SESSION['role']    = ROLE_MEMBER;
            // First login (account created by the admin) → must set a new password first
            $this->redirect(!empty($user['must_change_password']) ? 'auth/changePassword' : 'member/dashboard');
            return;
        }

        // Neither matched
        $error = "Invalid email or password.";
    }

    $this->view('auth/login', ['error' => $error, 'title' => 'Login']);
}

  



    public function register(): void
    {
        if (isLoggedIn()) {
            $this->redirect(isAdmin() ? 'admin/dashboard' : 'member/dashboard');
        }

        $error   = null;
        $success = null;

        if ($this->isPost()) {
            $fullName        = $this->post('full_name');
            $email           = $this->post('email');
            $password        = $this->post('password');
            $confirmPassword = $this->post('confirm_password');

            if (empty($fullName) || empty($email) || empty($password)) {
                $error = "All fields are required.";
            } elseif ($password !== $confirmPassword) {
                $error = "Passwords do not match.";
            } elseif ($this->memberModel->getByEmail($email)) {
                $error = "Email already exists.";
            } else {
                $this->memberModel->create([
                    'full_name' => $fullName,
                    'email'     => $email,
                    'password'  => $password,
                    'status'    => STATUS_ACTIVE,
                ]);
                $success = "Registration successful! You may now log in.";
            }
        }

        $this->view('auth/register', ['error' => $error, 'success' => $success, 'title' => 'Register']);
    }

    public function changePassword(): void
    {
        if (!isLoggedIn()) {
            $this->redirect('auth/login');
        }
        // Only members flagged for a first-login change belong on this page
        if (!isMember() || empty($_SESSION['user']['must_change_password'])) {
            $this->redirect(isAdmin() ? 'admin/dashboard' : 'member/dashboard');
        }

        $memberId = currentUserId();
        $member   = $this->memberModel->getById($memberId);
        $error    = null;

        if ($this->isPost()) {
            $new     = (string)$this->post('new_password', '');
            $confirm = (string)$this->post('confirm_password', '');

            if (strlen($new) < 8) {
                $error = "Your new password must be at least 8 characters.";
            } elseif ($new !== $confirm) {
                $error = "Passwords do not match.";
            } elseif ($member && password_verify($new, $member['password'])) {
                $error = "Your new password must be different from your temporary password.";
            } else {
                $this->memberModel->updatePassword($memberId, $new);   // also clears the first-login flag
                $_SESSION['user'] = $this->memberModel->getById($memberId);
                $this->setFlash('success', 'Password updated! Welcome to BodyFit Gym.');
                $this->redirect('member/dashboard');
            }
        }

        $this->view('auth/change_password', [
            'title'      => 'Change Password',
            'error'      => $error,
            'authLayout' => true,
        ]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('auth/login');
    }
}