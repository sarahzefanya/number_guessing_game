<!DOCTYPE html>
<html>
<head>
  <title>Welcome - Number Guessing Game</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f4f4f9;text-align:center;padding:30px}
    .card{max-width:700px;margin:auto;background:#fff;padding:28px;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,.08)}
    h1{color:#25a244;margin:0 0 6px}
    ul{display:inline-block;text-align:left;margin:16px 0 28px}
    .btn{padding:12px 24px;background:#25a244;color:#fff;border:0;border-radius:8px;cursor:pointer;font-size:16px}
    .btn:hover{background:#1f8c3a}
  </style>
</head>
<body>
  <div class="card">
    <h1>🎉 Welcome to the Number Guessing Game! 🎉</h1>
    <h2>Rules of the Game:</h2>
    <ul>
      <li>1. I will think of a number within a certain range.</li>
      <li>2. Your task is to guess the number.</li>
      <li>3. After each guess, I will tell you if it’s higher or lower.</li>
      <li>4. Keep guessing until you find the correct number ✅.</li>
      <li>5. Try to guess it in the fewest attempts possible!</li>
    </ul>

    {{-- Start without adding a "?" to the URL --}}
    <form action="{{ route('game.begin') }}" method="POST">
      @csrf
      <button class="btn" type="submit">Start Game</button>
    </form>
  </div>
</body>
</html>
