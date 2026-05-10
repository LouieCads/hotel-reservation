<?php
class AdminController {
    private Room        $roomModel;
    private Reservation $reservationModel;
    private Contact     $contactModel;
    private Admin       $adminModel;

    public function __construct() {
        $this->roomModel        = new Room();
        $this->reservationModel = new Reservation();
        $this->contactModel     = new Contact();
        $this->adminModel       = new Admin();
    }

    private function requireAuth(): void {
        if (empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?page=admin&action=login');
            exit;
        }
    }

    // ── Authentication ───────────────────────────────────────────────
    public function login(): void {
        if (!empty($_SESSION['admin_logged_in'])) {
            header('Location: index.php?page=admin&action=dashboard');
            exit;
        }
        $error = $_SESSION['admin_error'] ?? '';
        unset($_SESSION['admin_error']);
        require_once 'app/views/admin/login.php';
    }

    public function loginPost(): void {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password']      ?? '';
        $admin    = $this->adminModel->findByUsername($username);

        if ($admin && $this->adminModel->verifyPassword($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $admin['username'];
            header('Location: index.php?page=admin&action=dashboard');
        } else {
            $_SESSION['admin_error'] = 'Invalid username or password.';
            header('Location: index.php?page=admin&action=login');
        }
        exit;
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php?page=admin&action=login');
        exit;
    }

    // ── Dashboard ────────────────────────────────────────────────────
    public function dashboard(): void {
        $this->requireAuth();
        $totalRooms          = $this->roomModel->count();
        $totalReservations   = $this->reservationModel->count();
        $pendingReservations = $this->reservationModel->countByStatus('pending');
        $confirmedRes        = $this->reservationModel->countByStatus('confirmed');
        $cancelledRes        = $this->reservationModel->countByStatus('cancelled');
        $totalContacts       = $this->contactModel->count();
        $recentReservations  = array_slice($this->reservationModel->getAll(), 0, 8);
        require_once 'app/views/admin/dashboard.php';
    }

    // ── Rooms ────────────────────────────────────────────────────────
    public function rooms(): void {
        $this->requireAuth();
        $rooms   = $this->roomModel->getAll();
        $message = $_SESSION['room_message'] ?? '';
        unset($_SESSION['room_message']);
        require_once 'app/views/admin/rooms/index.php';
    }

    public function roomsCreate(): void {
        $this->requireAuth();
        $errors = $_SESSION['room_errors'] ?? [];
        $old    = $_SESSION['room_old']    ?? [];
        unset($_SESSION['room_errors'], $_SESSION['room_old']);
        $formAction = 'create';
        require_once 'app/views/admin/rooms/form.php';
    }

    public function roomsStore(): void {
        $this->requireAuth();
        [$data, $errors] = $this->validateRoomData($_POST);
        if ($errors) {
            $_SESSION['room_errors'] = $errors;
            $_SESSION['room_old']    = $data;
            header('Location: index.php?page=admin&action=rooms-create');
            exit;
        }
        $this->roomModel->create($data);
        $_SESSION['room_message'] = 'Room created successfully!';
        header('Location: index.php?page=admin&action=rooms');
        exit;
    }

    public function roomsEdit(): void {
        $this->requireAuth();
        $id   = (int) ($_GET['id'] ?? 0);
        $room = $this->roomModel->getById($id);
        if (!$room) { header('Location: index.php?page=admin&action=rooms'); exit; }
        $errors     = $_SESSION['room_errors'] ?? [];
        $old        = $_SESSION['room_old']    ?? $room;
        unset($_SESSION['room_errors'], $_SESSION['room_old']);
        $formAction = 'edit';
        require_once 'app/views/admin/rooms/form.php';
    }

    public function roomsUpdate(): void {
        $this->requireAuth();
        $id = (int) ($_POST['id'] ?? 0);
        [$data, $errors] = $this->validateRoomData($_POST);
        if ($errors) {
            $_SESSION['room_errors'] = $errors;
            $_SESSION['room_old']    = $data;
            header("Location: index.php?page=admin&action=rooms-edit&id=$id");
            exit;
        }
        $this->roomModel->update($id, $data);
        $_SESSION['room_message'] = 'Room updated successfully!';
        header('Location: index.php?page=admin&action=rooms');
        exit;
    }

    public function roomsDelete(): void {
        $this->requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $this->roomModel->delete($id);
        $_SESSION['room_message'] = 'Room deleted.';
        header('Location: index.php?page=admin&action=rooms');
        exit;
    }

    private function validateRoomData(array $post): array {
        $data = [
            'name'        => trim($post['name']        ?? ''),
            'type'        => trim($post['type']        ?? ''),
            'price'       => (float) ($post['price']   ?? 0),
            'capacity'    => (int)   ($post['capacity'] ?? 1),
            'description' => trim($post['description'] ?? ''),
            'image'       => trim($post['image']       ?? ''),
            'status'      => in_array($post['status'] ?? '', ['available','unavailable'])
                                ? $post['status'] : 'available',
        ];
        $errors = [];
        if ($data['name']  === '') $errors['name']  = 'Room name is required.';
        if ($data['type']  === '') $errors['type']  = 'Room type is required.';
        if ($data['price'] <= 0)   $errors['price'] = 'Price must be greater than zero.';
        if ($data['capacity'] < 1) $errors['capacity'] = 'Capacity must be at least 1.';
        return [$data, $errors];
    }

    // ── Reservations ─────────────────────────────────────────────────
    public function reservations(): void {
        $this->requireAuth();
        $reservations = $this->reservationModel->getAll();
        $message      = $_SESSION['reservation_message'] ?? '';
        unset($_SESSION['reservation_message']);
        require_once 'app/views/admin/reservations/index.php';
    }

    public function reservationsView(): void {
        $this->requireAuth();
        $id          = (int) ($_GET['id'] ?? 0);
        $reservation = $this->reservationModel->getById($id);
        if (!$reservation) { header('Location: index.php?page=admin&action=reservations'); exit; }
        require_once 'app/views/admin/reservations/view.php';
    }

    public function reservationsUpdateStatus(): void {
        $this->requireAuth();
        $id     = (int) ($_POST['id']     ?? 0);
        $status = $_POST['status']         ?? '';
        if (in_array($status, ['pending','confirmed','cancelled'])) {
            $this->reservationModel->updateStatus($id, $status);
            $_SESSION['reservation_message'] = 'Status updated to ' . ucfirst($status) . '.';
        }
        header('Location: index.php?page=admin&action=reservations');
        exit;
    }

    public function reservationsDelete(): void {
        $this->requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $this->reservationModel->delete($id);
        $_SESSION['reservation_message'] = 'Reservation deleted.';
        header('Location: index.php?page=admin&action=reservations');
        exit;
    }

    // ── Contacts ─────────────────────────────────────────────────────
    public function contacts(): void {
        $this->requireAuth();
        $contacts = $this->contactModel->getAll();
        $message  = $_SESSION['contact_message'] ?? '';
        unset($_SESSION['contact_message']);
        require_once 'app/views/admin/contacts/index.php';
    }

    public function contactsDelete(): void {
        $this->requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $this->contactModel->delete($id);
        $_SESSION['contact_message'] = 'Message deleted.';
        header('Location: index.php?page=admin&action=contacts');
        exit;
    }
}
