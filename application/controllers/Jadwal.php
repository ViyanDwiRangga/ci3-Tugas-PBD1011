<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Jadwal
 *
 * Halaman akademik. Pengecekan login dilakukan oleh MY_Controller
 * di constructor (parent::__construct()). Tanpa pengecekan itu,
 * halaman ini bisa dibuka siapa saja lewat URL langsung.
 */
class Jadwal extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('akademik_model');
	}

	public function index()
	{
		$this->render('akademik/jadwal', array(
			'title'       => 'Jadwal Kuliah',
			'active_menu' => 'jadwal',
			'rows'        => $this->akademik_model->get_jadwal($this->user['nim']),
		));
	}
}
