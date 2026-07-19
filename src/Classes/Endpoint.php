<?php

namespace Marayshi\Voip\Classes;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 *
 */
class Endpoint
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
            $response = $this->restApi->request('GET', 'endpoints');
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $to
     * @param $from
     * @param $body
     * @return bool
     */
    public function sendMessage($to, $from, $body): bool
    {
        try {
            $response = $this->restApi->request('PUT', 'endpoints/sendMessage',[
                'query' => [
                    'to'    =>  $to,
                    'from'    =>  $from,
                    'body'    =>  $body,
                ]
            ]);
            return true;
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $tech
     * @return false|mixed
     */
    public function listByTech($tech){
        try {
            $response = $this->restApi->request('GET', 'endpoints/'.$tech);
            return json_decode($response->getBody()->getContents());
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $tech
     * @param $resource
     * @return false|mixed
     */
    public function show($tech, $resource){
        try {
            return json_decode($this->restApi->request('GET', 'endpoints/' . $tech.'/'.$resource)->getBody()->getContents());
        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    /**
     * @param $from
     * @param $body
     * @param $tech
     * @param $resource
     * @return bool
     */
    public function sendMessageToEndpoint($from, $body, $tech, $resource): bool
    {
        try {
            $response = $this->restApi->request('PUT', 'endpoints/'. $tech.'/'.$resource.'/sendMessage',[
                'query' => [
                    'from'    =>  $from,
                    'body'    =>  $body,
                ]
            ]);
            return true;
        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }
}
