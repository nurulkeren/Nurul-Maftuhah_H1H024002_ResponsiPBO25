<?php

class TrainingSession {

    private static $file = "../history/training_history.json";

    public static function loadHistory() {
        if (!file_exists(self::$file)) {
            file_put_contents(self::$file, "[]");
        }

        return json_decode(file_get_contents(self::$file), true);
    }

    public static function save($record) {
        $history = self::loadHistory();
        $history[] = $record;
        file_put_contents(self::$file, json_encode($history, JSON_PRETTY_PRINT));
    }
}
