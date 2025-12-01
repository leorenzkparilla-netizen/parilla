<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\SettingModel;

class SystemStatusFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $settingModel = new SettingModel();
        $status = $settingModel->where('setting_key', 'system_status')->first();

        if ($status && $status['setting_value'] === 'maintenance') {
            // Only affect non-admin users
            if (session()->get('role') !== 'admin') {
                return redirect()->to('/maintenance');
            }
        }

        // Nothing returned means continue request
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
