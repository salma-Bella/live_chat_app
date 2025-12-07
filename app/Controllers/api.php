<?php

namespace App\Controllers;

class Api extends BaseController
{
    public function status()
    {
        return $this->response->setJSON(['status' => 'ok']);
    }
}
