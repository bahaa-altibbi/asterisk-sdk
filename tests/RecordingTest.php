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
use Ownagelabs\Voip\Classes\Recordings;
use PHPUnit\Framework\TestCase;

/**
 * Class RecordingTest
 * @package Ownagelabs\Voip\Tests
 */
class RecordingTest extends TestCase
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
    public function it_can_start_recording_on_channel()
    {
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';


        $created_call = new Call(getenv('TO'), getenv('FROM'), [
            'callId' => $call_id,
            'channelId' => $channel_id,
            'otherChannelId' => $other_channel_id,
            'accountcode' => 1,
        ]);

        sleep(1);

        $playback = $created_call->playbackSٍٍtart($audio_file, [
            'playbackId' => $playback_id
        ]);

        $recording = $created_call->recordingSٍٍtart([
            'name' => $channel_id,
            'format' => 'wav',
            'ifExists' => 'overwrite',
        ]);

        self::assertEquals($channel_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playback_id);
        self::assertEquals(204, $res['status_code']);
        self::assertEquals('No Content', $res['status']);

        sleep(1);

        $action_res = $created_call->hangupCall();
        self::assertEquals(204, $action_res['status_code']);
        self::assertEquals('No Content', $action_res['status']);

    }

    /**
     * @test
     * @throws GuzzleException
     */
    public function it_can_start_recording_on_bridge(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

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

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playback_id
        ]);

        sleep(1);

        $recording = $bridge->recordingStart([
            'name' =>  $bridge_id,
            'format'    =>  'wav',
            'ifExists'  =>  'overwrite'
        ]);

        self::assertEquals($bridge_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playback_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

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
    public function it_can_pause_recording_on_bridge(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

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

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playback_id
        ]);

        sleep(1);

        $recording = $bridge->recordingStart([
            'name' =>  $bridge_id,
            'format'    =>  'wav',
            'ifExists'  =>  'overwrite'
        ]);

        self::assertEquals($bridge_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        sleep(1);
        $res = $recording->recordPause($bridge_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playback_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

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
    public function it_can_resume_recording_on_bridge(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playbackId = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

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

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playbackId
        ]);

        sleep(1);

        $recording = $bridge->recordingStart([
            'name' =>  $bridge_id,
            'format'    =>  'wav',
            'ifExists'  =>  'overwrite'
        ]);

        self::assertEquals($bridge_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        sleep(1);
        $res = $recording->recordPause($bridge_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        sleep(1);
        $res = $recording->recordResume($bridge_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playbackId);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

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
    public function it_can_stop_recording_on_bridge(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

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

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playback_id
        ]);

        sleep(1);

        $recording = $bridge->recordingStart([
            'name' =>  $bridge_id,
            'format'    =>  'wav',
            'ifExists'  =>  'overwrite'
        ]);

        self::assertEquals($bridge_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        sleep(1);
        $res = $recording->recordStop($bridge_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playback_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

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
    public function it_can_start_recording_on_bridge_and_channel(){
        $call_id = 'c_id_603b691f5f4815.44673185';
        $channel_id = 'f_ch_id_603bb080e96a98.73291288';
        $other_channel_id = 'o_ch_id_603bb080e96b29.55236399';
        $bridge_id = 'b_id_kj234jkk32jsd906sdf934vsdf';
        $playback_id = 'p_id_603bb080e96asds98.34523434534';
        $audio_file = 'http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3';

        $options = [
            'type' => 'mixing',
            'bridgeId' =>  $bridge_id,
            'name' => 'bridge-name',
        ];
        $bridge = new Bridges($options);
        self::assertEquals($bridge_id, $bridge->bridgeId);

        $created_call1 = new Call(getenv('TO'), getenv('FROM'), []);
        $created_call2 = new Call(getenv('TO'), getenv('FROM'), []);

        sleep(1);
        $bridge = $bridge->addChannel([
            'bridgeId' =>  $bridge_id,
            'channel' =>  [$created_call1->channelId,$created_call2->channelId]
        ]);

        self::assertEquals($bridge_id, $bridge->bridgeId);
        //self::assertEquals($channel_id,$bridge->channels[0]);

        $playback = $bridge->playbackSٍٍtart($audio_file, [
            'playbackId'    =>  $playback_id
        ]);

        sleep(1);

        $recording = $bridge->recordingStart([
            'name' =>  $bridge_id,
            'format'    =>  'wav',
            'ifExists'  =>  'overwrite'
        ]);

        self::assertEquals($bridge_id, $recording->name);
        self::assertEquals('wav', $recording->format);

        $snoop = $created_call1->snoopStart();
        sleep(1);

        $recording2 = $created_call1->recordingSٍٍtart([
            'name' => $created_call1->channelId,
            'format' => 'wav',
            'ifExists' => 'overwrite',
        ]);

        self::assertEquals($created_call1->channelId, $recording2->name);
        self::assertEquals('wav', $recording2->format);

        sleep(1);
        $res = $playback->playbackSٍٍtop($playback_id);
        self::assertEquals(204,$res['status_code']);
        self::assertEquals('No Content',$res['status']);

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
