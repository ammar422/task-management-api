<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    @if ($action == 'create')
        <title>New Task Created</title>
    @else
        <title> Task Completed</title>
    @endif


</head>

<body>
    <h1>New Task Created</h1>
    @if ($action == 'create')
        <h1>New Task Created</h1>
    @else
        <h1> Task Completed</h1>
    @endif


    <p>Hello {{ $user->name }},</p>

    @if ($action == 'create')
        <p>A new task has been created:</p>
    @else
        <p> task has been done:</p>
    @endif

    <ul>
        <li><strong>Title:</strong> {{ $task->title }}</li>
        <li><strong>Description:</strong> {{ $task->description }}</li>
        <li><strong>Status:</strong> {{ $task->status }}</li>
    </ul>

    <p>You can view it here: <a href="{{ url('user/tasks/' . $task->id) }}">View Task</a></p>

    <p>Thank you!</p>
</body>

</html>
