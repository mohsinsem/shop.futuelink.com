<?php
class DhruFusion
{
    function action($action, $apiKey, $userName, $url, $arr = array())
    {
        if (strpos($url, ".php") === false){
            $url = $url . '/api/index.php';
        }
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array('username' => $userName, 'apiaccesskey' => $apiKey,'requestformat' => 'JSON', 'action' => $action)
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return (json_decode($response, true));
    }
}
?>