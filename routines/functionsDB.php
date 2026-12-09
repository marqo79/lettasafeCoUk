<?php
/* function getAllRecwithIDasKey($sql, $selectorkey, $depth = 0, $sel2 = "")
 * function sanitize($type, $value)
 * function makeUserAdmin($theValue)
 * function makeYesNo($theValue)
 * function get1Record($sql)
 * function getAllRecords($sql, $myDebug = 0)
 * function insertRecord($theTable, $recArray, $myDebug = 0)
 * function checkIfRecordExists($theTable, $listReturnField, $recArray, $myDebug = 0)
 * function updateRecord($theTable, $whereClause, $recArray, $myDebug = 0)
 * function deleteRecord($theTable, $idField, $idValue, $myDebug = 0)
 * function countRecords($theTable, $where)
 * function deleteRecordWhereQuery($theTable, $where, $myDebug = 0) 
 */

function getAllRecwithIDasKey($sql, $selectorkey, $depth = 0, $sel2 = "") {
 global $pDB;
 $allRec = [];
 $result = mysqli_query($pDB, $sql);
 //echo $sql;
 if (mysqli_num_rows($result) > 0) {
  if ($depth == 0) {
   while ($row = mysqli_fetch_assoc($result)) {
    $allRec[$row[$selectorkey]] = $row;
   }
  }
  if ($depth == 1) {
   while ($row = mysqli_fetch_assoc($result)) {
    $allRec[$row[$selectorkey]][] = $row;
   }
  }
  if ($depth == 2) {
   while ($row = mysqli_fetch_assoc($result)) {
    $allRec[$row[$selectorkey]][$row[$sel2]][] = $row;
   }
  }
 }
 return $allRec;
}

function sanitize($type, $value) {
 switch ($type) {
  case 'M':
  case 'EMAIL': {
    /* email address */
    if (!empty($value)) {
     $clean = mb_strtolower(trim($value), 'UTF-8');
     return filter_var($clean, FILTER_SANITIZE_EMAIL);
    } else {
     return "";
    }
    break;
   }
  case 'S':
  case 'STRING': {
    /* string */
    //$value=trim($value);
    if (!empty($value)) {
     //return preg_replace('/[^\w\.\&\-\?\!\_\+\,\(\)\/]/', ' ', $value);
     //return preg_replace('/\s+/', ' ', trim($value));
     return normalize_fractions($value);
    } else {
     return "";
    }
    break;
   }
  case 'USTRICT': {
    /* string capital no spaces */
    //$value=trim($value);
    if (!empty($value)) {
     $clean = preg_replace('/\s+/', ' ', trim($value));
     return mb_strtoupper($clean, 'UTF-8');
    } else {
     return "";
    }
    break;
   }
  case 'F':
  case 'FILENAME': {
    /* file name */
    return preg_replace('/[^\w\.\-]/', '-', trim($value));
    break;
   }
  case 'YN': {
    return makeYesNo($value);
    break;
   }
  case 'SA': {
    return makeUserAdmin($value);
    break;
   }
  case 'D':
  case 'DECIMAL': {
    return number_format((float) $value, 2, '.', '');
    //makeDecimal($value);
    break;
   }
  case 'N': {
    if (!empty($value)) {
     return preg_replace('/\D/', '', $value);
    } else {
     return 0;
    }
    break;
   }
  case 'J':/* json */ {
    return $value;
    break;
   }
  case 'C':
  case 'CUSTOM': {
    if (!empty($value)) {
     $clean=normalize_fractions($value);
     return mysqli_real_escape_string($GLOBALS['pDB'], $clean);
     //return addslashes($clean);
    } else {
     return "";
    }
    break;
   }
  case 'X': /* custom */ {
    return $value;
    break;
   }
  case 'E':
  case 'EMPTY':
   /* empty */ {
    return '';
    break;
   }
 }
}

function normalize_fractions($str){
	$map=[
		'&half;'=>'½',
		'&frac14;'=>'¼',
		'&frac34;'=>'¾',
		'&bull;'=>'•','bullet'=>'•',
		'&nbsp;'=>' ',
	];
 
	$str=strtr($str,$map);
	$str=html_entity_decode($str,ENT_QUOTES|ENT_HTML5,'UTF-8');
	return preg_replace('/\s+/',' ',trim($str));
}

function makeUserAdmin($theValue) {
 switch($theValue)
 {
  case "a": return "a";break;
  case "s": return "s";break;
  default:  return "s";break;
 } 
 /*if ($theValue == "s") {
  $theValue = "s";
 } else if ($theValue == "a") {
  $theValue = "a";
 } else {
  $theValue = "s";
 }
 return $theValue;*/
}

function makeYesNo($theValue) {
 if ($theValue == "Y") {
  $theValue = "Y";
 } else if ($theValue == "N") {
  $theValue = "N";
 } else {
  $theValue = "N";
 }
 return $theValue;
}

function get1Record($sql) {/* ok */
 global $pDB;
 $list = [];
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $list = $row;
 }
 return $list;
}

function getAllRecords($sql,$myDebug = 0) {/* ok */
 global $pDB;
 $list = [];
 if($myDebug==0)
 {
  $result = mysqli_query($pDB, $sql);
  if (mysqli_num_rows($result) > 0) 
  {
   while ($row = mysqli_fetch_assoc($result)) {$list[] = $row;}
  }
  return $list;  
 }
 else
 {echo $sql . '<br>';}

}

