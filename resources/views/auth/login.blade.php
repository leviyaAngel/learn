<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body style='text-align:center; margin-top:5rem'>
    <h4>Login</h4>
    @if($errors->any())
        <ul>
            {!! implode('', $errors->all('<li>:message</li>')) !!}
        </ul>
    @endif
    <form method="POST" action='authenticate' >
        <label>Email <input name='email' /></label><br><br>
        <label>Password <input type='password' name='password' /></label><br><br>
        <button type="submit"> Submit </button>
        @csrf
    </form>
</body>
</html>