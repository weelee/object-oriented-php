<?php

class FileIO
{
  private $ioFilename;
  private $ioFileHandler;
  private $ioFileMode;

  public static $ioFileMode = [
    "r", 
    "r+", 
    "w", 
    "w+", 
    "a", 
    "a+", 
    "x", 
    "x+", 
    "c", 
    "c+",
  ];

  public function __construct ($filename)
  {
    $this->ioFilename = $filename;
    $this->ioFileHandler = null;
    $this->ioFileMode = null;
  }

  public function __destruct ()
  {
    
  }
 
  public function whatAmI ()
  {
    echo __CLASS__;
  }

  private function openIOFile ($mode = null)
  {
    if ($mode != null)
    {
      if (in_array ($mode, $this->ioFileMode))
      {
        $this->ioFileMode = $mode;
      }
    }

    if (!$this->ioFileHandler = fopen ($this->ioFilename, $this->ioFileMode))
    {
      return false;
    }
  }

  private function closeIOFile ()
  {
    fclose ($this->ioFileHandler);
  }

  private function writeToIOFile ($content)
  {
    fwrite ($this->ioFileHandler, $content . PHP_EOL);
  }

  public function __toString ()
  {
    return $this->getProperty();
  }

  public function write ($whatYouWantToWrite, $mode = "w")
  {
    $this->openIOFile ($mode);
    if ($this->ioFileHandler != false)
    {
      $this->writeToIOFile ($whatYouWantToWrite);
      $this->closeIOFile ();
    }
    else
    {
      return false;
    }
  }

  public function append ($whatYouWantToAppend, $mode = "a")
  {
    $this->openIOFile ($mode);
    if ($this->ioFileHandler != false)
    {
      $this->writeToIOFile ($whatYouWantToAppend);
      $this->closeIOFile ();
    }
    else
    {
      return false;
    }
  }

  public function readToString ()
  {
    return file_get_contents ($this->ioFilename);
  }

  public function readToArray ()
  {
    return file ($this->ioFilename);
  }

  public function readToBuffer ()
  {
    readfile ($this->ioFilename);
  }

}

?>