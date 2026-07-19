<?php


namespace Marayshi\Voip;


use React\EventLoop\Loop;
use Evenement\EventEmitter;
use Exception;
use Marayshi\Voip\Classes\Bridges;
use Marayshi\Voip\Classes\Channels;
use Marayshi\Voip\Classes\Playback;
use Marayshi\Voip\Classes\Applications;
use function Ratchet\Client\connect;

/**
 * Class VoipSdks
 * @property Channels channels
 * @package Ownagelabs\Voip\Classes
 */
class VoipSdk
{
    public $configuration;
    public $ariEndpointURL;
    public $stasisLoop;
    public $stasisClient;
    public $stasisEvents;
    public $stasisLogger;
    public $lasterror;
    public $lastcode;
    public $ariEndpoint;


    /**
     * VoipSdk constructor.
     * @param $application
     * @param array $config
     */
    public function __construct(array $config, $application = null)
    {
        try {

            $this->configuration = $config;

            $this->debug = $this->configuration['debug'] ?? 0;
            $this->logfile = 'console';

             $this->connect(
                $this->configuration['username'],
                $this->configuration['password'],
                $application,
                $this->configuration['host'],
                $this->configuration['port'],
                $this->configuration['endpoint'],
                $this->configuration['transport'],
                $this->configuration['protocol']);
             return $this;
        }catch (Exception $e){
            die('Exception raised: ' . $e->getMessage() . "\nFile: " . $e->getFile() . "\nLine: " . $e->getLine());
        }
    }

    /**
     * @param $username
     * @param $password
     * @param $application
     * @param $host
     * @param $port
     * @param $endpoint
     * @param $transport
     * @param $protocol
     * @return bool
     */
    private function connect($username, $password, $application, $host, $port, $endpoint, $transport, $protocol): bool
    {
 //       try {

            $this->stasisLoop = Loop::get();
//            $this->stasisLogger = new Logger("voipsdk");
//            $this->stasisLogger->pushHandler(new StreamHandler('php://output'));
            if ($this->debug) $this->stasisLogger->debug('Initializing WebSocket Information');

            $this->ariEndpointURL = $protocol . '://' . $host . ':' . $port . $endpoint.'/';

            $this->ariEndpoint = new \GuzzleHttp\Client([
                'base_uri' => $this->ariEndpointURL,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'auth' => [$username, $password],
                'verify' => false,
            ]);


           $this->stasisClient = connect(
                $transport . '://' . $host . ':' . $port . $endpoint . '/events?api_key=' . $username . ':' . $password . '&app=' . $application,
                [],
                [],
                $this->stasisLoop
            );



//        $this->stasisLoop->run();

          //  $this->stasisClient = unwrapReadable($promiss);

//            if ($this->debug) $this->stasisLogger->debug('Initializing Stasis Event Emitter');

            //   $this->stasisLoop->run();


            $this->stasisEvents = new EventEmitter();

            return true;

//        }
//        catch (Exception $e){
//            die('Exception raised: ' . $e->getMessage() . "\nFile: " . $e->getFile() . "\nLine: " . $e->getLine());
//        }
    }

    /**
     * @return false|Channels
     */
    public function channels(){
        try {
            if (!isset($this->channels)) {
                $this->channels = new Channels($this);
//                if ($this->debug) $this->stasisLogger->debug('channels class had been initiated');
            }
            return $this->channels;

        } catch (Exception $e) {
//            if ($this->debug) $this->stasisLogger->debug('channels has failed initialization');
            $this->lasterror = 'channels class failed to initialize properly';
            return FALSE;
        }

    }

    /**
     * @return false|bridges
     */
    public function bridges()
    {
        try {
            if (!isset($this->bridges)) {
                $this->bridges = new bridges($this);
//                if ($this->debug) $this->stasisLogger->debug('bridges class had been initiated');
            }

            return $this->bridges;
        } catch (Exception $e) {
//            if ($this->debug) $this->stasisLogger->debug('bridges has failed initialization');
            $this->lasterror = 'bridges class failed to initialize properly';

            return FALSE;
        }
    }

    public function playback()
    {
        try {
            if (!isset($this->playbacks)) {
                $this->playbacks = new Playback($this);
//                if ($this->debug) $this->stasisLogger->debug('playbacks class had been initiated');
            }

            return $this->playbacks;
        } catch (Exception $e) {
//            if ($this->debug) $this->stasisLogger->debug('playbacks has failed initialization');
            $this->lasterror = 'playbacks class failed to initialize properly';

            return FALSE;
        }
    }

    public function applications(){
        try {
            if (!isset($this->channels)) {
                $this->channels = new Applications($this);
//                if ($this->debug) $this->stasisLogger->debug('applications class had been initiated');
            }
            return $this->channels;

        } catch (Exception $e) {
//            if ($this->debug) $this->stasisLogger->debug('applications has failed initialization');
            $this->lasterror = 'applications class failed to initialize properly';
            return FALSE;
        }

    }
}
