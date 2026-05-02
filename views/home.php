<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['title'] ?? '') ?></title>
</head>

<body>
    <h1><?= htmlspecialchars($data['title'] ?? '') ?></h1>

    <ul>
        <li>APP_NAME:
            <?= htmlspecialchars($data['app_name'] ?? '') ?>
        </li>
        <li>ORGANIZER:
            <?= htmlspecialchars($data['organizer'] ?? '') ?>
        </li>
        <li>APP_ENV:
            <?= htmlspecialchars($data['app_env'] ?? '') ?>
        </li>
        <li>APP_DEBUG:
            <?= htmlspecialchars((string) ($data['app_debug'] ?? '')) ?>
        </li>
    </ul>
    <p>
        <a href="/registration-test">
            Open Registration Test Page
        </a>
    </p>
    <h2>Course List</h2>

    <?php foreach (($data['events'] ?? []) as $event): ?>
        <div style="margin-bottom: 16px; padding: 12px; border: 1px solid #ccc;">
            <p>
                <strong>Course Name:</strong>
                <?= htmlspecialchars($event['course_name'] ?? '') ?>
            </p>

            <p>
                <strong>Professor:</strong>
                <?= htmlspecialchars($event['professor'] ?? '') ?>
            </p>

            <p>
                <strong>Start Date:</strong>
                <?= htmlspecialchars($event['start_date'] ?? '') ?>
            </p>

            <p>
                <strong>Slots Total:</strong>
                <?= htmlspecialchars((string) ($event['total_slots'] ?? 0)) ?>
            </p>

            <p>
                <strong>Slots Available:</strong>
                <?= htmlspecialchars((string) ($event['slots_available'] ?? 0)) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= (($event['slots_available'] ?? 0) > 0) ? 'Open' : 'Full' ?>
            </p>
        </div>
    <?php endforeach; ?>

    <h2>API Endpoints</h2>

    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
        <button onclick="getEvents()">GET /events</button>
        <button onclick="headEvents()">HEAD /events</button>
        <button onclick="createRegistration()">POST /registrations</button>
        <button onclick="optionsRegistration()">OPTIONS /registrations</button>
    </div>

    <h3>Response</h3>
    <pre id="api-response" style="background:#f4f4f4; padding:12px; border:1px solid #ccc;"></pre>

    <script>
        const responseBox = document.getElementById('api-response');

        async function getEvents() {
            try {
                const response = await fetch('/events');
                const data = await response.json();

                responseBox.textContent =
                    'Status: ' + response.status + '\n\n' +
                    JSON.stringify(data, null, 2);
            } catch (error) {
                responseBox.textContent = error;
            }
        }

        async function headEvents() {
            try {
                const response = await fetch('/events', {
                    method: 'HEAD'
                });

                responseBox.textContent =
                    'Status: ' + response.status + '\n' +
                    'Content-Type: ' + response.headers.get('Content-Type');
            } catch (error) {
                responseBox.textContent = error;
            }
        }

        async function createRegistration() {
            try {
                const response = await fetch('/registrations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        event_id: 1,
                        student_name: 'John Doe',
                        email: 'john@example.com',
                        quantity: 1
                    })
                });

                const data = await response.json();

                responseBox.textContent =
                    'Status: ' + response.status + '\n\n' +
                    JSON.stringify(data, null, 2);
            } catch (error) {
                responseBox.textContent = error;
            }
        }

        async function optionsRegistration() {
            try {
                const response = await fetch('/registrations', {
                    method: 'OPTIONS'
                });

                responseBox.textContent =
                    'Status: ' + response.status + '\n' +
                    'Allow: ' + response.headers.get('Allow');
            } catch (error) {
                responseBox.textContent = error;
            }
        }
    </script>
</body>

</html>