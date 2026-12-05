<?php

class UserController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Default route jika mengakses /UserController
    public function index()
    {
        $this->loginMahasiswa();
    }

    // --- HALAMAN LOGIN PER ROLE (VIEW) ---

    public function loginAdmin()
    {
        $data['judul'] = 'Login Admin — SIPERTA';
        $this->view('auth/login_admin', $data);
    }

    public function loginDosen()
    {
        $data['judul'] = 'Login Dosen — SIPERTA';
        $this->view('auth/login_dosen', $data);
    }

    public function loginMahasiswa()
    {
        $data['judul'] = 'Login Mahasiswa — SIPERTA';
        $this->view('auth/login_mahasiswa', $data);
    }

    public function loginGuest()
    {
        $data['judul'] = 'Login Guest — SIPERTA';
        $this->view('auth/login_guest', $data);
    }

    // --- PROSES AUTENTIKASI ---

    public function prosesLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/UserController/loginMahasiswa');
            exit;
        }

        $role       = trim($_POST['role'] ?? '');
        $identifier = trim($_POST['identifier'] ?? ''); // Username / NIDN / NIM / Nama Tamu
        $password   = $_POST['password'] ?? '';

        $routeMap = [
            'admin'     => 'loginAdmin',
            'dosen'     => 'loginDosen',
            'mahasiswa' => 'loginMahasiswa',
            'guest'     => 'loginGuest',
        ];

        if (!array_key_exists($role, $routeMap)) {
            header('Location: ' . BASEURL . '/UserController/loginMahasiswa');
            exit;
        }

        $userModel = $this->model('User_model');
        $user = $userModel->autentikasi($identifier, $password, $role);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            // Redirect ke dashboard masing-masing peran
            header('Location: ' . BASEURL . '/DashboardController/' . $role);
            exit;
        }

        $_SESSION['error'] = 'Kredensial atau password tidak sesuai untuk peran ' . ucfirst($role) . '.';
        header('Location: ' . BASEURL . '/UserController/' . $routeMap[$role]);
        exit;
    }

    // --- LOGOUT ---

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/UserController/loginMahasiswa');
        exit;
    }
}