<?php

namespace Marayshi\Voip\Classes;

use Exception;
use GuzzleHttp\Exception\GuzzleException;

class Applications
{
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
            $response = $this->restApi->request('GET', 'applications');
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    public function show(string $app){
        try {
            return json_decode($this->restApi->request('GET', 'applications/' . $app)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    public function subscription(string $app,string $channelId){
        try {
            return json_decode($this->restApi->request('POST', 'applications/' . $app. '/subscription',[
                'query' =>  [
                    'eventSource'      =>      $channelId,
                ]
            ])->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

}
