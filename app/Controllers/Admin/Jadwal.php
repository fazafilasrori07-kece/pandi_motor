<?php

namespace App\Controllers\Admin;

use App\Models\ScheduleModel;

class Jadwal extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $scheduleModel = new ScheduleModel();
        $data['schedules'] = $scheduleModel->orderBy('tanggal', 'ASC')->orderBy('slot_jam', 'ASC')->findAll();
        $data['username']  = session()->get('username');

        return view('admin/jadwal', $data);
    }

    public function tambah()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $scheduleModel = new ScheduleModel();
        $scheduleModel->save([
            'tanggal'   => $this->request->getPost('tanggal'),
            'slot_jam'  => $this->request->getPost('slot_jam'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi'    => 0,
        ]);

        return redirect()->to(base_url('index.php/admin/jadwal'))->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $db = \Config\Database::connect();
        
        // Menghapus data booking yang merujuk ke jadwal ini terlebih dahulu
        $db->table('bookings')->where('schedule_id', $id)->delete();

        // Baru menghapus data jadwalnya
        $scheduleModel = new ScheduleModel();
        $scheduleModel->delete($id);

        return redirect()->to(base_url('index.php/admin/jadwal'))->with('success', 'Jadwal dan semua data booking terkait berhasil dihapus!');
    }
}