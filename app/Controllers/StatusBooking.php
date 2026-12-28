<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\ScheduleModel;

class StatusBooking extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/login'));
        }

        $bookingModel  = new BookingModel();
        $serviceModel  = new ServiceModel();
        $scheduleModel = new ScheduleModel();

        $user_id  = session()->get('user_id');
        $bookings = $bookingModel->where('user_id', $user_id)->orderBy('created_at', 'DESC')->findAll();

        $data['bookings']  = $bookings;
        $data['services']  = $serviceModel->findAll();
        $data['schedules'] = $scheduleModel->findAll();
        $data['nama']      = session()->get('nama');

        return view('user/status_booking', $data);
    }

    public function batal($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/login'));
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);

        if ($booking && $booking['status'] == 'Menunggu') {
            $bookingModel->update($id, ['status' => 'Dibatalkan']);
        }

        return redirect()->to(base_url('index.php/status-booking'))->with('success', 'Booking berhasil dibatalkan.');
    }
}