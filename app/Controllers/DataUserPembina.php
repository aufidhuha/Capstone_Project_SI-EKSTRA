<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataUserPembina extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');



        $id = (int) session()->get('id');

        
        
        
        $data = $db->query("SELECT u.pengguna, u.role, e.nama_ekstra FROM user u LEFT JOIN ekstra e ON u.id_ekstra = e.id_ekstra WHERE u.id = ?", [$id])->getRowArray();
        

        if ($this->request->getPost('ubah') !== null) {

            // password dibandingkan apa adanya (tidak di-escape: nilainya tidak pernah masuk ke SQL)
            $password_lama = (string) ($this->request->getPost('password_lama') ?? '');
            $password_baru = (string) ($this->request->getPost('password_baru') ?? '');

            if ($password_baru === $password_lama) {

                notifAntri('warning', 'Password Tidak Valid', 'Password baru tidak boleh sama dengan password lama');

            } elseif (strlen($password_baru) < 6) {

                notifAntri('warning', 'Password Tidak Valid', 'Password baru minimal 6 karakter');

            } else {

                
                
                
                $row = $db->query("SELECT password FROM user WHERE id = ? LIMIT 1", [$id])->getRowArray();
                

                if ($row && cekPassword($password_lama, (string) $row['password'])) {

                    $hashBaru = hashPassword($password_baru);
                    $db->query("UPDATE user SET password = ? WHERE id = ?", [$hashBaru, $id]);
                    
                    
                    

                    // arahkan ke logout (bukan langsung ke login): sesi lama ikut diakhiri, sesuai pesan "login kembali"
                    notifAntri('success', 'Password Berhasil Diubah', 'Silakan login kembali dengan password baru.', site_url('auth/logout'));

                } else {

                    notifAntri('error', 'Gagal', 'Password lama salah');

                }

            }
        }

        return view('admin_pembina/data_user_pembina', compact('data', 'role'));
    }
}
