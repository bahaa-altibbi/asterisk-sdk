<?php
declare(strict_types=1);


namespace Marayshi\Voip\Classes;


use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * @property mixed voipSdkObject
 * @property  Client restApi
 */
class Bridges
{
    /**
     * Bridges constructor.
     */
    public function __construct($voipSdkObject = null){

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
            $response = $this->restApi->request('GET', 'bridges');
            return json_decode($response->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param null $type
     * @param null $bridgeId
     * @param null $name
     */
    public function create($type = null, $bridgeId = null, $name = null)
    {
        try {
            $bridge_id = $bridgeId ?: uniqid('b_id_',true);
            $response = $this->restApi->request('POST', 'bridges', [
                'json' => [
                    'bridgeId'  =>  $bridge_id,
                    'type'      =>  $type ?? 'mixing',
                    'name'      =>  $name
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
     * @param $bridgeId
     * @return false|mixed
     */
    public function show($bridgeId){
        try {
            return json_decode($this->restApi->request('GET', 'bridges/'.$bridgeId)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $bridgeId
     * @return false
     */
    public function destroy($bridgeId): bool
    {
        try {
            $this->restApi->request('DELETE', 'bridges/' .$bridgeId);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $bridgeId
     * @param $channel
     * @param array $options
     * @return bool
     */
    public function addChannel($bridgeId, $channel, array $options = []): bool
    {
        try {
            $this->restApi->request('POST', 'bridges/' .$bridgeId. '/addChannel', [
                'query' => [
                    'channel'   =>  $channel,
                    'role'      => $options['role'] ?? 'participant',
                    'absorbDTMF'      => $options['absorbDTMF'] ?? false,
                    'mute'      => $options['mute'] ?? false,
                    'inhibitConnectedLineUpdates'      => $options['inhibitConnectedLineUpdates'] ?? false,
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
     * @param $bridgeId
     * @param $channel
     * @return bool
     */
    public function removeChannel($bridgeId, $channel): bool
    {
        try {
            $this->restApi->request('POST', 'bridges/' .$bridgeId. '/removeChannel', [
                'json' => [
                    'channel'   =>  $channel,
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
     * @param string $bridgeId
     * @param string $mohClass
     * @return bool
     */
    public function startMoh(string $bridgeId, string $mohClass = 'default'): bool
    {
        try {
            $this->restApi->request('POST', 'bridges/'.$bridgeId.'/moh',[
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
     * @param $bridgeId
     * @return bool
     */
    public function stopMoh($bridgeId): bool
    {
        try {
            $this->restApi->request('DELETE','bridges/'.$bridgeId.'/moh');
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $bridgeId
     * @param string $media ex. sound:, recording:, number:, digits:, characters:, and tone: URI's are supported
     * @param array $options
     * @return mixed
     */
    public function play(string $bridgeId, string $media, array $options = [])
    {
        try {
            $response = $this->restApi->request('POST', 'bridges/' .$bridgeId .'/play?media='.$media, [
                'json' => [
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
     * @param string $bridgeId
     * @param string $name
     * @param string $format
     * @param array $options ex. maxDurationSeconds, maxSilenceSeconds, ifExists = fail, overwrite, append, beep, terminateOn = none, any, *, #
     * @return mixed
     */
    public function record(string $bridgeId, string $name,string $format, array $options = [])
    {
        try {
            $response = $this->restApi->request('POST', 'bridges/' .$bridgeId .'/record', [
                'json' => [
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
     * @param string $playbackId
     * @return bool
     */
    public function playbackSٍٍtop(string $playbackId){
        try {
            $this->restApi->request('DELETE', 'playbacks/' .$playbackId, [
                'json' => []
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
     * @param string $playbackId
     * @param string $operation
     * @return bool
     */
    public function playbackControl(string $playbackId, string $operation): bool
    {
        try {
            $this->restApi->request('POST', 'playbacks/' .$playbackId.'/control', [
                'json' => [
                    'operation' =>  $operation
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
}
