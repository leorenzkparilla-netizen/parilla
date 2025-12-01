<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\NetworkLogModel;

/**
 * Class BaseController
 *
 * Provides common methods and utilities shared across all controllers.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * List of helpers automatically loaded for all controllers.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Session instance
     */
    protected $session;

    /**
     * Initialization
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do not edit this line
        parent::initController($request, $response, $logger);

        // Load the session service globally
        $this->session = service('session');
    }

    /**
     * 🧾 Logs network activity (IP + MAC + action)
     */
    protected function logNetworkActivity(string $action): void
    {
        try {
            $networkLogModel = new NetworkLogModel();

            $ipAddress  = $this->request->getIPAddress();
            $macAddress = $this->getMacAddress();

            $networkLogModel->insert([
                'user_id'     => $this->session->get('user_id') ?? null,
                'ip_address'  => $ipAddress,
                'mac_address' => $macAddress,
                'action'      => $action,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', '⚠️ Network Log Failed: ' . $e->getMessage());
        }
    }

    /**
     * 🔍 Attempts to retrieve the MAC address of the machine (server-side)
     */
    protected function getMacAddress(): string
    {
        $mac = 'UNKNOWN';

        try {
            $output = [];
            // Windows: use `getmac`
            @exec('getmac', $output);

            if (!empty($output)) {
                // Filter and extract first valid MAC address
                foreach ($output as $line) {
                    if (preg_match('/([0-9A-F]{2}[:-]){5}([0-9A-F]{2})/i', $line, $matches)) {
                        $mac = $matches[0];
                        break;
                    }
                }
            }

            // Linux fallback
            if ($mac === 'UNKNOWN' || !$mac) {
                $linuxOutput = [];
                @exec("cat /sys/class/net/$(ip route show default | awk '/default/ {print \$5}')/address", $linuxOutput);
                if (!empty($linuxOutput[0])) {
                    $mac = trim($linuxOutput[0]);
                }
            }
        } catch (\Throwable $e) {
            $mac = 'UNKNOWN';
        }

        return $mac;
    }
}
