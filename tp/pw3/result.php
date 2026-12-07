<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz – your answers</title>
</head>
<body>
  <h1>Your answers</h1>
  <pre><?php print_r(array_map(function ($v) { return is_array($v) ? array_map('htmlspecialchars', $v) : htmlspecialchars($v); }, $_POST)); ?></pre>
  <p><a href="index.html">Back to the quiz</a></p>
</body>
</html>
