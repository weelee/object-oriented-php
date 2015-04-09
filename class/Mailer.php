<?php

class Mailer
{
  private $_mime;
  private $_content_type;
  
  private $header;
  private $valid_header_keys;

  public function __construct ($rich = true)
  {
    if ($rich == true)
    {
      $this->_mime = "MIME-Version: 1.0";
      $this->_content_type = "Content-Type: text/html; charset=UTF-8";
    }
    else
    {
      $this->_mime = null;
      $this->_content_type = null;
    }

    $this->valid_header_keys = array (
      "From",
      "Reply-To",
      "CC",
    /* "MIME-Version",
      "Content-Type", */
    );
  }

  public function __destruct ()
  {
    
  }

  public function __toString ()
  {
    return $this->getProperty();
  }

  private function build_header_string ($header_array, $rich = true)
  {
    $this->header = "";

    foreach ($header_array as $key => $value)
    {
      if (in_array ($key, $this->valid_header_keys))
      {
        $this->header .= $key . ": " . strip_tags ($value) . "\r\n";
      }
    }

    if ($rich == true)
    {
      if ($this->_mime != null)
      {
        $this->header .= $this->_mime . "\r\n";
      }

      if ($this->_content_type != null)
      {
        $this->header .= $this->_content_type . "\r\n";
      }
    }

  }

  public function send ($to, $subject, $message, $header = null, $rich = true)
  {
    if ($header != null && is_array ($header))
    {
      $this->build_header_string ($header, $rich);
    }

    if (mail ($to, $subject, $message, $this->header))
    {
      return true;
    }
    else
    {
      return false;
    }
  }

}

?>