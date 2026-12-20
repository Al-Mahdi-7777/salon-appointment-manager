<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment - Salon</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #e91e63; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; }
        .success { background: #d4edda; padding: 10px; }
        .error { background: #f8d7da; padding: 10px; }
    </style>
</head>
<body>
    <h1>💇‍♀️ Book Your Appointment</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('book.store') }}" method="POST">
        @csrf
        <label>Service ID:</label>
        <input type="number" name="service_id" placeholder="1 = Haircut" required>

        <label>Date:</label>
        <input type="date" name="date" required>

        <label>Time:</label>
        <input type="time" name="time" required>

        <button type="submit">Book Now</button>
    </form>
</body>
</html>
