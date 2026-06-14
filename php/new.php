<?php 
  $con = mysqli_connect("localhost", "root", "", "tolet");
    if(!$con){
        die("Connection Failed". mysqli_connect_error());
    }