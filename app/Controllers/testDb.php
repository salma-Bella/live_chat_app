<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class TestDb extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        if ($db->connID) {
            echo "Connexion OK";
        } else {
            echo "Connexion échouée";
        }
    }
}
