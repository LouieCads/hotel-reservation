<?php
class HomeController {
    private Room $roomModel;

    public function __construct() {
        $this->roomModel = new Room();
    }

    public function index(): void {
        $featuredRooms = $this->roomModel->getFeatured(3);
        require_once 'app/views/home/index.php';
    }
}
