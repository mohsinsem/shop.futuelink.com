<?php
class API
{
	var $objCurl;
    function doAction($toDo, $uName, $apiKey, $url, $parameters = array())
    {
		if (is_string($toDo))
		{
			if (is_array($parameters))
			{
				$parameters['uName'] = $uName;
				$parameters['apiKey'] = $apiKey;
				$parameters['action'] = $toDo;
				$this->objCurl = curl_init();
				curl_setopt( $this->objCurl, CURLOPT_HEADER, false );
				curl_setopt( $this->objCurl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
				@curl_setopt( $this->objCurl, CURLOPT_FOLLOWLOCATION, true );
				curl_setopt( $this->objCurl, CURLOPT_RETURNTRANSFER, true );
				if( is_array( $parameters ) ):
					$vars = implode( '&', $parameters);
				endif;
				curl_setopt( $this->objCurl, CURLOPT_URL, $url.'/inv_api/');
				curl_setopt( $this->objCurl, CURLOPT_POST, true );
				curl_setopt( $this->objCurl, CURLOPT_POSTFIELDS, $parameters);
				$response = curl_exec( $this->objCurl );
                if (curl_errno($this->objCurl) != CURLE_OK)
                {
					curl_error($this->objCurl);
					curl_close($this->objCurl);
//                    $this->APIError = 'API Communication error: ' . curl_error($this->objCurl);
                }
				else
				{
					curl_close($this->objCurl);
					return (json_decode($response, true));
				}
			}
		}
    }
    function doAction_Other($url, $parameters = array())
    {
		if (is_array($parameters))
		{
			$this->objCurl = curl_init();
			curl_setopt($this->objCurl, CURLOPT_HEADER, false );
			curl_setopt($this->objCurl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
			@curl_setopt($this->objCurl, CURLOPT_FOLLOWLOCATION, true );
			curl_setopt($this->objCurl, CURLOPT_RETURNTRANSFER, true );
			if(is_array($parameters)):
				$vars = implode('&', $parameters);
			endif;
			curl_setopt($this->objCurl, CURLOPT_URL, $url);
			curl_setopt($this->objCurl, CURLOPT_POST, true );
			curl_setopt($this->objCurl, CURLOPT_POSTFIELDS, $parameters);
			curl_exec($this->objCurl);
			/*
			$response = curl_exec( $this->objCurl );
            if (curl_errno($this->objCurl) != CURLE_OK)
            {
				curl_error($this->objCurl);
				curl_close($this->objCurl);
            }
			else
			{
				curl_close($this->objCurl);
				return (json_decode($response, true));
			}*/
		}
    }
}