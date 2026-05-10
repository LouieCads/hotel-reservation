<?php
session_start();

// ── Autoload ──────────────────────────────────────────────────────────
require_once 'config/database.php';
require_once 'app/models/Room.php';
require_once 'app/models/Reservation.php';
require_once 'app/models/Contact.php';
require_once 'app/models/Admin.php';
require_once 'app/controllers/HomeController.php';
require_once 'app/controllers/ProfileController.php';
require_once 'app/controllers/ReservationController.php';
require_once 'app/controllers/ContactController.php';
require_once 'app/controllers/AdminController.php';

// ── Router ────────────────────────────────────────────────────────────
$page   = preg_replace('/[^a-z\-]/', '', strtolower($_GET['page']   ?? 'home'));
$action = preg_replace('/[^a-z\-]/', '', strtolower($_GET['action'] ?? 'index'));
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {

    case 'profile':
        (new ProfileController())->index();
        break;

    case 'reservation':
        $c = new ReservationController();
        match (true) {
            $action === 'store' && $method === 'POST' => $c->store(),
            $action === 'confirmation'                => $c->confirmation(),
            default                                   => $c->index(),
        };
        break;

    case 'contact':
        $c = new ContactController();
        match (true) {
            $action === 'store' && $method === 'POST' => $c->store(),
            default                                   => $c->index(),
        };
        break;

    case 'admin':
        $c = new AdminController();
        match ($action) {
            'login'                    => $c->login(),
            'login-post'               => $c->loginPost(),
            'logout'                   => $c->logout(),
            'rooms'                    => $c->rooms(),
            'rooms-create'             => $c->roomsCreate(),
            'rooms-store'              => $c->roomsStore(),
            'rooms-edit'               => $c->roomsEdit(),
            'rooms-update'             => $c->roomsUpdate(),
            'rooms-delete'             => $c->roomsDelete(),
            'reservations'             => $c->reservations(),
            'reservations-view'        => $c->reservationsView(),
            'reservations-update-status' => $c->reservationsUpdateStatus(),
            'reservations-delete'      => $c->reservationsDelete(),
            'contacts'                 => $c->contacts(),
            'contacts-delete'          => $c->contactsDelete(),
            default                    => $c->dashboard(),
        };
        break;

    default: // home
        (new HomeController())->index();
        break;
}
