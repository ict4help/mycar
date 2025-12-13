<?php

namespace App\Helpers;

class DatabaseBackupHelper
{
    public static function findMysqldumpPath()
    {
        $possiblePaths = [];

        // Detect OS
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {

            // WAMP
            $possiblePaths[] = 'C:\\wamp64\\bin\\mysql\\mysql9.1.0\\bin\\mysqldump.exe';
            $possiblePaths[] = 'C:\\wamp64\\bin\\mysql\\mysql8.0.36\\bin\\mysqldump.exe';
            $possiblePaths[] = 'C:\\wamp64\\bin\\mysql\\mysql8.0.35\\bin\\mysqldump.exe';
            $possiblePaths[] = 'C:\\wamp64\\bin\\mysql\\mysql8.0.34\\bin\\mysqldump.exe';
            $possiblePaths[] = 'C:\\wamp64\\bin\\mysql\\mysql5.7.36\\bin\\mysqldump.exe';

            // XAMPP
            $possiblePaths[] = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';

            // Laragon
            $possiblePaths[] = 'C:\\laragon\\bin\\mysql\\mysql-8.0\\bin\\mysqldump.exe';

        } else {

            // Linux
            $possiblePaths[] = '/usr/bin/mysqldump';
            $possiblePaths[] = '/usr/local/bin/mysqldump';
            $possiblePaths[] = '/usr/sbin/mysqldump';
            $possiblePaths[] = '/usr/local/mysql/bin/mysqldump';

            // macOS
            $possiblePaths[] = '/opt/homebrew/bin/mysqldump';
            $possiblePaths[] = '/usr/local/opt/mysql@8.0/bin/mysqldump';
        }

        // Check PATH
        $whichCmd = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'where mysqldump' : 'which mysqldump';
        @exec($whichCmd, $pathFromWhich);

        if (!empty($pathFromWhich)) {
            $possiblePaths[] = trim($pathFromWhich[0]);
        }

        // Validate paths
        foreach ($possiblePaths as $path) {
            if (!$path) continue;
            if (!file_exists($path)) continue;

            @exec("\"$path\" --version", $output, $result);

            if ($result === 0) {
                return $path;
            }
        }

        return null;
    }
}
