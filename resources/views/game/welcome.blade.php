<!DOCTYPE html>
<html>
<head>
  <title>Number Guessing Game</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f4f4f9;text-align:center;padding:30px}
    .card{max-width:500px;margin:auto;background:#fff;padding:24px;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,.08)}
    h1{color:#25a244}
    .msg{margin:12px 0;font-weight:700}
    input[type=number]{padding:10px;width:140px;font-size:16px}
    button{padding:10px 20px;background:#25a244;color:#fff;border:0;border-radius:8px;cursor:pointer}
    button:hover{background:#1f8c3a}
    .back{display:inline-block;margin-top:12px}
  </style>
</head>
<body>
  <div class="card">
    <h1>🎯 Guess the number (1–100)</h1>

    @if(session('message'))
      <div class="msg">{{ session('message') }}</div>
    @endif

    <form method="POST" action="{{ route('game.guess') }}">
      @csrf
      <input type="number" name="guess" placeholder="Enter a your guess" min="1" max="100" required>
      <button type="submit">Guess</button>
    </form>

    <a class="back" href="{{ route('game.start') }}">← Back to Start</a>
  </div>
</body>
</html>
