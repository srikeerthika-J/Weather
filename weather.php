<?php
if (isset($_GET['city'])) {
 $city = $_GET['city'];
 // Add the above API code here



 // API Key and Base URL
$apiKey = "524991320ac6d74b6d5e61e512c62211"; // Replace with your API key
// $city = "Chennai"; // Replace with any city
$baseUrl = "http://api.openweathermap.org/data/2.5/weather";
// Build API URL
$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey";
// Initialize cURL
$ch = curl_init();
// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);//0 not transfer tha fail
// Execute the request and fetch response
$response = curl_exec($ch);
// Check for errors
if (curl_errno($ch)) {
 echo "Error: " . curl_error($ch);
} 

else {
 // Decode JSON response
 $data = json_decode($response, true);
 if ($data && $data['cod'] == 200) {
 // Extract required data
 $temperature = $data['main']['temp'];
 $weather = $data['weather'][0]['description'];
 $cityName = $data['name'];
 // Display data
 echo "<h2>Weather in {$cityName}</h2>";
 echo "<p>Temperature: {$temperature}°C</p>";
 echo "<p>Condition: {$weather}</p>";
 } 
 else {
 echo "<p>Unable to fetch weather data. Please check the city name or API key.</p>";
 }
}
// Close cURL session
curl_close($ch);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="GET" action="">
    <div class="container">
        <h1> Check Weather <h1>
 <label for="city">Enter City:</label>
 <input type="text" name="city" id="city" required>
 <button type="submit" >Get Weather</button>
</div>
</form>

</body>
</html>