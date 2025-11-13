<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body style='text-align:center; margin-top:5rem'>
    @if($errors)
        @foreach ($errors->all() as $error)
            {{$error}}
        @endforeach
    @endif
    @if($errors->any())
        <ul>
            {!! implode('', $errors->all('<li>:message</li>')) !!}
        </ul>
    @endif
    <form method="POST" action='/store'>
        <label>Name <input name='name' /></label><br><br>
        <label>Email <input name='email' /></label><br><br>
        <label>Password <input type='password' name='password' /></label><br><br>
        <label>Confirm Password <input type='password' name='password_confirmation' /></label><br><br>
        <button type="submit"> Submit </button>
        @csrf
    </form>
</body>
</html>