<?php

class JsonHeader
{
  private $strWhatAmI = "Class JsonHeader";
  public $data;

  public function __construct ()
  {

  }
 
  public function whatAmI ()
  {
    echo $this->strWhatAmI;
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