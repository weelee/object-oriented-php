<?php

class HtmlPrinter
{
  private $default_element;

  public function __construct ($element_of_choice = null)
  {
    if ($element_of_choice != null)
    {
      $this->default_element = $element_of_choice;
    }
    else
    {
      $this->default_element = 'div';
    }
  }

  public function __destruct ()
  {
    
  }

  public function __toString ()
  {
    return __CLASS__;
  }
 
  public function write ($inputstring, $element = null, $attributes = null, $break_newlines = true)
  {
    if ($element == null)
    {  
      $element = $this->default_element;
    }
    $element = str_replace (['<', '>'], '', $element);

    $returnstring = '<' . $element;
    
    if (is_array ($attributes))
    {
      foreach ($attributes as $attribute => $value)
      {
        $returnstring .= ' ' . $attribute . '="' . $value . '"';
      }
    }

    $returnstring .= '>';
    $returnstring .= htmlentities ($inputstring);
    $returnstring .= '</' . $element . '>';
    if ($break_newlines == true)
    {
      $returnstring = str_replace (PHP_EOL, '<br />', $returnstring);
    }
    
    print $returnstring;
  }

}

?>