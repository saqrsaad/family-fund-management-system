<?php
// core/log.php
class Log {

    public static function error($message) {
        $file = __DIR__ . "/../../storage/logs/app.log";

        if (!is_dir(dirname($file))) {
            mkdir(dirname($file), 0777, true);
        }
        $date = date("Y-m-d H:i:s");

        file_put_contents($file, "[$date] ERROR: $message\n", FILE_APPEND);
    }
}
