<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <form action="{{ route('passport.authorizations.approve') }}" method="POST">
        @csrf
        <input type="hidden" name="state" value="{{ $request->state }}">
        <input type="hidden" name="client_id" value="{{ $request->client_id }}">
        <input type="hidden" name="redirect_uri" value="{{ $request->redirect_uri }}">
        <input type="hidden" name="scope" value="{{ $request->scope }}">
        <button type="submit">Approve</button>
    </form>
</body>
</html>
