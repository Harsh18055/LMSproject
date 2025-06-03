<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Info</title>
</head>
<body>
    <h2>Your OS: {{ $os }}</h2>
    <h2>Your Browser: {{ $browser }}</h2>
    <h2>Your Device: {{ $device }}</h2>
    <h2>Mobile? {{ $isMobile ? 'Yes' : 'No' }}</h2>
    <h2>Desktop? {{ $isDesktop ? 'Yes' : 'No' }}</h2>
    <h2>Tablet? {{ $isTablet ? 'Yes' : 'No' }}</h2>
</body>
</html>
