<!DOCTYPE html>
<html>
<head>
    <title>Profile Updated</title>
</head>
<body>
    <h2>Hello {{ $username }},</h2>

    <p>Your profile has been successfully updated.</p>
    
    <ul>
        @foreach($updatedFields as $field)
            <li>{{ $field }} was updated.</li>
        @endforeach
    </ul>

    <p>If you did not make this change, please contact support immediately.</p>

    <br>
    <p>Thank you,</p>
    <p>Your Admin Team</p>
</body>
</html>
