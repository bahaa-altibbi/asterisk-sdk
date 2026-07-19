<?php
declare(strict_types=1);

namespace Marayshi\Voip\Classes;

use Exception;
use GuzzleHttp\Exception\GuzzleException;

/**
 */
class Recordings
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
                return false;
            }
          //      throw new Exception('Missing PestObject or empty string', 503);

            $this->voipSdkObject = $voipSdkObject;
            $this->restApi = $voipSdkObject->ariEndpoint;

        } catch (Exception $exception) {
            die('Exception raised: ' . $exception->getMessage() . "\nFile: " . $exception->getFile() . "\nLine: " . $exception->getLine());
        }
    }

    /**
     * @param null $action
     * @param null $recordingName
     * @param null $destinationRecording
     * @return false|mixed
     */
    private function stored($action = NULL, $recordingName = NULL, $destinationRecording = NULL)
    {
        try {

            $uri = 'recordings/stored';

            if (is_null($action))
                throw new Exception('action not specified or is null', 503);

            switch ($action) {
                case 'show':
                case 'list':
                    $uri .= (!is_null($recordingName)) ? '/' . $recordingName : '';
                    $result = $this->restApi->request('GET', $uri);
                    break;
                default:
                    if (is_null($recordingName))
                        throw new Exception('recording name not specified or is null', 503);

                    $uri .= '/' . $recordingName;

                    switch ($action) {
                        case 'delete':
                            $result = $this->restApi->request('DELETE', $uri);
                            break;
                        case 'copy':
                            if (is_null($destinationRecording))
                                throw new Exception('destination recording name not specified or is null', 503);
                            $uri .= '/copy';
                            $result = $this->restApi->request('POST', $uri, [
                                'json' => [
                                    'destinationRecordingName' => $destinationRecording
                                ]
                            ]);
                            break;
                        case 'file':
                            $uri .=  '/file';
                            $result = $this->restApi->request('GET', $uri);
                            return $result->getBody()->getContents();
                            break;
                        default:
                            throw new Exception('unknown action specified', 503);
                            break;
                    }
                    break;
            }

            return json_decode($result->getBody()->getContents());

        } catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }catch (Exception $exception){
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }

    public function list()
    {
        return $this->stored('show');
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function show($recordingName = NULL)
    {
        return $this->stored('show', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function delete($recordingName = NULL)
    {
        return $this->stored('delete', $recordingName);
    }

    /**
     * @param null $recordingName
     * @param null $destinationRecordingName
     * @return false|mixed
     */
    public function copy($recordingName = NULL, $destinationRecordingName = NULL)
    {
        return $this->stored('copy', $recordingName, $destinationRecordingName);
    }

    /**
     * @param $recordingName
     * @return false|mixed
     */
    public function getStoredFile($recordingName)
    {
        return $this->stored('file', $recordingName);
    }

    /**
     * @param null $action
     * @param null $recordingName
     * @return false|mixed
     */
    private function live($action = NULL, $recordingName = NULL)
    {
        try {

            $uri = 'recordings/live';

            if (is_null($action))
                throw new Exception('action not specified or is null', 503);

            switch ($action) {
                case 'show':
                    $uri .= (!is_null($recordingName)) ? '/' . $recordingName : '';
                    $result = $this->restApi->request('GET', $uri);
                    break;
                default:
                    if (is_null($recordingName))
                        throw new Exception('recording name not specified or is null', 503);

                    $uri = 'recordings/live/' . $recordingName;
                    $postData = [];

                    switch ($action) {
                        case 'start':
                            throw new Exception('Starting a recording is done via channels interface - have you forgotten?', 503);
                            break;
                        case 'stop':
                            $uri .= '/stop';
                            $result = $this->restApi->request('POST' ,$uri, $postData);
                            break;
                        case 'discard':
                            $result = $this->restApi->request('DELETE' ,$uri, $postData);
                            break;
                        case 'pause':
                            $uri .= '/pause';
                            $result = $this->restApi->request('POST' ,$uri, $postData);
                            break;
                        case 'unpause':
                            $uri .= '/pause';
                            $result = $this->restApi->request('DELETE' ,$uri);
                            break;
                        case 'mute':
                            $uri .= '/mute';
                            $result = $this->restApi->request('POST' ,$uri, $postData);
                            break;
                        case 'unmute':
                            $uri .= '/mute';
                            $result = $this->restApi->request('DELETE' ,$uri);
                            break;
                        default:
                            throw new Exception('unknown action specified', 503);
                            break;
                    }
                    break;
            }

            return json_decode($result->getBody()->getContents());

        }catch (GuzzleException $exception) {
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }catch (Exception $exception){
            $this->voipSdkObject->lastcode = $exception->getCode();
            $this->voipSdkObject->lasterror = $exception->getMessage();
            $this->voipSdkObject->lasttrace = $exception->getTraceAsString();
            return false;
        }
    }


    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_list($recordingName = NULL)
    {
        return $this->live('show', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_stop_n_discard($recordingName = NULL)
    {
        return $this->live('discard', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_stop_n_store($recordingName = NULL)
    {
        return $this->live('stop', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_pause($recordingName = NULL)
    {
        return $this->live('pause', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_unpause($recordingName = NULL)
    {
        return $this->live('unpause', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function live_mute($recordingName = NULL)
    {
        return $this->live('mute', $recordingName);
    }

    /**
     * @param null $recordingName
     * @return false|mixed
     */
    public function  live_unmute($recordingName = NULL)
    {
        return $this->live('unmute', $recordingName);
    }
}
