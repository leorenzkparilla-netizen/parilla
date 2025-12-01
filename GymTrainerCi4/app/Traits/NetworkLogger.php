<?php
namespace App\Traits;

use App\Models\NetworkLogModel;

trait NetworkLogger
{
    protected function logNetworkActivity($action)
    {
        $networkLogModel = new NetworkLogModel();

        $ipAddress = service('request')->getIPAddress();
        $macAddress = $this->getMacAddress();

        $networkLogModel->insert([
            'user_id' => session()->get('user_id') ?? null,
            'ip_address' => $ipAddress,
            'mac_address' => $macAddress,
            'action' => $action
        ]);
    }

    protected function getMacAddress()
    {
        // Try to retrieve MAC address from server
        @exec('getmac', $output);
        if (!empty($output)) {
            return trim(explode(' ', $output[0])[0]);
        }

        // Fallback (Linux servers)
        @exec("cat /sys/class/net/$(ip route show default | awk '/default/ {print $5}')/address", $output);
        return $output[0] ?? 'UNKNOWN';
    }
}
