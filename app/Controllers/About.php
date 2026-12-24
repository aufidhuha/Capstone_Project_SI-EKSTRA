<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class About extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');

        return view('admin_pembina/about', compact('role'));
    }
}
