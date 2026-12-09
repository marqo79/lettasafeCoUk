<?php
function createSignature(array $dataS, $key) 
{
 ksort($dataS);
 $ret = http_build_query($dataS, '', '&');

 $ret = str_replace(array('%0D%0A', '%0A%0D', '%0D'), '%0A', $ret);
 return hash('SHA512', $ret . $key);
}