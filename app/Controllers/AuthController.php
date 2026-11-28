<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Libraries\PasswordPolicy;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
            ->where('username', $username)
            ->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid username or password.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()
                ->with('error', 'Your account is inactive. Please contact your administrator.');
        }

        session()->regenerate();

        session()->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
            'logged_in' => true,
        ]);

        $userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'You have been logged out successfully.');
    }

    public function changePassword()
    {
        return view('auth/change_password');
    }

    public function updatePassword()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');

        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login');
        }

        $currentPassword = $this->request->getPost('current_password');

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'current_password' => 'Your current password is incorrect.'
                ]);
        }

        $rules = [
            'new_password' => PasswordPolicy::rules()['rules'],
            'confirm_password' => [
                'rules' => 'required|matches[new_password]',
                'errors' => [
                    'required' => 'Please confirm your new password.',
                    'matches' => 'The password confirmation does not match.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $newPassword = $this->request->getPost('new_password');

        $userModel->skipValidation(true)->update($userId, [
            'password' => $newPassword,
        ]);

        return redirect()->to('/')
            ->with('success', 'Your password has been changed successfully.');
    }
}
