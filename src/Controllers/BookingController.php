<?php
namespace App\Controllers;
use App\Support\Response;

class BookingController
{
    public function store(array $events, array $config): void
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? '');

        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, ['error' => 'Unsupported Media Type', 'message' => 'Content-Type must be application/json']);
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            Response::json(400, ['error' => 'Bad Request', 'message' => 'Invalid JSON body']);
        }

        $eventId = $payload['event_id'] ?? null;
        $customerName = trim($payload['customer_name'] ?? '');
        $email = trim($payload['email'] ?? '');
        $tickets = (int) ($payload['tickets'] ?? 0);

        if (!$eventId || $customerName === '' || $email === '' || $tickets <= 0) {
            Response::json(422, ['error' => 'Unprocessable Content', 'message' => 'Missing or invalid data']);
        }

        if ($tickets > $config['app']['max_tickets_per_request']) {
            Response::json(422, ['error' => 'Unprocessable Content', 'message' => 'Tickets exceed allowed limit per request']);
        }

        $selectedEvent = null;
        foreach ($events as $event) {
            if ($event['id'] === (int) $eventId) {
                $selectedEvent = $event;
                break;
            }
        }

        if (!$selectedEvent) {
            Response::json(422, ['error' => 'Unprocessable Content', 'message' => 'Selected event does not exist']);
        }

        if ($selectedEvent['tickets_available'] < $tickets) {
            Response::json(422, ['error' => 'Unprocessable Content', 'message' => 'Not enough tickets available']);
        }

        $bookingId = time();
        Response::json(201, [
            'message' => 'Booking created successfully',
            'data' => [
                'booking_id' => $bookingId,
                'customer_name' => $customerName,
                'email' => $email,
                'event_id' => (int) $eventId,
                'tickets' => $tickets
            ]
        ], ['Location' => '/bookings/' . $bookingId]);
    }

    public function options(): void
    {
        http_response_code(204);
        header('Allow: POST, OPTIONS');
        exit;
    }
}
