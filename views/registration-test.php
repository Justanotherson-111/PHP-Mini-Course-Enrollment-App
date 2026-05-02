<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Test</title>
</head>

<body>

    <h1>Course Registration Test</h1>

    <form id="registration-form">
        <div style="margin-bottom:10px;">
            <label>Event ID:</label><br>
            <input type="number" name="event_id" value="1" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Student Name:</label><br>
            <input type="text" name="student_name" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Quantity:</label><br>
            <input type="number" name="quantity" value="1" min="1" required>
        </div>

        <button type="submit">Submit Registration</button>
    </form>

    <h2>API Response Log</h2>

    <pre id="log-box" style="
        background:#f5f5f5;
        border:1px solid #ccc;
        padding:12px;
        min-height:150px;
    "></pre>

    <script>
        const form = document.getElementById('registration-form');
        const logBox = document.getElementById('log-box');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(form);

            const payload = {
                event_id: Number(formData.get('event_id')),
                student_name: formData.get('student_name'),
                email: formData.get('email'),
                quantity: Number(formData.get('quantity'))
            };

            logBox.textContent = 'Sending request...';

            try {
                const response = await fetch('/registrations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                logBox.textContent =
                    'Status: ' + response.status + '\n\n' +
                    JSON.stringify(data, null, 2);

            } catch (error) {
                logBox.textContent = 'Error:\n' + error;
            }
        });
    </script>

</body>

</html>