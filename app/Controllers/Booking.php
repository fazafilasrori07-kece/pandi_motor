<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\ScheduleModel;

class Booking extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/login'));
        }

        $serviceModel  = new ServiceModel();
        $scheduleModel = new ScheduleModel();

        $data['services']  = $serviceModel->findAll();
        $data['schedules'] = $scheduleModel->where('terisi <', 3)->findAll();
        $data['nama']      = session()->get('nama');

        return view('user/booking', $data);
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/login'));
        }

        $bookingModel = new BookingModel();

        // service_id datang sebagai array karena form memakai checkbox name="service_id[]"
        // (mendukung booking lebih dari satu jenis servis sekaligus)
        $serviceIds = $this->request->getPost('service_id');

        if (empty($serviceIds) || !is_array($serviceIds)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Silakan pilih minimal satu jenis servis.');
        }

        $scheduleId = $this->request->getPost('schedule_id');
        $platNomor  = $this->request->getPost('plat_nomor');
        $merekMotor = $this->request->getPost('merek_motor');
        $keluhan    = $this->request->getPost('keluhan');
        $varianOli  = $this->request->getPost('varian_oli_pilihan');
        $userId     = session()->get('user_id');

        foreach ($serviceIds as $serviceId) {
            $bookingModel->save([
                'user_id'             => $userId,
                'service_id'          => $serviceId,
                'schedule_id'         => $scheduleId,
                'plat_nomor'          => $platNomor,
                'merek_motor'         => $merekMotor,
                'keluhan'             => $keluhan,
                'varian_oli_pilihan'  => $varianOli,
                'status'              => 'Menunggu',
            ]);
        }

        return redirect()->to(base_url('index.php/status-booking'))->with('success', 'Booking berhasil! Menunggu konfirmasi admin.');
    }
}