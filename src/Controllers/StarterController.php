<?php

namespace App\Controllers;

class StarterController {

    public function home() {
        require_once __DIR__ . '/../Views/Starter/Home.php';
    }

    public function about() {
        require_once __DIR__ . '/../Views/Starter/About.php';
    }

    public function team() {
        require_once __DIR__ . '/../Views/Starter/Team.php';
    }
}