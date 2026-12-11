<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->has('userId')) {
            return redirect()->to(site_url('/'));
        }

        if ((new UserModel())->countAllResults() === 0) {
            return redirect()->to(site_url('setup'));
        }

        return view('auth/login', [
            'pageTitle' => 'Masuk',
            'error'     => session()->getFlashdata('error'),
        ]);
    }

    public function authenticate(): RedirectResponse
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $users = new UserModel();
        $user = $users->where('email', $email)->where('is_active', 1)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url('login'))->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'userId'    => $user['id'],
            'userName'  => $user['name'],
            'userEmail' => $user['email'],
            'userRole'  => $user['role'],
        ]);

        return redirect()->to(site_url('/'));
    }

    public function setup(): string|RedirectResponse
    {
        if ((new UserModel())->countAllResults() > 0) {
            return redirect()->to(site_url('login'));
        }

        return view('auth/setup', [
            'pageTitle' => 'Setup Admin',
            'errors'    => [],
        ]);
    }

    public function createFirstAdmin(): ResponseInterface|RedirectResponse
    {
        $users = new UserModel();

        if ($users->countAllResults() > 0) {
            return redirect()->to(site_url('login'));
        }

        $data = [
            'name'                  => trim((string) $this->request->getPost('name')),
            'email'                 => strtolower(trim((string) $this->request->getPost('email'))),
            'password'              => (string) $this->request->getPost('password'),
            'password_confirmation' => (string) $this->request->getPost('password_confirmation'),
        ];

        if (! $this->validateData($data, [
            'name'                  => 'required|min_length[2]|max_length[120]',
            'email'                 => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'password'              => 'required|min_length[8]|max_length[72]',
            'password_confirmation' => 'required|matches[password]',
        ])) {
            return $this->response
                ->setStatusCode(422)
                ->setBody(view('auth/setup', [
                    'pageTitle' => 'Setup Admin',
                    'errors'    => $this->validator->getErrors(),
                ]));
        }

        if ($users->countAllResults() > 0) {
            return redirect()->to(site_url('login'));
        }

        $userId = $users->insert([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => 'admin',
            'is_active'     => 1,
        ], true);

        if ($userId === false) {
            log_message('error', 'Initial admin account could not be created.');

            return $this->response
                ->setStatusCode(500)
                ->setBody(view('auth/setup', [
                    'pageTitle' => 'Setup Admin',
                    'errors'    => ['account' => 'Akun admin gagal dibuat. Periksa koneksi database lalu coba lagi.'],
                ]));
        }

        session()->regenerate(true);
        session()->set([
            'userId'    => $userId,
            'userName'  => $data['name'],
            'userEmail' => $data['email'],
            'userRole'  => 'admin',
        ]);

        return redirect()->to(site_url('/'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }

    public function accounts(): string
    {
        return view('pages/accounts', [
            'activePage'      => 'accounts',
            'pageTitle'       => 'Akun Pengguna',
            'pageDescription' => 'Kelola akun administrator dan teknisi.',
            'users'           => (new UserModel())->orderBy('id', 'DESC')->findAll(),
            'errors'          => session()->getFlashdata('errors') ?? [],
            'message'         => session()->getFlashdata('message'),
        ]);
    }

    public function createAccount(): RedirectResponse
    {
        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
            'role'     => (string) $this->request->getPost('role'),
        ];

        if (! $this->validateData($data, [
            'name'     => 'required|min_length[2]|max_length[120]',
            'email'    => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[admin,technician]',
        ])) {
            return redirect()->to(site_url('accounts'))->with('errors', $this->validator->getErrors());
        }

        $userId = (new UserModel())->insert([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => $data['role'],
            'is_active'     => 1,
        ], true);

        if ($userId === false) {
            log_message('error', 'User account could not be created.');

            return redirect()->to(site_url('accounts'))->with('errors', [
                'account' => 'Akun gagal dibuat. Periksa database lalu coba lagi.',
            ]);
        }

        return redirect()->to(site_url('accounts'))->with('message', 'Akun berhasil dibuat.');
    }
}
