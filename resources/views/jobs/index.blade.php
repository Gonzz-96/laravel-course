<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listing</title>
</head>

<body>
    <h1>{{$title}}</h1>

    @if(!empty($jobs))
        <ul>
            @foreach($jobs as $job)
                <li>{{$job}}</li>
            @endforeach
        </ul>
    @else
        <h3>No jobs available</h3>
    @endif
</body>

</html>