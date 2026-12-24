<?php

namespace App\Exceptions;

use CodeIgniter\HTTP\ResponsableInterface;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

/**
 * Menghentikan proses dan langsung mengirim response yang sudah jadi
 * (pengganti "tampilkan halaman lalu exit;" pada aplikasi lama).
 * Ditangkap oleh CodeIgniter karena mengimplementasikan ResponsableInterface.
 */
class HentikanHalaman extends RuntimeException implements ResponsableInterface
{
    private ResponseInterface $response;

    public function __construct(ResponseInterface $response)
    {
        $this->response = $response;
        parent::__construct('Halaman dihentikan');
    }

    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }
}
