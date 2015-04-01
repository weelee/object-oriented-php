<?php

class JsonHeader
{
  public $data;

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
 
  public function returnJson ($returndata = null)
  {
    if ($returndata == null)
    {  
      $returndata = $this->data;
    }

    header('Content-Type: application/json');
    echo json_encode ($returndata);
    
    exit ();
  }

}

?>