<!DOCTYPE html>
<html>
<head>
    <title>Your Team Account Details</title>
</head>
<body>
    <p>Hello {{ $user->name }},</p>

    <p>Your team account has been created successfully.</p>

    <p>Here are your login details:</p>
    <ul>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Temporary Password:</strong> {{ $password }}</li>
    </ul>

    <p>Please log in and change your password as soon as possible.</p>

    <p>Thank you,<br>SmOps Team</p>
</body>
</html>
