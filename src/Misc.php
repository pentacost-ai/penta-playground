<?php

namespace App\Misc;

class Misc
{
    public function __construct()
    {
        echo "Misc class instantiated";
    }


    public function getMisc(): string
    {
       
        return "Misc class instantiated";
    }

    public function setMisc(string $message): void
    {
        $this->message = $message;
    }
}

$misc = new Misc();
$misc->setMisc("Hello World");
echo $misc->getMisc();