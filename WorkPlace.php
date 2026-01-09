<html>
<head> <title>Work Place</title>

<style>

/* Basic styling for the page */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    color: #333;
    margin: 0;
    padding: 0;
}

h1, h2 {
    color: #2c3e50;
    text-align: center;
    padding: 10px;
}

h1.topic {
    font-size: 2em;
    margin-bottom: 10px;
}

h2.t1, h2.t2, h2.t3, h2.t4 {
    background-color: #2980b9;
    color: #fff;
    padding: 10px;
    border-radius: 5px;
}

/* Form container styling */
.personal, .booking, .RoomContainer, .AvailableContainer, .guest {
    background-color: #fff;
    padding: 20px;
    margin: 20px auto;
    width: 80%;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table, th, td {
    border: 1px solid #ccc;
    padding: 8px;
}

th {
    background-color: #2c3e50;
    color: white;
    text-align: center;
}

td {
    text-align: center;
}

input.txt, select.txt, .out{
    width: 95%;
    padding: 5px;
    margin: 5px 0;
    border: 1px solid #ccc;
    border-radius: 3px;
}


input[type="submit"], input[type="button"]{
    background-color: #2980b9;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover, input[type="submit"]:hover {
    background-color: #1f6393;
}

input.insert, input.save, input.done {
    display: block;
    margin: 10px auto;
}

.outt {
    width: 140px;;
}

.out {
    width: 190px;
}

input.remove {
    background: #e8f0fc;
    color: #fc4228;
}

input.update {
    background: #e8f0fc;
    color: #2980b9;
}




</style>

<script>

    function amount() {
        
        let q = document.getElementById('quantity').value;
        let type = document.getElementById('rtype').value;
        let nod = document.getElementById('nod').value;
        let total = document.getElementById('total');

        let singleq = (1000 * q) * nod;
        let coupleq = (2000 * q) * nod;
        let familyq = (5000 * q) * nod;
     
        if(type == "Single") {
            total.value = singleq;
        }
        else if(type == "Couple") {
            total.value = coupleq;
        }
        else {
            total.value  = familyq;
        }
    }

    function ID() {
        let bid = document.getElementById('bkid');
        let gid = document.getElementById('gid').value;
        bid.value = "B"+gid;
    }

    //    function total() {

           

    //      let q2 = document.getElementById('quantity').selectedIndex = 0;
    //      let type2 = document.getElementById('rtype').selectedIndex = 0;;
    //      let nod2 = document.getElementById('nod').value = "";
    //     let pernight2 = document.getElementById('pernight');

    //     let pernight = document.getElementById('pernight').innerText;
    //     let total = document.getElementById('total');
    //     let final = 0;
    //     //let final += pernight;

    //      total.innerHTML = pernight;

    //     nod2.innerHTML = 0;
    //     // type2.selectedIndex = 0;
    //     // q2.selectedIndex = 0;
    //     pernight2.innerHTML = 0;
        
    //     }

</script>

</head>

<body>
<h1 class="topic">Aqua Resort</h1>
<h2 class="t1">Create new booking</h2>
    
<form action="DB.php" method="POST">
<div class="personal">
      <h4>Personal Info</h4>
    
     <table>
      <tr> <td>Guest ID</td> <td><input class="txt" type="text" id="gid" name="gid"></td> <td>Name</td> <td><input class="txt" type="text" name="name" id="name"></td> </tr>
      <tr> <td>Contact</td> <td><input class="txt" type="text" name="contact"></td>        <td>Email</td> <td><input class="txt" type="text" name="email"></td> </tr>
      <tr> <td>Address</td> <td><input class="txt" type="text" name="address" style="padding: 30px;"></td> </tr>
     </table>   <br><br>
  


<div class="booking">
     <h4>Booking Info</h4>

    <table>
      <tr> <td>Check IN</td>        <td><input class="txt" type="date" name="in"></td> <td class="outt">Check Out</td> <td><input class="out" type="date" name="out"></td> <td>Number of Dates</td> <td><input class="txt" type="text" id="nod"></td> </tr>
      <tr> <td>Number of Rooms</td> <td><input class="txt" type="text" name="nor" id="nor"></td> <td>Room Type</td> <td><select class="txt" name="rtype" id="rtype">
                                                                                                                                                              <option value="0">Select a type</option>    
                                                                                                                                                              <option value="Single">Single</option> 
                                                                                                                                                              <option value="Couple">Couple</option> 
                                                                                                                                                              <option value="Family">Family</option>      
                                                                                                                                                           </select></td>
                                                                                                                                                         
                                                                                                                                     <td>Quantity</td>  <td><select class="txt" id="quantity" onchange="amount()">
                                                                                                                                                              <option value="1">1</option>
                                                                                                                                                              <option value="2">2</option>
                                                                                                                                                              <option value="3">3</option>
                                                                                                                                                              <option value="4">4</option>
                                                                                                                                                              <option value="5">5</option>
                                                                                                                                                              <option value="6">6</option>
                                                                                                                                                              <option value="7">7</option>
                                                                                                                                                              <option value="8">8</option>
                                                                                                                                                              <option value="9">9</option>
                                                                                                                                                         </select> </td> </tr>
      <tr> <td><br><br> Total Amount </td> <td><br><br><input class="txt" type="text" name="total" id="total"></td> </tr>
    </table>
</div>
</div>   

<h2 class="t2">Room availability</h2>

<div class="AvailableContainer">
    
<table border=1> 
<?php
 $conn = mysqli_connect("localhost", "root", "", "MP07");

 if($conn-> connect_error) {
   die("Connection failes:".$conn-> connect_error);
 }

 $sqls = "SELECT Rid,Rno,RoomType,Price,Status from rooms";
 $result = $conn-> query($sqls);
  
 echo "<tr><th>"."Room ID"."</th> <th>"."Room NO". "</th> <th>"."Room Type"."</th> <th>"."Price"."</th> <th>"."Status". "</th> </tr>";

  if($result-> num_rows > 0) {
   while ($row = $result-> fetch_assoc()) {
      echo "<tr><td>". $row["Rid"] . "</td> <td>".$row["Rno"] ."</td> <td>".$row["RoomType"] ."</td> <td>".$row["Price"] ."</td> <td>".$row["Status"] ."</td></tr>";
   }
   echo "</table>";
  }
  else {
   echo "No result";
  }
  $conn-> close();
?>
 </table>


<table>
  <tr> <td>Room ID</td> <td><input class="txt" type="text" name="rmid"></td> </tr>
  <tr> <td><input type="button" value="Booking ID" id="bid" onclick="ID()"></td> <td><input type="text" class="txt" name="bid" id="bkid"></td> </tr>
  <tr> <td><input class="save" type="submit" name="save" value="Save"></td> </tr>
</table>
</div>

<h2 class="t3">New Room</h2>
<div class="RoomContainer">
  <table>
  <tr> <td>Room ID</td> <td><input class="txt" type="text" name="rid"></td> </tr> 
  <tr> <td>Room No</td> <td><input class="txt" type="text" name="rno"></td> </tr>
  <tr> <td>Room Type</td> <td><select class="txt" name="rtype">
                                <option value="0">Select a Type</option>
                                <option value="Single">Single</option>
                                <option value="Couple">Couple</option>
                                <option value="Family">Family</option>
                              </select></td>     </tr>
   <tr> <td>Price per Night</td> <td><input class="txt" type="text" name="rprice"></td> </tr>
   <tr> <td>Status</td> <td><select class="txt" name="status">
                                <option value="Available">Available</option>
                                <option value="Unavailable">Unavailable</option>
                            </select></td> </tr>
   <tr> <td> <input class="insert" type="submit" name="insert" value="Insert"> <input class="update" type="submit" name="update" value="Update"> <input class="remove" type="submit" name="remove" value="Remove"> </tr>
</table>

</div> 

<h2 class="t4">Guest Details</h2>
<div class="guest">

<table border=1> 
<?php
 $conn = mysqli_connect("localhost", "root", "", "MP07");

 if($conn-> connect_error) {
   die("Connection failes:".$conn-> connect_error);
 }

 $sqls = "SELECT Gid,Name,Contact,Email,Address from userinfo";
 $result = $conn-> query($sqls);
  
 echo "<tr><th >"."Guest ID"."</th> <th>"."Name". "</th> <th>"."Contact"."</th> <th>"."Email"."</th> <th>"."Address". "</th> </tr>";

  if($result-> num_rows > 0) {
   while ($row = $result-> fetch_assoc()) {
      echo "<tr><td>". $row["Gid"] . "</td> <td>".$row["Name"] ."</td> <td>".$row["Contact"] ."</td> <td>".$row["Email"] ."</td> <td>".$row["Address"] ."</td></tr>";
   }
   echo "</table>";
  }
  else {
   echo "No result";
  }
  $conn-> close();
?>
 </table>
</div>
</form>

</body>

</html>