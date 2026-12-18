<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDOException;
use Throwable;

/**
 * Pe Hostinger (găzduire partajată), la mai multe cereri simultane, conectarea TCP la MySQL (127.0.0.1:3306)
 * eșuează uneori cu „SQLSTATE[HY000] [2002] Operation not permitted”. Fără reîncercare, vizitatorul (și Googlebot)
 * primeau eroare 500 — reprodus pe 18.12.2026: ~1 din 3 cereri simultane.
 *
 * Conectorul reîncearcă de câteva ori, cu pauze scurte, doar pentru erorile de conectare (2002/2006);
 * la ultima încercare trece pe socketul Unix local, dacă PHP are unul configurat și conexiunea e spre 127.0.0.1.
 * Orice altă eroare (parolă greșită, bază inexistentă) se aruncă imediat, ca înainte.
 */
class ResilientMySqlConnector extends MySqlConnector
{
    private const ATTEMPTS = 4;

    public function connect(array $config)
    {
        $last = null;
        for ($attempt = 1; $attempt <= self::ATTEMPTS; $attempt++) {
            try {
                return parent::connect($attempt === self::ATTEMPTS ? $this->withSocketFallback($config) : $config);
            } catch (PDOException $e) {
                if (! self::isTransient($e)) {
                    throw $e;
                }
                $last = $e;
                usleep(random_int(80, 160) * 1000 * $attempt); // 80–640 ms în total, cu jitter
            }
        }

        throw $last;
    }

    public static function isTransient(Throwable $e): bool
    {
        $msg = $e->getMessage();

        return str_contains($msg, '[2002]') || str_contains($msg, '[2006]')
            || str_contains($msg, 'Operation not permitted') || str_contains($msg, 'Connection refused')
            || str_contains($msg, 'Too many connections');
    }

    private function withSocketFallback(array $config): array
    {
        if (! empty($config['unix_socket']) || ! in_array($config['host'] ?? '', ['127.0.0.1', 'localhost'], true)) {
            return $config;
        }
        $socket = (string) ini_get('pdo_mysql.default_socket');
        if ($socket !== '' && @file_exists($socket)) {
            $config['unix_socket'] = $socket;
        }

        return $config;
    }
}
