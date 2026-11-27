<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Akademik_model
 *
 * Data dummy KRS, nilai, dan jadwal. Data diambil berdasarkan NIM
 * yang tersimpan di session (bukan dari URL).
 */
class Akademik_model extends CI_Model {

	private function matkul()
	{
		return array(
			array('kode' => 'IF301', 'nama' => 'Pemrograman Basis Data',   'sks' => 3, 'nilai' => 'A',  'hari' => 'Senin',  'jam' => '08:00 - 10:30', 'ruang' => 'Lab 1'),
			array('kode' => 'IF302', 'nama' => 'Pemrograman Web',          'sks' => 3, 'nilai' => 'A-', 'hari' => 'Selasa', 'jam' => '10:30 - 13:00', 'ruang' => 'Lab 2'),
			array('kode' => 'IF303', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'nilai' => 'B+', 'hari' => 'Rabu',   'jam' => '08:00 - 10:30', 'ruang' => 'R. 204'),
			array('kode' => 'IF304', 'nama' => 'Jaringan Komputer',        'sks' => 3, 'nilai' => 'B',  'hari' => 'Kamis',  'jam' => '13:00 - 15:30', 'ruang' => 'R. 305'),
			array('kode' => 'IF305', 'nama' => 'Sistem Operasi',           'sks' => 2, 'nilai' => 'A',  'hari' => 'Jumat',  'jam' => '08:00 - 09:40', 'ruang' => 'R. 102'),
		);
	}

	public function get_krs($nim)
	{
		return $this->matkul();
	}

	public function get_nilai($nim)
	{
		$bobot = array('A' => 4.0, 'A-' => 3.7, 'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7, 'C' => 2.0);
		$rows  = $this->matkul();

		foreach ($rows as &$r)
		{
			$r['bobot'] = isset($bobot[$r['nilai']]) ? $bobot[$r['nilai']] : 0;
		}

		return $rows;
	}

	public function get_jadwal($nim)
	{
		return $this->matkul();
	}
}
