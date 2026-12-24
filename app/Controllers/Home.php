<?php

namespace App\Controllers;

/**
 * Pintu masuk aplikasi: sudah login -> dashboard, belum -> halaman login.
 */
class Home extends BaseController
{
    public function index()
    {
        if (! empty(session()->get('id')) && ! empty(session()->get('role'))) {
            return redirect()->to(site_url('admin_pembina/dashboard'));
        }

        return redirect()->to(site_url('secure/login'));
    }
}
