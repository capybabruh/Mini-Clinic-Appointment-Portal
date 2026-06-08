<?php
// app/Controllers/AppointmentController.php
namespace App\Controllers;

class AppointmentController
{
    private array $allowedSpecialties = [
        'general',
        'cardiology',
        'dermatology',
        'orthopedics',
        'pediatrics',
    ];

    // GET /appointments
    public function index(): void
    {
        view('appointments/index', [
            'view'  => 'appointments/index',
            'items' => $this->loadAppointments(),
        ]);
    }

    // GET /appointments/create
    public function create(): void
    {
        $old    = flash_get('old', []);
        $errors = flash_get('errors', []);

        view('appointments/create', [
            'view'             => 'appointments/create',
            'old'              => $old,
            'errors'           => $errors,
            'allowedSpecialties' => $this->allowedSpecialties,
        ]);
    }

    // POST /appointments
    public function store(): void
    {
        $data = [
            'patient_name' => trim($_POST['patient_name'] ?? ''),
            'email'        => trim($_POST['email']        ?? ''),
            'phone'        => trim($_POST['phone']        ?? ''),
            'specialty'    => trim($_POST['specialty']    ?? ''),
            'symptoms'     => trim($_POST['symptoms']     ?? ''),
            'website'      => trim($_POST['website']      ?? ''), // honeypot
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', [
                'patient_name' => $data['patient_name'],
                'email'        => $data['email'],
                'phone'        => $data['phone'],
                'specialty'    => $data['specialty'],
                'symptoms'     => $data['symptoms'],
            ]);
            redirect('/appointments/create');
        }

        $this->saveAppointment($data);
        $_SESSION['last_appointment_submit_at'] = time();

        flash_set('success', 'Đặt lịch khám thành công! PRG đã redirect về danh sách lịch hẹn.');
        redirect('/appointments');
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

    private function validate(array $data): array
    {
        $errors = [];

        // --- Anti-spam: honeypot ---
        if ($data['website'] !== '') {
            $errors['_global'] = 'Yêu cầu bị từ chối do phát hiện hành vi giống bot.';
            return $errors; // stop immediately
        }

        // --- Anti-spam: rate limit (5 giây) ---
        $lastSubmit = $_SESSION['last_appointment_submit_at'] ?? 0;
        if ($lastSubmit && (time() - $lastSubmit) < 5) {
            $errors['_global'] = 'Bạn gửi quá nhanh. Vui lòng thử lại sau vài giây.';
            return $errors;
        }

        // --- Field validation ---
        if ($data['patient_name'] === '') {
            $errors['patient_name'] = 'Vui lòng nhập họ tên bệnh nhân.';
        } elseif (mb_strlen($data['patient_name']) < 2) {
            $errors['patient_name'] = 'Họ tên phải có ít nhất 2 ký tự.';
        } elseif (mb_strlen($data['patient_name']) > 100) {
            $errors['patient_name'] = 'Họ tên không được vượt quá 100 ký tự.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if ($data['phone'] === '') {
            $errors['phone'] = 'Vui lòng nhập số điện thoại.';
        } elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại chỉ gồm số, +, -, khoảng trắng; dài 9–15 ký tự.';
        }

        if ($data['specialty'] === '' || !in_array($data['specialty'], $this->allowedSpecialties, true)) {
            $errors['specialty'] = 'Vui lòng chọn chuyên khoa hợp lệ.';
        }

        if ($data['symptoms'] !== '' && mb_strlen($data['symptoms']) > 500) {
            $errors['symptoms'] = 'Mô tả triệu chứng không được vượt quá 500 ký tự.';
        }

        return $errors;
    }

    private function storageFile(): string
    {
        return __DIR__ . '/../../storage/appointments.json';
    }

    private function loadAppointments(): array
    {
        $json = file_get_contents($this->storageFile());
        return json_decode($json, true) ?: [];
    }

    private function saveAppointment(array $data): void
    {
        $items    = $this->loadAppointments();
        $items[]  = [
            'id'           => 'A' . str_pad((string)(count($items) + 1), 3, '0', STR_PAD_LEFT),
            'patient_name' => $data['patient_name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'specialty'    => $data['specialty'],
            'symptoms'     => $data['symptoms'],
            'status'       => 'pending',
            'created_at'   => date('Y-m-d H:i:s'),
        ];

        file_put_contents(
            $this->storageFile(),
            json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
