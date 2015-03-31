<?php

require_once ("class/FileIO.php*");

class Logger implements FileIO
{
  private $stringLogFilename = "logfile.txt";
  private $handler;

  public function __construct ($logFilename = null)
  {
    if ($logFilename != null)
    {
      $this->stringLogFilename = $logFilename;
    }
  }

  public function __destruct ()
  {
    
  }
 
  public function whatAmI ()
  {
    echo __CLASS__;
  }

  private function isLogFileWritable ()
  {
    if (is_writable ($this->stringLogFilename))
    {
      return true;
    }
    else
    {
      return false;
    }
  }

  private function doesLogFileExist ()
  {
    if (file_exists ($this->stringLogFilename))
    {
      return true;
    }
    else
    {
      return false;
    }
  }

  private function openLogFileForAppending ()
  {
    if (!$this->handler = fopen ($this->stringLogFilename, 'a'))
    {
      return false;
    }
  }

  private function appendToLogFile ($content)
  {
    fwrite ($this->handler, $content . PHP_EOL);
  }

  private function closeLogFile ()
  {
    fclose ($this->handler);
  }

  public function __toString ()
  {
    return $this->getProperty();
  }

  public function write ($content, $boolIncludeTimestamp = true)
  {
    $this->openLogFileForAppending ();
    
    if ($this->handler != false)
    {
      if ($boolIncludeTimestamp == true)
      {
        $content = date ("Ymd.His ") . $content;
      }
      $this->appendToLogFile ($content);
      $this->closeLogFile ();
    }
    else
    {
      return false;
    }
  }

}

?>