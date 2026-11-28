<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Libraries\PasswordPolicy;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $users = $this->userModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('users/index', [
            'users' => $users,
        ]);
    }

    public function create()
    {
        $validation = service('validation');

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|alpha_numeric_punct|is_unique[users.username]',
            'email'    => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'role'     => 'required|in_list[superadmin,admin,editor,viewer]',
        ];

        $rules['password'] = PasswordPolicy::rules()['rules'];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
            'status'   => 'active',
        ]);

        return redirect()->to('/users')
            ->with('success', 'User account created successfully.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User not found.');
        }

        return view('users/edit', [
            'user' => $user,
        ]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User not found.');
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[100]|alpha_numeric_punct|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|max_length[255]|is_unique[users.email,id,{$id}]",
            'role'     => 'required|in_list[superadmin,admin,editor,viewer]',
            'status'   => 'required|in_list[active,deactivated]',
        ];

        $password = $this->request->getPost('password');

        if ($password !== '') {
            $rules['password'] = PasswordPolicy::rules()['rules'];
            $rules['password'] = array_values(array_diff($rules['password'], ['required']));
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'role'     => $this->request->getPost('role'),
            'status'   => $this->request->getPost('status'),
        ];

        if ($password !== '') {
            $data['password'] = $password;
        }

        $this->userModel->skipValidation(true)->update($id, $data);

        return redirect()->to('/users')
            ->with('success', 'User account updated successfully.');
    }
}
