<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\ScheduleModel;
use App\Models\UserModel;
use App\Libraries\EmailHelper;

class Dashboard extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();
        $userModel = new UserModel();

        // Statistik Counter untuk Stat Cards di Atas
        $data['total_booking'] = $bookingModel->countAll();
        $data['menunggu'] = $bookingModel->where('status', 'Menunggu')->countAllResults();
        $data['dikonfirmasi'] = $bookingModel->where('status', 'Dikonfirmasi')->countAllResults();
        $data['selesai'] = $bookingModel->where('status', 'Selesai')->countAllResults();
        $data['ditolak'] = $bookingModel->where('status', 'Ditolak')->countAllResults(); // Tambahan Counter Ditolak

        $data['bookings'] = $bookingModel->orderBy('created_at', 'DESC')->findAll();
        $data['services'] = (new ServiceModel())->findAll();
        $data['schedules'] = (new ScheduleModel())->findAll();
        $data['users'] = $userModel->findAll();
        $data['username'] = session()->get('username');

        return view('admin/dashboard', $data);
    }

    public function konfirmasi($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();
        $userModel = new UserModel();
        $serviceModel = new ServiceModel();

        $booking = $bookingModel->find($id);
        $user = $userModel->find($booking['user_id']);
        $service = $serviceModel->find($booking['service_id']);

        $bookingModel->update($id, ['status' => 'Dikonfirmasi']);

        if ($user && $user['email']) {
            $subject = 'Booking Anda Dikonfirmasi - Pandi Motor';
            $body = "
                <h3>Halo, {$user['nama']}!</h3>
                <p>Booking servis motor Anda telah <strong>dikonfirmasi</strong> oleh admin Pandi Motor.</p>
                <p><strong>Detail Booking:</strong></p>
                <ul>
                    <li>Jenis Servis: {$service['nama_servis']}</li>
                    <li>Estimasi Durasi: {$service['durasi']} menit</li>
                    <li>Estimasi Biaya: Rp " . number_format($service['tarif'], 0, ',', '.') . "</li>
                    <li>Status: Dikonfirmasi</li>
                </ul>
                <p>Silakan datang sesuai jadwal yang telah dipilih.</p>
                <p>Terima kasih telah mempercayai Pandi Motor!</p>
            ";
            EmailHelper::send($user['email'], $subject, $body);
        }

        return redirect()->to(base_url('index.php/admin/dashboard'))->with('success', 'Booking dikonfirmasi & email terkirim!');
    }

    public function tolak($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();
        $userModel = new UserModel();
        $serviceModel = new ServiceModel();

        $booking = $bookingModel->find($id);
        $user = $userModel->find($booking['user_id']);
        $service = $serviceModel->find($booking['service_id']);

        // Menangkap teks alasan dari form modal dashboard
        $alasan = $this->request->getPost('alasan') ?? 'Alasan tidak ditentukan.';

        // Update status ke 'Ditolak' dan simpan alasan ke kolom 'catatan'
        $bookingModel->update($id, [
            'status' => 'Ditolak',
            'catatan' => $alasan
        ]);

        if ($user && $user['email']) {
            $subject = 'Booking Anda Ditolak - Pandi Motor';
            $body = "
                <h3>Halo, {$user['nama']}!</h3>
                <p>Maaf, booking servis motor Anda telah <strong>ditolak</strong> oleh admin Pandi Motor.</p>
                <div style='background: #fef2f2; border-left: 4px solid #dc2626; padding: 12px; margin: 16px 0; border-radius: 4px;'>
                    <strong>Alasan Penolakan dari Bengkel:</strong><br>
                    <span style='color: #dc2626;'>\"{$alasan}\"</span>
                </div>
                <p><strong>Detail Booking:</strong></p>
                <ul>
                    <li>Jenis Servis: {$service['nama_servis']}</li>
                    <li>Estimasi Durasi: {$service['durasi']} menit</li>
                    <li>Estimasi Biaya: Rp " . number_format($service['tarif'], 0, ',', '.') . "</li>
                    <li>Status: Ditolak</li>
                </ul>
                <p>Silakan hubungi bengkel untuk informasi lebih lanjut.</p>
                <p>Terima kasih.</p>
            ";
            EmailHelper::send($user['email'], $subject, $body);
        }

        return redirect()->to(base_url('index.php/admin/dashboard'))->with('success', 'Booking ditolak & email alasan terkirim!');
    }

    public function updateStatus($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();
        $userModel = new UserModel();
        $serviceModel = new ServiceModel();

        $booking = $bookingModel->find($id);
        $user = $userModel->find($booking['user_id']);
        $service = $serviceModel->find($booking['service_id']);

        $status = $this->request->getPost('status');
        $bookingModel->update($id, ['status' => $status]);

        if ($user && $user['email']) {
            $subject = 'Update Status Booking - Pandi Motor';
            $body = "
                <h3>Halo, {$user['nama']}!</h3>
                <p>Status booking servis motor Anda telah diperbarui.</p>
                <p><strong>Detail Booking:</strong></p>
                <ul>
                    <li>Jenis Servis: {$service['nama_servis']}</li>
                    <li>Estimasi Durasi: {$service['durasi']} menit</li>
                    <li>Estimasi Biaya: Rp " . number_format($service['tarif'], 0, ',', '.') . "</li>
                    <li>Status Terbaru: <strong>{$status}</strong></li>
                </ul>
                <p>Terima kasih telah mempercayai Pandi Motor!</p>
            ";
            EmailHelper::send($user['email'], $subject, $body);
        }

        return redirect()->to(base_url('index.php/admin/dashboard'))->with('success', 'Status diperbarui & email terkirim!');
    }

    public function hapusBooking($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $bookingModel = new BookingModel();

        $booking = $bookingModel->find($id);

        if (!$booking) {
            return redirect()->back()
                ->with('error', 'Data booking tidak ditemukan.');
        }

        // Hanya boleh hapus yang sudah selesai/ditolak/dibatalkan
        if (
            $booking['status'] == 'Selesai' ||
            $booking['status'] == 'Ditolak' ||
            $booking['status'] == 'Dibatalkan'
        ) {
            $bookingModel->delete($id);

            return redirect()->back()
                ->with('success', 'Data booking berhasil dihapus.');
        }

        return redirect()->back()
            ->with('error', 'Booking yang masih aktif tidak dapat dihapus.');
    }
}