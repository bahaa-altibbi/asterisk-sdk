<?php


namespace Marayshi\Voip\Classes;


use Carbon\Carbon;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

/**
 * @property string callId
 * @property string from
 * @property string to
 * @property int accountcode
 * @property bool async
 * @property bool earlyMedia
 * @property string channelId
 * @property string otherChannelId
 * @property int|mixed time_limit_secs
 * @property int|mixed timeout_secs
 * @property mixed|null webhook_url
 * @property mixed|string webhook_url_method
 * @property mixed|string from_display_name
 * @property string hint
 * @property Carbon|null createdDate
 * @property string error_message
 * @property mixed|string pitch_shift
 * @property false|mixed record
 */
class Call
{
    /**
     * Call constructor.
     * @param string $to
     * @param string $from
     * @param array $options
     * @throws GuzzleException
     */
    public function __construct(string $to, string $from, array $options = [])
    {
        return $this->createCall($to,$from,$options);
    }


    /**
     * @param string $to REQUIRED The number you want to call
     * @param string $from REQUIRED The Display number will shown as display number
     * @param array $options OPTIONAL array of parameters ex. [callId,channelId,otherChannelId,accountcode,async,earlyMedia]
     * @return Call
     * @throws GuzzleException
     */
    protected function createCall(string $to, string $from, array $options = []): Call
    {
        if (empty($from)){
            $this->error_message = 'from parameter is required';
            return $this;
        }elseif (empty($to)){
            $this->error_message = 'to parameter is required';
            return $this;
        }
        $this->callId = isset($options['callId']) ? $options['callId'] : uniqid('c_id_',true);
        $this->channelId = isset($options['channelId']) ? $options['channelId'] : uniqid('f_ch_id_',true);
        $this->otherChannelId = isset($options['otherChannelId']) ? $options['otherChannelId'] : uniqid('o_ch_id_',true);
        $this->from = $from;
        $this->to = $to;
        $this->accountcode = isset($options['accountcode']) ? $options['accountcode'] : null;
        $this->async = isset($options['async']) ? $options['async'] : true;
        $this->earlyMedia = isset($options['earlyMedia']) ? $options['earlyMedia'] : true;
        $this->time_limit_secs = isset($options['time_limit_secs']) ? $options['time_limit_secs'] : 7200;
        $this->timeout_secs = isset($options['timeout_secs']) ? $options['timeout_secs'] : 30;
        $this->webhook_url = isset($options['webhook_url']) ? $options['webhook_url'] : null;
        $this->webhook_url_method = isset($options['webhook_url_method']) ? $options['webhook_url_method'] : 'post';
        $this->from_display_name = isset($options['from_display_name']) ? $options['from_display_name'] : $this->from;
        $this->pitch_shift = isset($options['pitch_shift']) ? $options['pitch_shift'] : '1';
        $this->record = isset($options['record']) ? $options['record'] : false;

        $client = new \GuzzleHttp\Client();

        $data = [
            'endpoint' =>      'Local/' .$this->to,
            'app'   =>         $options['app'],
            'channelId' =>      $this->channelId,
            'otherChannelId' =>  $this->otherChannelId,
            'variables' =>  [
                'CALLERID(num)'     =>  $from,
                'CALLERID(name)'    =>  $this->from_display_name,
               // 'PITCH_SHIFT(rx)'   =>  $this->pitch_shift,
            ]
        ];

        $res = $client->request('POST', 'http://18.220.166.7:8078/owg/ari/channels/create', [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'auth' => ['asterisk','asterisk4463'],
            'verify' => false,
            'json' => $data
        ]);
        if ($res->getStatusCode() === 200){
            $res_obj = json_decode($res->getBody()->getContents());
            $this->createdDate = Carbon::make($res_obj->creationtime)->toDateTimeString();

            if ($this->record === true){
                $this->recordingSٍٍtart([
                    'name' => $this->channelId,
                    'format' => 'wav',
                    'ifExists' => 'overwrite',
                ]);
            }

            $data = [
                'caller'    =>      $this->channelId,
                'timeout'   =>      'None'
            ];

            $res = $client->request('POST', 'http://18.220.166.7:8078/owg/ari/channels/'.$this->channelId.'/dial', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'auth' => ['asterisk','asterisk4463'],
                'verify' => false,
                'json' => $data
            ]);
        }


