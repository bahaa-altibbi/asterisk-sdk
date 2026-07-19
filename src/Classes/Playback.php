<?php


namespace Marayshi\Voip\Classes;


use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Class Playback
 * @property mixed|string playbackId
 * @property string channelId
 * @property mixed bridgeId
 * @package Ownagelabs\Voip\Classes
 */
class Playback
{
    /**
     * Channels constructor.
     * @param null $voipSdkObject
     */
    public function __construct($voipSdkObject = null)
    {
        try {
            if (is_null($voipSdkObject)){
                $this->voipSdkObject->lasterror = 'voipSdkObject Is Null';
                throw new Exception('Missing PestObject or empty string', 503);
            }


            $this->voipSdkObject = $voipSdkObject;
            $this->restApi = $voipSdkObject->ariEndpoint;

        } catch (Exception $exception) {
            die('Exception raised: ' . $exception->getMessage() . "\nFile: " . $exception->getFile() . "\nLine: " . $exception->getLine());
        }
    }

    public function show(string $playbackId){
        try {
            return json_decode($this->restApi->request('GET', 'playbacks/' . $playbackId)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $playbackId
     */
    public function playbackSٍٍtop(string $playbackId)
    {
        try {
            $this->restApi->request('DELETE', 'playbacks/' . $playbackId);
            return true;
        } catch (Exception $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }
}
