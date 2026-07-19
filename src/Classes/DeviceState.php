<?php

namespace Marayshi\Voip\Classes;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 *
 */
class DeviceState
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

    public function list(){
        try {
            $response = $this->restApi->request('GET', 'deviceStates');
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $deviceName
     * @return false|mixed
     */
    public function show(string $deviceName){
        try {
            return json_decode($this->restApi->request('GET', 'deviceStates/' . $deviceName)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param string $deviceName
     * @param string $deviceState
     * @return bool
     */
    public function changeState(string $deviceName, string $deviceState): bool
    {
        try {
            $this->restApi->request('PUT', 'deviceStates/'.$deviceName, [
                'query' => [
                    'deviceState'    =>  $deviceState,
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

    public function deleteState(string $deviceName): bool
    {
        try {
            $this->restApi->request('DELETE', 'deviceStates/'.$deviceName);
            return true;
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

}
