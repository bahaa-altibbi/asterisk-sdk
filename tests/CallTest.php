<?php
declare(strict_types=1);


namespace Ownagelabs\Voip\Tests;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidEncodingException;
use Dotenv\Exception\InvalidFileException;
use Dotenv\Exception\InvalidPathException;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\InvalidArgumentException;
use Ownagelabs\Voip\Classes\Call;
use PHPUnit\Framework\Exception;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;
use React\EventLoop\Factory;

/**
 * Class CallTest
 * @package Ownagelabs\Voip\Tests
 */
class CallTest extends TestCase
{
    /**
     * @throws InvalidEncodingException
     * @throws InvalidFileException
     * @throws InvalidPathException
     * @throws InvalidArgumentException
     */
    protected function setUp(): void
    {
        parent::setUp();
        $dotenv = Dotenv::createUnsafeImmutable(__DIR__);
        $dotenv->load();
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_create_call(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';

        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);
        self::assertInstanceOf( Call::class,$created_call);
        self::assertEquals($call_id, $created_call->callId);
        self::assertEquals(getenv('TO'), $created_call->to);
        self::assertEquals(getenv('FROM'), $created_call->from);
        self::assertEquals(1, $created_call->accountcode);
        self::assertEqualsWithDelta(Carbon::now(),Carbon::make($created_call->createdDate),5);

        sleep(1);
        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_need_from_parameter_on_create_call(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';

        $created_call = new Call(getenv('TO'), '', [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);

        self::assertInstanceOf(Call::class,$created_call);
        self::assertEquals('from parameter is required',$created_call->error_message);
    }

    /**
     * @test
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GuzzleException
     * @throws InvalidFormatException
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     */
    public function it_need_to_parameter_on_create_call(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';

        $created_call = new Call('', getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);

        self::assertInstanceOf(Call::class,$created_call);
        self::assertEquals('to parameter is required',$created_call->error_message);
    }

    /**
     * @test
     * @throws ExpectationFailedException
     * @throws GuzzleException
     * @throws InvalidFormatException
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     */
    public function it_can_hangup_a_call_with_true_channel_id(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        //$action_id= 'a_ch_id_603bb080e96b29.55234223';

        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);

        sleep(1);
        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws GuzzleException|InvalidFormatException
     */
    public function it_return_wrong_message_on_hangup_a_call_with_already_hanged_call(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';

        $this->expectException(ClientException::class);

        $created_call = new Call('wrong_number', getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);

        sleep(1);
        $action_res = $created_call->hangupCall();
    }


    public function it_can_create_listener(){

        $loop = Factory::create();
        \Ratchet\Client\connect('ws://3.128.77.191:8078/owg/ari/events?api_key=asterisk:asterisk4463&app=ownage',[],[],$loop)->then(function($conn) {
            $conn->on('message', function($msg) use ($conn) {
                echo "Received: {$msg}\n";
                //$conn->close();
            });

            $conn->send('Hello World!');
        }, function ($e) {
            echo "Could not connect: {$e->getMessage()}\n";
        });
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_change_caller_voice(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';


        $created_call = new Call('13152320105', getenv('FROM'), [
//        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' => 1,
        ]);

//        $playback = $created_call->playbackSٍٍtart($audio_file, [
//            'playbackId' => $playback_id
//        ]);

        sleep(5);

        $recording = $created_call->recordingSٍٍtart([
            'name' => $channel_id,
            'format' => 'wav',
            'ifExists' => 'overwrite',
        ]);

        self::assertEquals($channel_id, $recording->name);
        self::assertEquals('wav', $recording->format);
        sleep(10);

        $recording->recordStop($channel_id);

        sleep(1);

        $playback = $created_call->playbackSٍٍtart($channel_id, []);
       // sleep(7);

//        sleep(1);
//        $res = $playback->playbackSٍٍtop($playback_id);
//        self::assertEquals(204, $res['status_code']);
//        self::assertEquals('No Content', $res['status']);

      //  sleep(1);

//        $action_res = $created_call->hangupCall();
//        self::assertEquals(204, $action_res['status_code']);
//        self::assertEquals('No Content', $action_res['status']);
    }

}
