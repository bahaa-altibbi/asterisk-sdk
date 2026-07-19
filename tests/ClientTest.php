<?php


namespace Ownagelabs\Voip\Tests;


use Carbon\Carbon;
use Dotenv\Dotenv;
use Ownagelabs\Voip\AsteriskEventsEventsListener;
use Ownagelabs\Voip\Call;
use Ownagelabs\Voip\Client;
use PAMI\Client\Exception\ClientException;
use PAMI\Exception\PAMIException;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{

    private $client;

    /**
     * @throws ClientException
     */
    protected function setUp(): void
    {
        parent::setUp();
        $dotenv = Dotenv::createUnsafeImmutable(__DIR__);
        $dotenv->load();
        $this->client = new Client(getenv("AMI_HOST"),getenv("AMI_PORT"),getenv("AMI_USER"),getenv("AMI_PASS"));
        $this->client->open();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->client->close();
    }

    /**
     * @test
     */
    public function it_create_client_instance(){
        $client = $this->client;
        $this->assertInstanceOf(Client::class,$client);
    }

    /**
     * @test
     */
    public function it_create_call_instance(){
        $call = new Call($this->client);
        $this->assertInstanceOf(Call::class,$call);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function it_can_create_call(){
        $callId = "c_id_603b691f5f4815.44673185";
        $channelId = "f_ch_id_603bb080e96a98.73291288";
        $otherChannelId = "o_ch_id_603bb080e96b29.55236399";

        $this->assertInstanceOf(Client::class,$this->client);
        $call = new Call($this->client);
        $this->assertInstanceOf(Call::class,$call);
        $created_call = $call->createCall(getenv("Phone1"), getenv("Phone2"), [
            "callId" => $callId,
            "channelId" => $channelId,
            "otherChannelId" => $otherChannelId,
            "accountcode"   =>  1,
        ]);
        $this->assertObjectHasAttribute("callId",$created_call);
        $this->assertEquals($callId, $created_call->callId);
        $this->assertEquals(getenv("Phone2"), $created_call->from);
        $this->assertEquals(getenv("Phone1"), $created_call->to);
        $this->assertEquals(1, $created_call->accountcode);
        $this->assertInstanceOf(Carbon::class,$created_call->createdDate);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function it_need_from_parameter_on_create_call(){
        $callId = "c_id_603b691f5f4815.44673185";
        $channelId = "f_ch_id_603bb080e96a98.73291288";
        $otherChannelId = "o_ch_id_603bb080e96b29.55236399";

        $this->assertInstanceOf(Client::class,$this->client);
        $call = new Call($this->client);
        $this->assertInstanceOf(Call::class,$call);
        $created_call = $call->createCall(getenv("Phone1"), "", [
            "callId" => $callId,
            "channelId" => $channelId,
            "otherChannelId" => $otherChannelId,
            "accountcode"   =>  1,
        ]);

        $this->assertEquals("from parameter is required",$created_call->error_message);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function it_need_to_parameter_on_create_call(){
        $callId = "c_id_603b691f5f4815.44673185";
        $channelId = "f_ch_id_603bb080e96a98.73291288";
        $otherChannelId = "o_ch_id_603bb080e96b29.55236399";

        $this->assertInstanceOf(Client::class,$this->client);
        $call = new Call($this->client);
        $this->assertInstanceOf(Call::class,$call);
        $created_call = $call->createCall("", getenv("Phone2"), [
            "callId" => $callId,
            "channelId" => $channelId,
            "otherChannelId" => $otherChannelId,
            "accountcode"   =>  1,
        ]);

        $this->assertEquals("to parameter is required",$created_call->error_message);
    }

    /**
     * @test
     */
    public function it_can_create_listener(){
        $webhook_url="http://d999c933d1b4.ngrok.io/events";
        $this->assertInstanceOf(Client::class,$this->client);
        $this->assertObjectHasAttribute("webhook_url",$this->client);
        $listenerId = $this->client->createListener(new AsteriskEventsEventsListener($webhook_url),false);
        $this->assertStringContainsString("PamiListener", $listenerId);
    }

    /**
     * @test
     * @throws PAMIException
     * @throws ClientException
     */
    public function it_can_hangup_a_call_with_true_channel_id(){
        $callId = "c_id_603b691f5f4815.44673185";
        $channelId = "f_ch_id_603bb080e96a98.73291288";
        $otherChannelId = "o_ch_id_603bb080e96b29.55236399";
        $actionId= "a_ch_id_603bb080e96b29.55234223";

        $call = new Call($this->client);
        $created_call = $call->createCall(getenv("Phone1"), getenv("Phone2"), [
            "callId" => $callId,
            "channelId" => $channelId,
            "otherChannelId" => $otherChannelId,
            "accountcode"   =>  1,
        ]);
        sleep(2);
        $actionRes = $call->hangupCall([
            "actionId"  =>  $actionId,
        ]);
        $this->assertEquals("Success", $actionRes['status']);
    }

    /**
     * @test
     * @throws PAMIException
     * @throws ClientException
     */
    public function it_return_wrong_message_on_hangup_a_call_with_already_hanged_call(){
        $callId = "c_id_603b691f5f4815.44673185";
        $channelId = "f_ch_id_603bb080e96a98.73291288";
        $otherChannelId = "o_ch_id_603bb080e96b29.55236399";
        $actionId= "a_ch_id_603bb080e96b29.55234223";

        $call = new Call($this->client);

        $created_call = $call->createCall("wrong_number", getenv("Phone2"), [
            "callId" => $callId,
            "channelId" => $channelId,
            "otherChannelId" => $otherChannelId,
            "accountcode"   =>  1,
        ]);
        sleep(2);
        $actionRes = $call->hangupCall([
            "actionId" => $actionId
        ]);
        $this->assertEquals("Error", $actionRes['status']);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function it_can_bridge_two_active_calls(){
        $channelId1 = "f_ch_id_603bb080e96a98.73291288";
        $channelId2 = "f_ch_id_603bb080e96a98.34534534";
        $actionId = "a_id_123123123";

        $call1 = new Call($this->client);

        $call1 = $call1->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId1]);
        $call2 = new Call($this->client);
        $call2 = $call2->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId2]);
        sleep(1);
        $action = $this->client->createBridge($channelId1,$channelId2,[
            "actionId"  =>  $actionId,
            "tone"      =>  "Both",
        ]);
        $this->assertEquals("Success", $action['status']);
        $this->assertEquals($actionId, $action['actionId']);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function bridge_return_error_on_wrong_channel_id_1(){
        $channelId1 = "f_ch_id_603bb080e96a98.73291288";
        $channelId2 = "f_ch_id_603bb080e96a98.34534534";

        $call1 = new Call($this->client);
        $call1 = $call1->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId1]);
        $call2 = new Call($this->client);
        $call2 = $call2->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId2]);
        sleep(1);
        $action = $this->client->createBridge("wrong_channel",$channelId2,[]);
        $this->assertEquals("Error", $action['status']);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function bridge_return_error_on_wrong_channel_id_2(){
        $channelId1 = "f_ch_id_603bb080e96a98.73291288";
        $channelId2 = "f_ch_id_603bb080e96a98.34534534";

        $call1 = new Call($this->client);
        $call1 = $call1->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId1]);
        $call2 = new Call($this->client);
        $call2 = $call2->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId2]);
        sleep(1);
        $action = $this->client->createBridge($channelId1,"wrong_channel",[]);
        $this->assertEquals("Error", $action['status']);
    }

    /**
     * @test
     * @throws PAMIException
     */
    public function it_can_playback_audio_file_on_active_call(){
        $channelId1 = "f_ch_id_603bb080e96a98.73291288";
        $channelId2 = "f_ch_id_603bb080e96a98.34534534";
        $actionId = "a_id_123123123";

        $call1 = new Call($this->client);

        $call1 = $call1->createCall("13152320105", getenv("Phone2"), ["channelId" => $channelId1]);
        $call2 = new Call($this->client);
        $call2 = $call2->createCall(getenv("Phone1"), getenv("Phone2"), ["channelId" => $channelId2]);
        sleep(1);
        $action = $this->client->createBridge($channelId1,$channelId2,[
            "actionId"  =>  $actionId,
            "tone"      =>  "Both",
        ]);

        sleep(5);

        $action = $call1->playback_start("http://www.hochmuth.com/mp3/Haydn_Cello_Concerto_D-1.mp3", [
            "actionId"  =>  $actionId,
        ]);

        $this->assertEquals("Success", $action['status']);
        $this->assertEquals($actionId, $action['actionId']);
    }
}
