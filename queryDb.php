<?php

   class MyDB extends SQLite3
   {
      function __construct()
      {
            $this->open('1621ICT.db');
      }
   }

   function getCustomers($searchTerm = null) {
      
      $db = new MyDB();
      if(!$db){
         echo '<script type="text/javascript">alert("'.$db->lastErrorMsg().'");</script>';
      } else {
         //echo "Opened database successfully\n";
      }
      if(!$searchTerm) {
         $sql ='SELECT * from CUSTOMERS;';
      } else {
         $sql ='SELECT * FROM CUSTOMERS WHERE NAME LIKE "%'.$searchTerm.'%" 
         OR PHONE  LIKE "%'.$searchTerm.'%"
         OR EMAIL  LIKE "%'.$searchTerm.'%"
         OR SERVICE  LIKE "%'.$searchTerm.'%"
         OR ADDON1 LIKE "%'.$searchTerm.'%"
         OR ADDON2 LIKE "%'.$searchTerm.'%"
         OR ADDON3 LIKE "%'.$searchTerm.'%"
         OR STYLIST  LIKE "%'.$searchTerm.'%"
         OR DATE  LIKE "%'.$searchTerm.'%"';
      }
      $ret = $db->query($sql);
      $array = [];
      if(!$ret){
        echo $db->lastErrorMsg();
        return [];
      } else {
         while($row = $ret->fetchArray(SQLITE3_ASSOC) ){
            $array[] = $row;
         }
         $db->close();
         return $array;
      }
   }
   function getContact($searchTerm = null) {
      
      $db = new MyDB();
      if(!$db){
         echo '<script type="text/javascript">alert("'.$db->lastErrorMsg().'");</script>';
      } else {
         //echo "Opened database successfully\n";
      }
      if(!$searchTerm) {
         $sql ='SELECT * from CONTACT;';
      } else {
         $sql ='SELECT * FROM CONTACT WHERE NAME LIKE "%'.$searchTerm.'%" 
         OR PHONE  LIKE "%'.$searchTerm.'%"
         OR EMAIL  LIKE "%'.$searchTerm.'%"
         OR MESSAGE  LIKE "%'.$searchTerm.'%"';
      }
      $ret = $db->query($sql);
      $array = [];
      if(!$ret){
        echo $db->lastErrorMsg();
        return [];
      } else {
         while($row = $ret->fetchArray(SQLITE3_ASSOC) ){
            $array[] = $row;
         }
         $db->close();
         return $array;
      }
   }
     
   
   function addCustomer($name, $phone, $email, $service, $addon1,$addon2,$addon3, $stylist, $date) {
      
      $db = new MyDB();
      if(!$db){
         echo '<script type="text/javascript">alert("'.$db->lastErrorMsg().'");</script>';
      } else {
         //echo "Opened database successfully\n";
      }

      $sql ='INSERT INTO CUSTOMERS (NAME, PHONE, EMAIL, SERVICE,ADDON1,ADDON2,ADDON3, STYLIST, DATE ) VALUES ("'.$name.'", 
       "'.$phone.'","'.$email.'","'.$service.'","'.$addon1.'","'.$addon2.'","'.$addon3.'","'.$stylist.'","'.$date.'");';
      $db->query($sql);
   }
   
   function addContact($name, $phone, $email, $contact) {
      
      $db = new MyDB();
      if(!$db){
         echo '<script type="text/javascript">alert("'.$db->lastErrorMsg().'");</script>';
      } else {
         //echo "Opened database successfully\n";
      }

      $sql ='INSERT INTO CONTACT (NAME, PHONE, EMAIL, MESSAGE ) VALUES ("'.$name.'", 
       "'.$phone.'","'.$email.'","'.$contact.'");';
      $db->query($sql);
   }
   
      
?>