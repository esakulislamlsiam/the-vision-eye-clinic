<?php
declare(strict_types=1);

/**
 * Atomic File-Locked JSON Persistence for Appointments & Contact Messages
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
    $fp = @fopen($path, 'rb');
    if ($fp === false) {
        return $default;
    }
    try {
        if (!flock($fp, LOCK_SH)) {
            return $default;
        }
        $raw = stream_get_contents($fp);
        if ($raw === false || trim($raw) === '') {
            return $default;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : $default;
    } finally {
        @flock($fp, LOCK_UN);
        @fclose($fp);
    }
}

/**
 * Runs read-modify-write inside a single exclusive file lock so concurrent requests never generate duplicate tokens.
 */
function mutate_json_store(string $file, callable $mutator, array $default = []): mixed
{
    $path = storage_path($file);
    $fp = @fopen($path, 'c+b');
    if ($fp === false) {
        throw new RuntimeException('Unable to open storage file.');
    }

    try {
        if (!flock($fp, LOCK_EX)) {
            throw new RuntimeException('Unable to lock storage file.');
        }

        rewind($fp);
        $raw = stream_get_contents($fp);
        $data = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : $default;
        if (!is_array($data)) {
            $data = $default;
        }

        $result = $mutator($data);
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($encoded === false) {
            throw new RuntimeException('JSON encoding failed.');
        }

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $encoded);
        fflush($fp);

        return $result;
    } finally {
        @flock($fp, LOCK_UN);
        @fclose($fp);
    }
}

function get_appointments(): array
{
    return read_json_store('appointments.json', []);
}

function next_serial_for_date_in_list(array $all, string $date, string $chamber): int
{
    $maxToken = 0;
    foreach ($all as $item) {
        if (($item['date'] ?? '') === $date && ($item['chamber'] ?? '') === $chamber && ($item['status'] ?? '') !== 'cancelled') {
            $tok = (int) ($item['token_number'] ?? 0);
            if ($tok > $maxToken) {
                $maxToken = $tok;
            }
        }
    }
    return $maxToken + 1;
}

function create_appointment(array $input): array
{
    return mutate_json_store('appointments.json', static function (array &$all) use ($input): array {
        $date = (string) ($input['date'] ?? date('Y-m-d'));
        $chamber = (($input['chamber'] ?? 'dinajpur') === 'saidpur') ? 'saidpur' : 'dinajpur';
        $token = next_serial_for_date_in_list($all, $date, $chamber);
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
        return $record;
    }, []);
}

function update_appointment_status(string $id, string $status): bool
{
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
        return false;
    }

    return (bool) mutate_json_store('appointments.json', static function (array &$all) use ($id, $status): bool {
        foreach ($all as &$row) {
            if (($row['id'] ?? '') === $id) {
                $row['status'] = $status;
                return true;
            }
        }
        return false;
    }, []);
}

function delete_appointment(string $id): bool
{
    return (bool) mutate_json_store('appointments.json', static function (array &$all) use ($id): bool {
        $before = count($all);
        $all = array_values(array_filter($all, static fn($r) => ($r['id'] ?? '') !== $id));
        return count($all) < $before;
    }, []);
}

/**
 * Exact search only: full 11-digit BD mobile number OR full serial code (e.g. TVD-261220-01).
 * Partial digits never expose other patients' records.
 */
function find_appointments_by_query(string $query): array
{
    $q = trim($query);
    if ($q === '') {
        return [];
    }

    $qUpper = strtoupper($q);
    $isFullCode = (bool) preg_match('/^TV[DS]-\d{6}-\d{2,}$/', $qUpper);
    $isFullPhone = is_valid_bd_phone($q);
    $normalizedPhone = $isFullPhone ? normalize_bd_phone($q) : '';

    if (!$isFullCode && !$isFullPhone) {
        return [];
    }

    $all = get_appointments();
    $matches = [];
    foreach ($all as $row) {
        if ($isFullCode && strtoupper((string) ($row['serial_code'] ?? '')) === $qUpper) {
            $matches[] = $row;
            continue;
        }
        if ($isFullPhone && ($row['phone'] ?? '') === $normalizedPhone) {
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
    return mutate_json_store('messages.json', static function (array &$msgs) use ($input): array {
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
        return $rec;
    }, []);
}