function insertRecord($theTable, $recArray, $myDebug = 0) {//stays here
 global $pDB;
 $fields = [];
 $insertVals = '';
 $theQuery = "insert ignore into $theTable (";
 foreach ($recArray as $m => $t) {
  $fields[] = $t['field'];
  if (sanitize($t['type'], $t['value']) == '') {
   $insertVals .= "'',";
  } else {
   if ($t['value'] == 'NULL') {
    $insertVals .= "NULL,";
   } else {
    $insertVals .= "'" . sanitize($t['type'], $t['value']) . "',";
   }
  }
 }
 $theQuery .= implode(",", $fields) . ") values (" . substr($insertVals, 0, -1) . ");";
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
  return mysqli_insert_id($pDB);
 } else {
  echo $theQuery . '<br>';
 }
}

function checkIfRecordExists($theTable, $listReturnField, $recArray, $myDebug = 0) {//here
 global $pDB;
 $theWhere = [];
 $theQuery = "select $listReturnField from $theTable";
 foreach ($recArray as $m => $t) {
  array_push($theWhere, $t['field'] . "='" . sanitize($t['type'], $t['value']) . "'");
 }
 $theWhereFields = implode(" and ", $theWhere);
 if ($theWhereFields != "") {
  $theQuery .= " where " . $theWhereFields;
 }
 if ($myDebug == 0) {
  $result = mysqli_query($pDB, $theQuery);
  if (mysqli_num_rows($result) > 0) {
   $row = mysqli_fetch_row($result);
   return $row[0];
  } else {
   return 0;
  }
 } else {
  echo $theQuery . '<br>';
 }
}

function updateRecordConcatenate($theTable, $listConcatFields, $whereClause, $recArray, $myDebug = 0) {//here
 global $pDB;
 $theQuery = "update $theTable set ";
 foreach ($recArray as $m => $t) {
  if (in_array($t['field'], $listConcatFields)) {
   $theQuery .= $t['field'] . "=IF(" . $t['field'] . "='', '" . sanitize($t['type'], $t['value']) . "', CONCAT(" . $t['field'] . ",';', '" . sanitize($t['type'], $t['value']) . "')),";
  } else {
   $theQuery .= $t['field'] . "='" . sanitize($t['type'], $t['value']) . "',";
  }
 }
 $theQuery = substr($theQuery, 0, -1);
 if ($whereClause != "") {
  $theQuery .= " where " . $whereClause;
 }
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
 } else {
  echo $theQuery . '<br>';
 }
}

function updateRecordAddToExisting($theTable, $listAdddToExistingFields, $whereClause, $recArray, $myDebug = 0) {//here
 global $pDB;
 $theQuery = "update $theTable set ";
 foreach ($recArray as $m => $t) {
  if (in_array($t['field'], $listAdddToExistingFields)) {
   $theQuery .= $t['field'] . "=" . $t['field'] . "+" . sanitize($t['type'], $t['value']) . ",";
  } else {
   $theQuery .= $t['field'] . "='" . sanitize($t['type'], $t['value']) . "',";
  }
 }
 $theQuery = substr($theQuery, 0, -1);
 if ($whereClause != "") {
  $theQuery .= " where " . $whereClause;
 }
 //echo $theQuery;
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
 } else {
  echo $theQuery . '<br>';
 }
}

function upsertRecord($theTable, $recArray, $myDebug = 0)
{
 global $pDB;
 $fields = [];
 $values = [];
 $updates = [];
 foreach ($recArray as $t) {
  $field = $t['field'];
  $value = sanitize($t['type'], $t['value']);
  $fields[] = "`$field`";
  $values[] = "'" . mysqli_real_escape_string($pDB, $value) . "'";
  $updates[] = "`$field` = VALUES(`$field`)";
 }
 $theQuery = "INSERT INTO `$theTable` (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $values) . ") ON DUPLICATE KEY UPDATE " . implode(", ", $updates);
 if ($myDebug == 0) {$result = mysqli_query($pDB, $theQuery);
  if (!$result) {return false;}
  $insertId = mysqli_insert_id($pDB);
  return ($insertId > 0) ? $insertId : true;
 } else {
  echo $theQuery . "<br>";
  return null;
 }
}



function updateRecord($theTable, $whereClause, $recArray, $myDebug = 0) {//here
 global $pDB;
 
 $theQuery = "update $theTable set ";
 foreach ($recArray as $m => $t) {
  $theQuery .= $t['field'] . "='" . sanitize($t['type'], $t['value']) . "',";
 }
 $theQuery = substr($theQuery, 0, -1);
 if ($whereClause != "") {
  $theQuery .= " where " . $whereClause;
 }
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
  return mysqli_errno($pDB);
 } else {
  echo $theQuery . '<br>';
 }
}


function deleteRecord($theTable, $idField, $idValue, $myDebug = 0) {
 global $pDB;
 $theQuery = "delete from $theTable where $idField=$idValue";
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
 } else {
  echo $theQuery . '<br>';
 }
}

function countRecords($theTable, $where) {
 global $pDB;
 $theQuery = "select count(*) from $theTable where $where";
 $result = mysqli_query($pDB, $theQuery);
 $row = mysqli_fetch_row($result);
 return $row[0];
}

function deleteRecordWhereQuery($theTable, $where, $myDebug = 0) {
 global $pDB;
 $theQuery = "delete from $theTable where $where";
 //echo $theQuery;
 if ($myDebug == 0) {
  mysqli_query($pDB, $theQuery);
 } else {
  echo $theQuery . '<br>';
 }
}