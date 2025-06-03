<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Info</title>
</head>
<body>
    <h2>System Info</h2>
    <ul>
        <li><strong>Operating System:</strong> {{ $os }} {{ $osVersion }}</li>
        <li><strong>Browser:</strong> {{ $browser }} {{ $browserVersion }}</li>
        <li><strong>Device Type:</strong> {{ $deviceType }}</li>
    </ul>

    <h2>User IP Location Details</h2>
    <ul>
        <li><strong>IP:</strong> {{ $ip }}</li>
        <li><strong>Country:</strong> {{ $country }}</li>
        <li><strong>Region:</strong> {{ $region }}</li>
        <li><strong>City:</strong> {{ $city }}</li>
        <li><strong>Latitude:</strong> {{ $latitude }}</li>
        <li><strong>Longitude:</strong> {{ $longitude }}</li>
        <li><strong>Organization (ISP):</strong> {{ $org }}</li>
    </ul>
</body>
</html>
