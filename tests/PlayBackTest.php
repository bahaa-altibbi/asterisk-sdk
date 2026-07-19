<?php


namespace Ownagelabs\Voip\Tests;


use Dotenv\Dotenv;
use Dotenv\Exception\InvalidEncodingException;
use Dotenv\Exception\InvalidFileException;
use Dotenv\Exception\InvalidPathException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\InvalidArgumentException;
use Ownagelabs\Voip\Classes\Bridges;
use Ownagelabs\Voip\Classes\Call;
use Ownagelabs\Voip\Classes\Playback;
use PHPUnit\Framework\TestCase;

/**
 * Class PlayBackTest
 * @package Ownagelabs\Voip\Tests
 */
class PlayBackTest extends TestCase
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
    public function it_can_playback_audio_file_on_active_call(){
        $channelId1 = 'f_ch_id_603bb080e96a98.73291288';
        $playbackId = 'p_id_603bb080e96asds98.34523434534';
        $actionId = 'a_id_123123123';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';


        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'channelId' =>  $channelId1
        ]);

        self::assertEquals($created_call->channelId, $channelId1);

        sleep(1);

        $playback = $created_call->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playbackId
        ]);

        self::assertEquals($playbackId, $playback->playbackId);
//        self::assertEquals('channel:'.$channelId1, $playback->target_uri);
//        self::assertEquals('sound:'.$audio_file, $playback->media_uri);

        sleep(1);
        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_stop_playback_audio_file_on_active_call(){
        $channelId1 = 'f_ch_id_603bb080e96a98.73291288';
        $playbackId = 'p_id_603bb080e96asds98.34523434534';
        $actionId = 'a_id_123123123';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'channelId' =>  $channelId1
        ]);

        self::assertEquals($created_call->channelId, $channelId1);

        sleep(1);
        $playback = $created_call->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playbackId
        ]);
        self::assertEquals($playbackId, $playback->playbackId);
//        self::assertEquals('channel:'.$channelId1, $playback->target_uri);
//        self::assertEquals('sound:'.$audio_file, $playback->media_uri);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playbackId);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_start_stop_playback_audio_file_on_bridge(){
        $playbackId = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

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
        $created_call3 = new Call(getenv('TO'), getenv('FROM'), []);

        $bridge = $bridge->addChannel([
            'bridgeId' =>  $bridge_id,
            'channel' =>  [$created_call1->channelId,$created_call2->channelId, $created_call3->channelId],
        ]);

        self::assertEquals($bridge_id, $bridge->bridgeId);

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playbackId
        ]);

        self::assertEquals($playbackId, $playback->playbackId);
//        self::assertEquals('bridge:'.$bridge_id, $playback->target_uri);
//        self::assertEquals('sound:'.$audio_file, $playback->media_uri);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playbackId);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        $action_res = $created_call1->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $created_call2->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $created_call3->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

        $action_res = $bridge->deleteBridge();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);
    }
}
