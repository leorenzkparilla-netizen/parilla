<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>System Maintenance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #111827, #1e3a8a);
  color: #f8f9fa;
  text-align: center;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Poppins', sans-serif;
}

.card {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.15);
  padding: 2.5rem;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  max-width: 500px;
  width: 90%;
}

h1 {
  font-weight: 700;
  color: #22d3ee; /* Bright gym-cyan accent */
  letter-spacing: 1px;
  text-transform: uppercase;
}

p {
  color: #e5e7eb;
  font-size: 1.1rem;
  margin-top: 1rem;
}

.icon {
  font-size: 3rem;
  color: #facc15; /* Warm gym yellow */
  animation: pulse 1.5s infinite;
}

@keyframes pulse {
  0% { transform: scale(1); opacity: 0.8; }
  50% { transform: scale(1.1); opacity: 1; }
  100% { transform: scale(1); opacity: 0.8; }
}
</style>
</head>

<body>
  <div class="card shadow-lg">
    <div class="icon mb-3">🏋️‍♂️</div>
    <h1>Under Maintenance</h1>
    <p>Our gym management system is currently undergoing maintenance.<br>
       We’ll be back stronger soon 💪</p>
  </div>
</body>
</html>
