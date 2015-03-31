<?php

require_once ("FileIO.php");

class Logger extends FileIO
{
  private $logfile;

  public function __construct ($logFilename = null)
  {
    if ($logFilename == null)
    {
      $logFilename = "logfile.txt";
    }

    $this->logfile = new FileIO ($logFilename);
  }

  public function __destruct ()
  {
    
  }
 
  public function whatAmI ()
  {
    echo __CLASS__;
  }

  public function __toString ()
  {
    return $this->getProperty();
  }

  public function write ($content, $boolIncludeTimestamp = true)
  {
    if ($boolIncludeTimestamp == true)
    {
      $content = date ("Ymd.His ") . $content;
    }
    $this->logfile->append ($content);
  }

}

?>