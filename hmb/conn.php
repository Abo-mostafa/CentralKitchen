<?php


  $conn=new mysqli('localhost' , 'root' , '' , 'pointdb' );
  $conn-> set_charset('utf8');
  if ($conn->connect_error){
      die("<div class='desconnect'>
          لا يوجد اتصال بقاعدة البيانات
        </div>");

  }

  $conn2=new mysqli('localhost' , 'root' , '' , 'pointdb' );
  $conn2-> set_charset('utf8');
  if ($conn2->connect_error){
    die("<div class='desconnect'>
          لا يوجد اتصال بقاعدة البيانات
        </div>");

  }

  $conn3=new mysqli('localhost' , 'root' , '' , 'pointdb' );
  $conn3-> set_charset('utf8');
  if ($conn3->connect_error){
    die("<div class='desconnect'>
          لا يوجد اتصال بقاعدة البيانات
        </div>");

  }

  $conn4=new mysqli('localhost' , 'root' , '' , 'pointdb' );
  $conn4-> set_charset('utf8');
  if ($conn4->connect_error){
    die("<div class='desconnect'>
          لا يوجد اتصال بقاعدة البيانات
        </div>");

  }
