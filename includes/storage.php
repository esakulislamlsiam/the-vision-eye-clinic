<?php
declare(strict_types=1);

/**
 * JSON Flat-File Persistence for Appointments & Contact Messages
 */

function storage_path(string $file): string
{
    if (!is_dir(STORAGE_DIR)) {
        @mkdir(STORAGE_DIR, 0755, true);
    }
    return STORAGE_DIR . DIRECTORY_SEPARATOR . $file;
}

function read_json_store(string $file, array $default = []): array
{
    $path = storage_path($file);
    if (!is_file($path)) {
        return $default;
    }
    $raw = @file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
        return $default;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $default;
}

function write_json_store(string $file, array $data): bool
{
    $path = storage_path($file);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    return @file_put_contents($path, $json, LOCK_EX) !== false;
}

function get_appointments(): array
{
    return read_json_store('appointments.json', []);
}

function next_serial_for_date(string $date, string $chamber): int
{
    $all = get_appointments();
    $count = 0;
    foreach ($all as $item) {
        if (($item['date'] ?? '') === $date && ($item['chamber'] ?? '') === $chamber && ($item['status'] ?? '') !== 'cancelled') {
            $count++;
        }
    }
    return $count + 1;
}

function create_appointment(array $input): array
{
    $all = get_appointments();
    $date = (string) ($input['date'] ?? date('Y-m-d'));
    $chamber = (string) ($input['chamber'] ?? 'dinajpur');
    $token = next_serial_for_date($date, $chamber);
    $prefix = ($chamber === 'saidpur') ? 'TVS' : 'TVD';
    $compactDate = str_replace('-', '', substr($date, 2));
    $serialCode = sprintf('%s-%s-%02d', $prefix, $compactDate, $token);

    $record = [
        'id'           => uniqid('apt_', true),
        'serial_code'  => $serialCode,
        'token_number' => $token,
        'name'         => trim((string) ($input['name'] ?? '')),
        'phone'        => normalize_bd_phone((string) ($input['phone'] ?? '')),
        'age'          => trim((string) ($input['age'] ?? '')),
        'chamber'      => $chamber,
        'service'      => trim((string) ($input['service'] ?? '')),
        'date'         => $date,
        'time_slot'    => trim((string) ($input['time_slot'] ?? '')),
        'problem'      => trim((string) ($input['problem'] ?? '')),
        'status'       => 'pending',
        'created_at'   => date('c'),
    ];

    array_unshift($all, $record);
    write_json_store('appointments.json', $all);
    return $record;
}

function update_appointment_status(string $id, string $status): bool
{
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
        return false;
    }
    $all = get_appointments();
    foreach ($all as &$row) {
        if (($row['id'] ?? '') === $id) {
            $row['status'] = $status;
            write_json_store('appointments.json', $all);
            return true;
        }
    }
    return false;
}

function delete_appointment(string $id): bool
{
    $all = get_appointments();
    $filtered = array_values(array_filter($all, fn($r) => ($r['id'] ?? '') !== $id));
    if (count($filtered) === count($all)) {
        return false;
    }
    return write_json_store('appointments.json', $filtered);
}

function find_appointments_by_query(string $query): array
{
    $q = trim($query);
    if ($q === '') {
        return [];
    }
    $qUpper = strtoupper($q);
    $qDigits = normalize_bd_phone($q);
    $all = get_appointments();
    $matches = [];
    foreach ($all as $row) {
        $codeMatch = strtoupper((string) ($row['serial_code'] ?? '')) === $qUpper;
        $phoneMatch = $qDigits !== '' && str_contains((string) ($row['phone'] ?? ''), $qDigits);
        if ($codeMatch || $phoneMatch) {
            $matches[] = $row;
        }
    }
    return $matches;
}

function get_messages(): array
{
    return read_json_store('messages.json', []);
}

function create_message(array $input): array
{
    $msgs = get_messages();
    $rec = [
        'id'         => uniqid('msg_', true),
        'name'       => trim((string) ($input['name'] ?? '')),
        'phone'      => normalize_bd_phone((string) ($input['phone'] ?? '')),
        'subject'    => trim((string) ($input['subject'] ?? '')),
        'message'    => trim((string) ($input['message'] ?? '')),
        'read'       => false,
        'created_at' => date('c'),
    ];
    array_unshift($msgs, $rec);
    write_json_store('messages.json', $msgs);
    return $rec;
}
