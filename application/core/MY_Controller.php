<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 *
 * Controller dasar untuk seluruh halaman yang butuh login.
 * Pengecekan session dilakukan di constructor, sehingga setiap
 * controller turunan (Dashboard, Mahasiswa, Profil, Krs, Nilai,
 * Jadwal) otomatis terlindungi tanpa menulis ulang kodenya.
 */
class MY_Controller extends CI_Controller {

	/** @var array Data mahasiswa yang sedang login (dari session). */
	protected $user = array();

	public function __construct()
	{
		parent::__construct();

		if ( ! $this->session->userdata('logged_in'))
		{
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('login');
		}

		$this->user = array(
			'nim'    => $this->session->userdata('nim'),
			'nama'   => $this->session->userdata('nama'),
			'prodi'  => $this->session->userdata('prodi'),
			'email'  => $this->session->userdata('email'),
			'status' => $this->session->userdata('status'),
		);

		// Cegah browser menyimpan cache halaman terproteksi,
		// agar tombol Back setelah logout tidak menampilkan isi dashboard.
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$this->output->set_header('Pragma: no-cache');
	}

	/**
	 * Merender halaman lengkap (header, navbar, sidebar, isi, footer, scripts).
	 *
	 * @param string $view Nama view isi halaman.
	 * @param array  $data Data untuk view.
	 */
	protected function render($view, $data = array())
	{
		$data['user'] = $this->user;

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}
