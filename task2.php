<?php

interface Logger {
    public function log($message);
}


class ConsoleLogger implements Logger {
    public function log($message) {
        echo "Console Log: " . $message . "<br>";
    }
}


class FileLogger implements Logger {
    private $file;

    public function __construct($filename) {
        $this->file = $filename;
    }

    public function log($message) {
        file_put_contents($this->file, "File Log: $message\n", FILE_APPEND);
    }
}



$consoleLogger = new ConsoleLogger();
$consoleLogger->log("This is a console log message.");

$fileLogger = new FileLogger("log.txt");
$fileLogger->log("This is a log message saved in file.");

echo "Log written successfully!";
?>
