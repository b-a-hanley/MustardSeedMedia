<?php
namespace App\Controllers\Christmas;

class ChristmasController {

    public function index($name = "") {
        ucfirst($name);
        require_once('src/Views/Christmas/Christmas.php');
    }
    public function christmas2026($name = "") {
        ucfirst($name);
        require_once('src/Views/Christmas/Christmas2026.php');
    }
}
