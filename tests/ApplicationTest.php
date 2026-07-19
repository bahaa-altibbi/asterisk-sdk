<?php


namespace Ownagelabs\Voip\Tests;


use Ownagelabs\Voip\Classes\Apps\SpoofApp;
use PHPUnit\Framework\TestCase;
use React\EventLoop\Factory;

/**
 * Class ApplicationTest
 * @package Ownagelabs\Voip\Tests
 */
class ApplicationTest extends TestCase
{
    public function it_create_application(){
        try {
            $voipsdk = new SpoofApp('ownage');
            $voipsdk->StasisAppEventHandler();
            $voipsdk->StasisAppConnectionHandlers();
            $voipsdk->execute();
        }catch (\Exception $exception){
            echo $exception->getMessage();
            exit(99);
        }

//        $loop = Factory::create();
//        \Ratchet\Client\connect('ws://18.220.166.7:8078/owg/ari/events?api_key=asterisk:asterisk4463&app=ownage',[],[],$loop)->then(function($conn) {
//            $conn->on('message', function($msg) use ($conn) {
//                echo "Received: {$msg}\n";
//                //$conn->close();
//            });
//
//            $conn->send('Hello World!');
//        }, function ($e) {
//            echo "Could not connect: {$e->getMessage()}\n";
//        });


    }
}
