<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Nilai
 *
 * Halaman akademik. Pengecekan login dilakukan oleh MY_Controller
 * di constructor (parent::__construct()). Tanpa pengecekan itu,
 * halaman ini bisa dibuka siapa saja lewat URL langsung.
 */
class Nilai extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('akademik_model');
	}

	public function index()
	{
		$this->render('akademik/nilai', array(
			'title'       => 'Nilai',
			'active_menu' => 'nilai',
			'rows'        => $this->akademik_model->get_nilai($this->user['nim']),
		));
	}
}
