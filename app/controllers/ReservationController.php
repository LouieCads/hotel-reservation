<?php
class ReservationController {
    private Room        $roomModel;
    private Reservation $reservationModel;

    public function __construct() {
        $this->roomModel        = new Room();
        $this->reservationModel = new Reservation();
    }

    public function index(): void {
        $rooms  = $this->roomModel->getAvailable();
        $errors = $_SESSION['res_errors'] ?? [];
        $old    = $_SESSION['res_old']    ?? [];
        unset($_SESSION['res_errors'], $_SESSION['res_old']);
        require_once 'app/views/reservation/index.php';
    }

    public function store(): void {
        $data = [
            'room_id'          => (int) ($_POST['room_id'] ?? 0),
            'guest_name'       => trim($_POST['guest_name']       ?? ''),
            'email'            => trim($_POST['email']            ?? ''),
            'phone'            => trim($_POST['phone']            ?? ''),
            'check_in'         => $_POST['check_in']              ?? '',
            'check_out'        => $_POST['check_out']             ?? '',
            'guests'           => (int) ($_POST['guests']         ?? 1),
            'special_requests' => trim($_POST['special_requests'] ?? ''),
        ];

        $errors = [];
        if (!$data['room_id'])                                            $errors['room_id']    = 'Please select a room.';
        if ($data['guest_name'] === '')                                   $errors['guest_name'] = 'Full name is required.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))          $errors['email']      = 'A valid email is required.';
        if ($data['phone'] === '')                                        $errors['phone']      = 'Phone number is required.';
        if ($data['check_in'] === '')                                     $errors['check_in']   = 'Check-in date is required.';
        if ($data['check_out'] === '')                                    $errors['check_out']  = 'Check-out date is required.';
        if ($data['check_in'] && $data['check_out'] && $data['check_out'] <= $data['check_in'])
                                                                          $errors['check_out']  = 'Check-out must be after check-in.';
        if ($data['check_in'] && $data['check_in'] < date('Y-m-d'))     $errors['check_in']   = 'Check-in cannot be in the past.';
        if ($data['guests'] < 1)                                          $errors['guests']     = 'At least 1 guest is required.';

        if ($errors) {
            $_SESSION['res_errors'] = $errors;
            $_SESSION['res_old']    = $data;
            header('Location: index.php?page=reservation');
            exit;
        }

        $id = $this->reservationModel->create($data);
        $_SESSION['reservation_id'] = $id;
        header('Location: index.php?page=reservation&action=confirmation');
        exit;
    }

    public function confirmation(): void {
        $id = $_SESSION['reservation_id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=reservation');
            exit;
        }
        $reservation = $this->reservationModel->getById((int) $id);
        require_once 'app/views/reservation/confirmation.php';
    }
}
