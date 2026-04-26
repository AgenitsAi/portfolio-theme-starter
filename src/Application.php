<?php
namespace App;

class Application
{
    private string $name = 'Portfolio Theme Starter';
    private string $version = '1.0.0';

    public function run(): void
    {
        echo $this->name . ' v' . $this->version . PHP_EOL;
    }
}
