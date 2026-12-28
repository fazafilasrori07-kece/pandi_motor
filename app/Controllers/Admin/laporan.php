<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\ScheduleModel;
use App\Models\UserModel;

class Laporan extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();
        $serviceModel = new ServiceModel();

        $data['bookings']      = $bookingModel->orderBy('created_at', 'DESC')->findAll();
        $data['services']      = $serviceModel->findAll();
        $data['schedules']     = (new ScheduleModel())->findAll();
        $data['users']         = (new UserModel())->findAll();
        $data['total']         = $bookingModel->countAll();
        $data['selesai']       = $bookingModel->where('status', 'Selesai')->countAllResults();
        $data['dibatalkan']    = $bookingModel->where('status', 'Dibatalkan')->countAllResults();
        $data['ditolak']       = $bookingModel->where('status', 'Ditolak')->countAllResults();
        $data['username']      = session()->get('username');

        // Hitung pendapatan dari booking selesai
        $pendapatan = 0;
        $bookingsSelesai = $bookingModel->where('status', 'Selesai')->findAll();
        $svcMap = [];
        foreach($data['services'] as $s) $svcMap[$s['id']] = $s;
        foreach($bookingsSelesai as $b) {
            $pendapatan += $svcMap[$b['service_id']]['tarif'] ?? 0;
        }
        $data['pendapatan'] = $pendapatan;

        return view('admin/laporan', $data);
    }
}