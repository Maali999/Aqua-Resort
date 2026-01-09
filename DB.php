<?php

$con = mysqli_connect("localhost","root","","MP07");             // Create a connection

if(!$con) {                                                      // If connection is failed, display this error message.                                           
    die('Cant connect'.mysql_error());
}

else if(isset($_POST['save'])){                                  // If we click the save button, Insert values into UserInfo table
    $sql1 = "INSERT INTO userinfo(Gid,Name,Contact,Email,Address) VALUES ('$_POST[gid]', '$_POST[name]', '$_POST[contact]', '$_POST[email]', '$_POST[address]')";

  if (mysqli_query($con, $sql1)) {                               // If $sql query is successfull, Insert values into BokingInfo table  
    $sql2 = "INSERT INTO bookinginfo(Bid,Gid,Rid,CheckIn,CheckOut,NOR,TotalAmount) VALUES ('$_POST[bid]', '$_POST[gid]', '$_POST[rmid]', '$_POST[in]', '$_POST[out]', '$_POST[nor]', '$_POST[total]')";
  }

  if(mysqli_query($con, $sql2)) {                               // If $sql2 query is successfull, Update Status column's values in Rooms table
    $sql3 = "UPDATE rooms SET Status='Unavailable' WHERE Rid='$_POST[rmid]'";

    if (mysqli_query($con, $sql3)) {}  else {}                 // If $sql4 query is successfull, doing some thing.
  } 

  header("Location: Workplace.php");                            // After all and refresh stay current webpage
}

else if(isset($_POST['insert'])) {                              // If we click the Insert button, Insert values into Rooms table
    $sql4 = "INSERT INTO rooms(Rid,Rno,RoomType,Price,Status) VALUES ('$_POST[rid]', '$_POST[rno]', '$_POST[rtype]', '$_POST[rprice]', '$_POST[status]')";
    header("Location: Workplace.php");

    if (mysqli_query($con, $sql4)) {}  else {}                  // If $sql4 query is successfull, doing some thing.                     
}

else if(isset($_POST['update'])) {
    $sql5 = "UPDATE rooms SET Rno='$_POST[rno]', RoomType='$_POST[rtype]', Price='$_POST[rprice]', Status='$_POST[status]' WHERE Rid='$_POST[rid]'"; 
    header("Location: Workplace.php");

    if (mysqli_query($con, $sql5)) {}  else {}                 // If $sql5 query is successfull, doing some thing.

}

else if(isset($_POST['remove'])) {
    $sql6 = "DELETE FROM rooms WHERE Rid='$_POST[rid]'";
    if (mysqli_query($con, $sql6)) {}  else {}                 // If $sql6 query is successfull, doing some thing.

    header("Location: Workplace.php");


}


mysqli_close($con);                                             //Close the Connection between Web page and Database

?>