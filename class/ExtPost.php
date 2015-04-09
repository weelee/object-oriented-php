<?php

class ExtPost
{
  private $_url;
  private $_response;

  public function __construct ()
  {

  }

  public function __destruct ()
  {
    
  }

  public function __toString ()
  {
    return $this->getProperty();
  }

  private function prep_data ($data)
  {
    $postdata = "";

    foreach ($_POST as $key => $value)
    {
      $postdata .= $key . "=" . urlencode ($value) . "&";
    }
    rtrim ($postdata, "&");

    return $postdata;
  }

  private function extractPageText ($raw_text)
  {
    /* Get the file's character encoding from a <meta> tag */
    preg_match ('@<meta\s+http-equiv="Content-Type"\s+content="([\w/]+)(;\s+charset=([^\s"]+))?@i', $raw_text, $matches);
    @$encoding = $matches[3];
     
    /* Convert to UTF-8 before doing anything else */
    $utf8_text = iconv ($encoding, "utf-8", $raw_text);
     
    /* Strip HTML tags and invisible text */
    $utf8_text = strip_tags ($utf8_text);
     
    /* Decode HTML entities */
    $utf8_text = html_entity_decode ($utf8_text, ENT_QUOTES, "UTF-8");

    return  $utf8_text;
  }

  public function post ($postdata, $posturl)
  {
    $extpost = curl_init ();
    curl_setopt ($extpost, CURLOPT_URL, $posturl);
    curl_setopt ($extpost, CURLOPT_POST, count ($postdata));
    curl_setopt ($extpost, CURLOPT_POSTFIELDS, $this->prep_data ($postdata));     
    $result = curl_exec ($extpost);
    $curl_error_no = curl_errno ($extpost);
    $curl_error = curl_error ($extpost); 
    curl_close ($extpost);

    $cleanout = ob_get_clean ();
    $this->_response = null;

    if ($curl_error_no > 0) 
    {
      $this->_response = array
      (
        "message" => $curl_error,
        "type" => "ERROR",
        "code" => $curl_error_no,
      ); 
    } 
    else 
    {
      if (empty ($result)) 
      { 
        $this->_response = array
        (
          "message" => $this->extractPageText ($cleanout),
          "type" => "CURL NOTICE"
        );   
      } 
      else 
      { 
        $this->_response = array
        (
          "message" => $this->extractPageText ($cleanout),
          "type" => "NOTICE"
        );   
      }
    }
  }

  public function result ($json = true)
  {
    $returnval = null;

    if ($json == true)
    {
      $returnval = json_decode (json_encode ($this->_response));
    }
    else
    {
      $returnval = $this->_response;
    }

    return $returnval;
  }

}

?>