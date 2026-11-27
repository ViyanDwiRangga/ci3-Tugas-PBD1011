<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Auth
 *
 * Menangani login dan logout mahasiswa menggunakan session CodeIgniter.
 */
class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('mahasiswa_model');
	}

	/**
	 * Halaman dan proses login.
	 */
	public function login()
	{
		// Sudah login? langsung ke dashboard.
		if ($this->session->userdata('logged_in'))
		{
			redirect('dashboard');
		}

		if ($this->input->method() === 'post')
		{
			$nim      = trim((string) $this->input->post('nim'));
			$password = (string) $this->input->post('password');

			$mhs = $this->mahasiswa_model->authenticate($nim, $password);

			if ($mhs === FALSE)
			{
				// Pesan sengaja umum agar tidak membocorkan NIM mana yang terdaftar.
				$this->session->set_flashdata('error', 'NIM atau password salah.');
				$this->session->set_flashdata('old_nim', $nim);
				redirect('login');
			}

			// Ganti session ID untuk mencegah session fixation.
			$this->session->sess_regenerate(TRUE);

			// Simpan HANYA data yang diperlukan. Password tidak disimpan.
			$this->session->set_userdata(array(
				'logged_in'  => TRUE,
				'nim'        => $mhs['nim'],
				'nama'       => $mhs['nama'],
				'prodi'      => $mhs['prodi'],
				'email'      => $mhs['email'],
				'status'     => $mhs['status'],
				'login_time' => time(),
			));

			$this->session->set_flashdata('success', 'Selamat datang, '.$mhs['nama'].'!');
			redirect('dashboard');
		}

		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$this->load->view('auth/login', array(
			'title'      => 'Login',
			'logged_out' => $this->input->get('status') === 'logout',
		));
	}

	/**
	 * Logout: hapus seluruh session lalu kembali ke halaman login.
	 */
	public function logout()
	{
		$this->session->sess_destroy();

		// Session lama sudah dihapus, jadi pesan dikirim lewat query string.
		redirect('login?status=logout');
	}
}
