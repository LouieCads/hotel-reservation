<?php
class ContactController {
    private Contact $contactModel;

    public function __construct() {
        $this->contactModel = new Contact();
    }

    public function index(): void {
        $success = $_SESSION['contact_success'] ?? false;
        $errors  = $_SESSION['contact_errors']  ?? [];
        $old     = $_SESSION['contact_old']     ?? [];
        unset($_SESSION['contact_success'], $_SESSION['contact_errors'], $_SESSION['contact_old']);
        require_once 'app/views/contact/index.php';
    }

    public function store(): void {
        $data = [
            'name'    => trim($_POST['name']    ?? ''),
            'email'   => trim($_POST['email']   ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ];

        $errors = [];
        if ($data['name']    === '')                                $errors['name']    = 'Your name is required.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))    $errors['email']   = 'A valid email is required.';
        if ($data['subject'] === '')                                $errors['subject'] = 'Subject is required.';
        if (strlen($data['message']) < 10)                         $errors['message'] = 'Message must be at least 10 characters.';

        if ($errors) {
            $_SESSION['contact_errors'] = $errors;
            $_SESSION['contact_old']    = $data;
            header('Location: index.php?page=contact');
            exit;
        }

        $this->contactModel->create($data);
        $_SESSION['contact_success'] = true;
        header('Location: index.php?page=contact');
        exit;
    }
}
