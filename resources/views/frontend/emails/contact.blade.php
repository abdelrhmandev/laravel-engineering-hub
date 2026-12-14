<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
</head>

<body>
    <h2>New Contact Message</h2>

    <p>A new user has contacted us.</p>
    <p>
        <strong>Name:</strong> {{ $name }}
    </p>
    <p>
        <strong>Email:</strong> {{ $email }}
    </p>
    <p>
        <strong>Phone:</strong> {{ $phone }}
    </p>
    <p>
        <strong>Subject:</strong> {{ $contactSubject }}
    </p>
    <p>
        <strong>Message:</strong> {{ $contactMessage }}
    </p>
</body>

</html>