        return $this;

//        return [
//            'status' =>  $res->getReasonPhrase(),
//            'status_code' =>  $res->getStatusCode(),
//            'content' =>  $this,
//        ];

//        $options = [
//            'host' => '3.128.77.191',
//            'port' =>  5038,
//            'username' => 'Ownage_Spoof_API',
//            'secret' => '6xz47G3xpQXApxvTzyQYMMDd6sQqeQXw',
//            'connect_timeout' =>  10000,
//            'read_timeout' =>  10000,
//        ];
//
//        $client = new ClientImpl($options);
//        $client->open();
//
//        $originateAction = new OriginateActionCustom('Local/' .$this->to);
//        $originateAction->setActionID($this->callId);
//        $originateAction->setCallerId($this->from. ' <' .$this->from_display_name. '>');
//        $originateAction->setAccount($this->accountcode);
//        $originateAction->setAsync(true);
//        $originateAction->setEarlyMedia(true);
////        $originateAction->setApplication("BridgeWait");
////        $originateAction->setData("holding,participant,e(m)");
//        $originateAction->setApplication('Stasis');
//        $originateAction->setData('hello-world');
//        $originateAction->setChannelId($this->channelId);
//        $originateAction->setOtherChannelId($this->otherChannelId);
//        $originateAction->setTimeout($this->timeout_secs * 1000);
//        $action_response = $client->send($originateAction);


    }

    /**
     * @return array
     * @throws GuzzleException
     */
    public function hangupCall(): array
    {
        $client = new \GuzzleHttp\Client();
        $data = [
            'reason' => 'normal'
        ];
        $res = $client->request('DELETE', 'http://18.220.166.7:8078/owg/ari/channels/' .$this->channelId, [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'auth' => ['asterisk','asterisk4463'],
            'verify' => false,
            'json' => $data
        ]);

        return [
            'status' =>  $res->getReasonPhrase(),
            'status_code' =>  $res->getStatusCode(),
        ];
    }

    /**
     * @param string $audio_file
     * @param array $options
     * @return Playback
     * @throws GuzzleException
     */
    public function playbackSٍٍtart(string $audio_file, array $options){
        $options['channelId'] = $this->channelId;
        return new Playback($audio_file,'channel',$options);
    }

    /**
     * @param array $options
     * @return Recordings
     * @throws GuzzleException
     */
    public function recordingSٍٍtart(array $options){
        $snoop = $this->snoopStart();
        $options['channelId'] = $snoop->id;
        return new Recordings('channel',$options);
    }


    /**
     * @throws GuzzleException
     */
    public function stopMoh(): array
    {
        $client = new \GuzzleHttp\Client();
        $data = [];
        $res = $client->request('DELETE', 'http://18.220.166.7:8078/owg/ari/channels/'.$this->channelId.'/moh', [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'auth' => ['asterisk','asterisk4463'],
            'verify' => false,
            'json' => $data
        ]);
        return [
            'status' =>  $res->getReasonPhrase(),
            'status_code' =>  $res->getStatusCode(),
        ];
    }

    /**
     * @return mixed
     * @throws GuzzleException
     */
    public function snoopStart(){
        $options = [
            'spy'   =>  'in',
            'app'   =>  'ownage'
        ];
        $client = new \GuzzleHttp\Client();
        $res = $client->request('POST', 'http://18.220.166.7:8078/owg/ari/channels/'.$this->channelId.'/snoop', [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'auth' => ['asterisk','asterisk4463'],
            'verify' => false,
            'json' => $options
        ]);
        return json_decode($res->getBody()->getContents());
    }


    public function setVariableOnChannel($variable, $value)
    {
        $options = [
            'variable'   =>  $variable,
            'value'      =>  $value,
        ];
        $client = new \GuzzleHttp\Client();
        $res = $client->request('POST', 'http://18.220.166.7:8078/owg/ari/channels/'.$this->channelId.'/variable', [
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'auth' => ['asterisk','asterisk4463'],
            'verify' => false,
            'json' => $options
        ]);
        return [
            'status' =>  $res->getReasonPhrase(),
            'status_code' =>  $res->getStatusCode(),
        ];
    }

    public function spoofCall(){

    }

}
