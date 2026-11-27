<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Krs
 *
 * Halaman akademik. Pengecekan login dilakukan oleh MY_Controller
 * di constructor (parent::__construct()). Tanpa pengecekan itu,
 * halaman ini bisa dibuka siapa saja lewat URL langsung.
 */
class Krs extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('akademik_model');
	}

	public function index()
	{
		$this->render('akademik/krs', array(
			'title'       => 'KRS',
			'active_menu' => 'krs',
			'rows'        => $this->akademik_model->get_krs($this->user['nim']),
		));
	}
}
