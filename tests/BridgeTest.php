<?php


namespace Ownagelabs\Voip\Tests;


use Carbon\Exceptions\InvalidFormatException;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidEncodingException;
use Dotenv\Exception\InvalidFileException;
use Dotenv\Exception\InvalidPathException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\InvalidArgumentException;
use Marayshi\Voip\Classes\Bridges;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;

/**
 * Class BridgeTest
 * @package Ownagelabs\Voip\Tests
 */
class BridgeTest extends TestCase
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
     * @throws ExpectationFailedException|\SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws GuzzleException
     */
    public function it_can_create_bridge(){
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $options = [
            'type' => 'mixing',
            'bridgeId' =>  $bridge_id,
            'name' => 'bridge-name',
        ];
        $bridge = new Bridges($options);
        self::assertEquals($bridge_id, $bridge->bridgeId);

        sleep(1);
        $action_res = $bridge->deleteBridge();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws ExpectationFailedException
     * @throws GuzzleException
     * @throws InvalidFormatException
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     */
    public function it_can_add_channel_to_bridge(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';

        $options = [
            'type' => 'mixing',
            'bridgeId' =>  $bridge_id,
            'name' => 'bridge-name',
        ];
        $bridge = new Bridges($options);
        self::assertEquals($bridge_id, $bridge->bridgeId);

        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' =>  1,
        ]);
        $bridge = $bridge->addChannel([
            'bridgeId' =>  $bridge_id,
            'channel' =>  $channel_id,
        ]);

        self::assertEquals($bridge_id, $bridge->bridgeId);
        self::assertEquals($channel_id,$bridge->channels[0]);

        sleep(1);
        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $bridge->deleteBridge();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_add_multiple_channel_to_bridge(){
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';

        $options = [
            'type' => 'mixing',
            'bridgeId' =>  $bridge_id,
            'name' => 'bridge-name',
        ];
        $bridge = new Bridges($options);
        self::assertEquals($bridge_id, $bridge->bridgeId);

        $created_call1 = new Call(getenv('TO'), getenv('FROM'), []);
        $created_call2 = new Call(getenv('TO'), getenv('FROM'), []);

        $bridge = $bridge->addChannel([
            'bridgeId' =>  $bridge_id,
            'channel' =>  [$created_call1->channelId,$created_call2->channelId],
        ]);

        self::assertEquals($bridge_id, $bridge->bridgeId);

        sleep(1);
        $action_res = $created_call1->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $created_call2->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $bridge->deleteBridge();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

}
