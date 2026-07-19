<?php
declare(strict_types=1);

namespace Marayshi\Voip\Classes;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Class Channels
 * @property mixed voipSdkObject
 * @property  Client restApi
 * @package Ownagelabs\Voip\Classes
 */
class Channels
{
    /**
     * Channels constructor.
     * @param null $voipSdkObject
     */
    public function __construct($voipSdkObject = null)
    {
        try {

            if (is_null($voipSdkObject))
                throw new Exception('Missing PestObject or empty string', 503);

            $this->voipSdkObject = $voipSdkObject;
            $this->restApi = $voipSdkObject->ariEndpoint;

        } catch (Exception $exception) {
            die('Exception raised: ' . $exception->getMessage() . "\nFile: " . $exception->getFile() . "\nLine: " . $exception->getLine());
        }
    }

    /**
     * @return false|mixed
     */
    public function list(){
        try {
            $response = $this->restApi->request('GET', 'channels');
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $to
     * @param string $callerid_num
     * @param array $options
     * @return false|mixed
     */
    public function originate(string $endpoint, string $app, array $options = [])
    {
        try {
            $response = $this->restApi->request('POST', 'channels', [
                'query' => [
                    'endpoint'  =>      $endpoint,
                    'app'       =>      $app,
                    'appArgs'   =>      $options['appArgs'] ?? null,
                    'channelId' =>      $options['channelId'] ?? null,
                    'callerId'  =>      $options['callerid_name']." <".$options['callerid_num'].">",
                    "timeout"   =>      $options['timeout'] ?? 30,
                    'formats'   => $options['formats'] ?? 'ulaw',
                    'otherChannelId'   => $options['otherChannelId'] ?? null,
                    'originator'   => $options['originator'] ?? null,
                ],
                'json' => [
                    'variables' =>  [
                        'CALLERID(num)'     =>  $options['callerid_num'] ?? "",
                        'CALLERID(name)'    =>  $options['callerid_name'] ?? ""
                    ]
                ],
            ]);
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $endpoint
     * @param string $app
     * @param array $options
     * @return false|mixed
     */
    public function create(string $endpoint, string $app, array $options =[])
    {
        $extra_variable = $options['variables'] ?? [];
        $variables =   [
            'call_id'     =>  $options['call_id'] ?? uniqid("call_",true),
            'CALLERID(num)'     =>  $options['callerid_num'] ?? "",
            'CALLERID(name)'    =>  $options['callerid_name'] ?? "",
        ];

        try {
            $response = $this->restApi->request('POST', 'channels/create', [
                'query' =>  [
                    'endpoint'      =>      $endpoint,
                    'app'           =>         $app,
                    'appArgs'   => $options['appArgs'] ?? null,
                    'channelId'   => $options['channelId'] ?? null,
                    'otherChannelId'   => $options['otherChannelId'] ?? null,
                    'originator'   => $options['originator'] ?? null,
                    'formats'   => $options['formats'] ?? null,
                ],
                'json' => [
                    'variables' => array_merge($variables,$extra_variable)
                ],
            ]);
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @return false|mixed
     */
    public function show(string $channelId){
        try {
            return json_decode($this->restApi->request('GET', 'channels/' . $channelId)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param null $reason
     * @return bool
     */
    public function deleteChannel($channelId, $reason=null): bool
    {
        try {
            $this->restApi->request('DELETE', 'channels/'.$channelId, [
                'json' => [
                    'reason'   =>  $reason ?? 'normal',
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param array $options
     * @return bool
     */
    public function continueInDialplan($channelId, $options = []): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/continue', [
                'json' => [
                    'context'   =>  $options['context'],
                    'extension'   =>  $options['extension'],
                    'priority'   =>  $options['priority'] ?? 1,
                    'label'   =>  $options['label'] ?? '',
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param $app
     * @param array $options ex. appArgs
     * @return bool
     */
    public function move($channelId, $app, $options = []): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/move', [
                'json' => [
                    'app'   =>  $app,
                    'appArgs'   =>  $options['appArgs'],
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param $endpoint
     * @return bool
     */
    public function redirect($channelId, $endpoint): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/redirect', [
                'json' => [
                    'endpoint'   =>  $endpoint,
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function answer($channelId): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/answer');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function ring($channelId): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/ring');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function ringStop($channelId): bool
    {
        try {
            $this->restApi->request('DELETE', 'channels/'.$channelId.'/ring');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param int $dtmf
     * @param array $options ex. before, between, duration, after
     * @return bool
     */
    public function sendDTMF(string $channelId, string $dtmf, array $options = []): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/dtmf',[
                'json'  =>  [
                    'dtmf'   =>  $dtmf,
                    'before'   =>  $options['before'] ?? '',
                    'between'   =>  $options['between'] ?? '',
                    'duration'   =>  $options['duration'] ?? '',
                    'after'   =>  $options['after'] ?? '',
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param string $direction
     * @return bool
     */
    public function mute(string $channelId, string $direction='both'): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/mute', [
                'json' => [
                    'direction' =>  $direction
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param string $direction
     * @return bool
     */
    public function unmute($channelId, $direction='both'): bool
    {
        try {
            $this->restApi->request('DELETE','channels/'.$channelId.'/mute', [
                'json' => [
                    'direction' =>  $direction
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @return bool
     */
    public function hold(string $channelId): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/hold');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function unhold($channelId): bool
    {
        try {
            $this->restApi->request('DELETE','channels/'.$channelId.'/hold');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param string $mohClass
     * @return bool
     */
    public function startMoh(string $channelId, string $mohClass = 'default'): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/moh',[
                'json'  =>  [
                    'mohClass' =>  $mohClass
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function stopMoh($channelId): bool
    {
        try {
            $this->restApi->request('DELETE','channels/'.$channelId.'/moh');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @return bool
     */
    public function startSilence(string $channelId): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/silence');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @return bool
     */
    public function stopSilence($channelId): bool
    {
        try {
            $this->restApi->request('DELETE','channels/'.$channelId.'/silence');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param string $media ex. sound:, recording:, number:, digits:, characters:, and tone: URI's are supported
     * @param array $options
     * @return mixed
     */
    public function play(string $channelId, string $media, array $options = [])
    {
        try {
            $response = $this->restApi->request('POST', 'channels/' .$channelId .'/play', [
                'json' => [
                    'media' => $media,
                    'lang'  =>  $options['lang'] ?? 'en',
                    'offsetms'  =>  $options['offsetms'] ?? 0,
                    'skipms'  =>  $options['skipms'] ?? 3000,
                    'playbackId'  =>  $options['playbackId'] ?? '',
                ]
            ]);
            return json_decode($response->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param string $name
     * @param string $format
     * @param array $options ex. maxDurationSeconds, maxSilenceSeconds, ifExists = fail, overwrite, append, beep, terminateOn = none, any, *, #
     * @return mixed
     */
    public function record(string $channelId, string $name,string $format, array $options = [])
    {
        try {
            $response = $this->restApi->request('POST', 'channels/' .$channelId .'/record', [
                'query' => [
                    'name' => $name,
                    'format' => $format,
                    'maxDurationSeconds'  =>  $options['maxDurationSeconds'] ?? 0,
                    'maxSilenceSeconds'  =>  $options['maxSilenceSeconds'] ?? 0,
                    'ifExists'  =>  $options['ifExists'] ?? 'fail',
                    'beep'  =>  $options['beep'] ?? false,
                    'terminateOn'  =>  $options['terminateOn'] ?? 'none',
                ]
            ]);
            return json_decode($response->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param $variable
     * @return false|mixed
     */
    public function getChannelVar($channelId, $variable){
        try {
            $response = $this->restApi->request('GET', 'channels/'.$channelId.'/variable', [
                'query' => [
                    'variable'    =>  $variable,
                ]
            ]);
            return json_decode($response->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param $variable
     * @param $value
     * @return bool
     */
    public function setChannelVar($channelId, $variable, $value): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/variable', [
                'query' => [
                    'variable'    =>  $variable,
                    'value'    =>  $value,
                ]
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $channelId
     * @param string $app
     * @param array $options ex. spy =[none, both, out, in] , whisper=[none, both, out, in], appArgs, snoopId
     * @return false|mixed
     */
    public function snoopChannel($channelId, string $app, array $options = [])
    {
        try {
            $response=$this->restApi->request('POST', 'channels/'.$channelId.'/snoop', [
                'query' => [
                    'app'    =>  $app,
                    'spy'    =>  $options['spy'] ?? 'none',
                    'whisper'    =>  $options['whisper'] ?? 'none',
                    'appArgs'    =>  $options['appArgs'] ?? '',
                    'snoopId'    =>  $options['snoopId'] ?? '',
                ]
            ]);
            return json_decode($response->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $channelId
     * @param int $timeout ex. [Min: 0; Max: None]
     * @return bool
     */
    public function dial(string $channelId,string $callerChannelId, $timeout = 'None'): bool
    {
        try {
            $this->restApi->request('POST', 'channels/'.$channelId.'/dial',[
                'query' =>  [
                    'caller'    =>  $callerChannelId,
                    'timeout'   =>  $timeout
                ],
            ]);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    public function externalMedia(string $channelId,string $app, $external_host,$format,$data='',$variables=[])
    {
        try {
            $response = $this->restApi->request('POST', 'channels/externalMedia',[
                'query' =>  [
                    'channelId'    =>  $channelId,
                    'app'   =>  $app,
                    'external_host'   =>  $external_host,
                    'format'   =>  $format,
                    'data'   =>  $data,
                ],
                'json' => [
                    'variables' => $variables
                ],
            ]);
            return json_decode($response->getBody()->getContents());

        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }
}
