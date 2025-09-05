<?php
$serverName = "localhost";
$userName= "root";
$password = "";
$conn = mysqli_connect($serverName, $userName, $password);

$apiKey = "adab4057ec32a4664190bbb4bb800a4f";

if($conn){
    //echo "Connection Successful <br>";
}
else{
    //echo "Failed to connect".mysqli_connect_error();
}

$createDatabase = "CREATE DATABASE IF NOT EXISTS prototype2";

if (mysqli_query($conn, $createDatabase)) {
    //echo "Database Created or already Exists <br>";
} else {
    //echo "Failed to create database <br>" . mysqli_connect_error();
}

// Select the created database
mysqli_select_db($conn, 'prototype2');
//Create Table weather  
$createTable = "CREATE TABLE IF NOT EXISTS weather (
    descrip VARCHAR(20) NOT NULL,
    city VARCHAR(20) NOT NULL,
    temperature FLOAT NOT NULL,
    humidity FLOAT NOT NULL,
    pressure FLOAT NOT NULL,
    wind FLOAT NOT NULL,
    winddirection FLOAT NOT NULL,
    weathericon VARCHAR(50) NOT NULL,
    timezone VARCHAR(40) NOT NULL,
    t FLOAT(30)  NOT NULL

   );";
if (mysqli_query($conn, $createTable)) {
    //echo "Table Created or already Exists <br>";
} else {
    //echo "Failed to create database <br>" . mysqli_connect_error();
} 

if(isset($_GET['q'])){
    $cityName = $_GET['q'];
    //echo $cityName;
}else{
    $cityName = "Tansen";
}

$selectAllData = "SELECT * FROM weather where city = '$cityName' ";
$result = mysqli_query($conn, $selectAllData);
if (mysqli_num_rows($result) == 0) {
    $url = "https://api.openweathermap.org/data/2.5/weather?q=${cityName}&appid=${apiKey}";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    $description = $data['weather'][0]['description'];
    $temperature = $data['main']['temp'];
    $humidity = $data['main']['humidity'];
    $pressure = $data['main']['pressure'];
    $wind = $data['wind']['speed'];
    $winddirection = $data['wind']['deg'];
    $weathericon = $data['weather'][0]['icon'];
    $timezone = $data['timezone'];
    $t=time()/3600;
    

    $insertData = "INSERT INTO weather (city,descrip,temperature,humidity,pressure,wind,winddirection,weathericon,timezone,t) 
     VALUES ('$cityName','$description','$temperature','$humidity', '$pressure', '$wind','$winddirection','$weathericon','$timezone','$t')";


    if (mysqli_query($conn, $insertData)) {
    //echo "Data inserted Successfully";
    } else {
    //echo "Failed to insert data" . mysqli_error($conn);
    }
    $selectAllData = "SELECT * FROM weather where city = '$cityName' ";
    $result = mysqli_query($conn, $selectAllData);

}
// Fetching data from weather table based on city name again after insertion



$tOld = floatval(mysqli_fetch_assoc(mysqli_query($conn, $selectAllData))['t']);
$tCurrent = floatval(time()/3600);

if (($tCurrent-$tOld) > 2 ){
    echo $tCurrent-$tOld;
    $url = "https://api.openweathermap.org/data/2.5/weather?q=${cityName}&appid=${apiKey}";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    $description = $data['weather'][0]['description'];
    $temperature = $data['main']['temp'];
    $humidity = $data['main']['humidity'];
    $pressure = $data['main']['pressure'];
    $wind = $data['wind']['speed'];
    $winddirection = $data['wind']['deg'];
    $weathericon = $data['weather'][0]['icon'];
    $timezone = $data['timezone'];
    $t=time()/3600;

    $updateData = "UPDATE weather SET descrip = '$description', temperature = '$temperature', 
     humidity = '$humidity', pressure = '$pressure', wind = '$wind', winddirection = '$winddirection', 
     weathericon = '$weathericon', timezone = '$timezone', t = '$t' WHERE city = '$cityName'";
    if (mysqli_query($conn, $updateData)) {
        //echo "Data updated Successfully";
    $selectAllData = "SELECT * FROM weather where city = '$cityName' ";
    $result = mysqli_query($conn, $selectAllData);
    }
}
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

// Encoding fetched data to JSON and sending as response
$json_data = json_encode($rows);
header('Content-Type: application/json');
echo $json_data;


?>
