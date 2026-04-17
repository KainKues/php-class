<?php


abstract class Employee {
    public $name;
    private $salary;
    public function __construct($name, $salary){
        $this->name = $name;
        $this->salary = $salary;
    }
    protected function getBaseSalary() : int {
    return $this->salary;
    }
    abstract public function getRole() : string;
    abstract public function getSalary() : int;
}


class Developer extends Employee{
    public function getRole() : string{
        return 'Developer';
    }
    public function getSalary() : int{
        return $this->getBaseSalary();
    }   
}
class Manager extends Employee{
    public function getRole() : string{
        return 'Manager';
    }
    public function  getSalary() : int{
        return $this->getBaseSalary() * 1.2;
    }
}

$developer = new Developer("Ivan", 67000);
echo '<pre>' . htmlentities(print_r($developer->getSalary(), true)) . '</pre>';exit();

interface LoggerInterface{
    public function log(string $message);
}

class FileLogger implements LoggerInterface {
    public function log(string $message) {
        echo "Запись в файл: " . $message . "<br>";
    }
}
class DbLogger implements LoggerInterface {
     public function log(string $message) {
        echo "Запись в базу данных: " . $message . "<br>";
    }
}

function write(LoggerInterface $logger) {
    $logger->log("сообщение");

}

$fileLogger = new FileLogger();
$dbLogger = new DbLogger();

write($fileLogger);
write($dbLogger);