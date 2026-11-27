<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Profil
 *
 * Menampilkan profil mahasiswa menggunakan komponen Card, Grid,
 * Form, dan Button Bootstrap.
 */
class Profil extends MY_Controller {

	public function index()
	{
		// Simulasi proses simpan profil (tanpa database).
		if ($this->input->method() === 'post')
		{
			$this->session->set_flashdata(
				'success',
				'Perubahan profil berhasil divalidasi. Mode demo: data belum disimpan ke database.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			// Data diambil dari session hasil login, bukan dari URL.
			'profil'      => array(
				'nim'      => $this->user['nim'],
				'nama'     => $this->user['nama'],
				'prodi'    => $this->user['prodi'],
				'email'    => $this->user['email'],
				'telepon'  => '0812-3456-7890',
				'angkatan' => substr($this->user['nim'], 0, 4),
				'semester' => 'Genap 2025/2026',
				'status'   => $this->user['status'],
				'alamat'   => 'Jl. Pendidikan No. 10, Kota Bandung',
			),
		);

		$this->render('profil/index', $data);
	}
}
