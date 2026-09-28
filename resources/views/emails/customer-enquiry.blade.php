<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New customer enquiry</title>
</head>
<body>
    <h1>New customer enquiry</h1>
    <dl>
        <dt><strong>Name</strong></dt>
        <dd>{{ $enquiry['name'] }}</dd>
        <dt><strong>Telephone</strong></dt>
        <dd>{{ $enquiry['telephone'] }}</dd>
        <dt><strong>Email</strong></dt>
        <dd>{{ $enquiry['email'] }}</dd>
        <dt><strong>Address</strong></dt>
        <dd>{{ $enquiry['address'] ?: 'Not provided' }}</dd>
        <dt><strong>Industry</strong></dt>
        <dd>{{ $enquiry['industry'] }}</dd>
    </dl>
    <h2>Requirements</h2>
    <p>{!! nl2br(e($enquiry['requirements'])) !!}</p>
    @if (count($documentPaths))
        <p>{{ count($documentPaths) }} document(s) attached.</p>
    @endif
</body>
</html>
