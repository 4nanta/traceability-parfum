<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userRole = session()->get('role');
        
        // Cek apakah role user saat ini ada di dalam array $arguments (role yang diizinkan di Routes)
        if ($arguments && !in_array($userRole, $arguments)) {
            return redirect()->back()->with('error', 'Akses ditolak. Anda tidak memiliki izin ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Biarkan kosong
    }
}