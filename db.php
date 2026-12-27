<?php
/**
 * Shared SQLite database layer (with automatic JSON fallback)
 * File: data/registrations.db
 */

function getDataDir(): string {
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    return $dir;
}

function getPdo(): ?PDO {
    static $pdo = null;
    static $checked = false;
    if ($checked) return $pdo;
    $checked = true;

    if (!extension_loaded('pdo_sqlite')) {
        return null;
    }

    try {
        $dbFile = getDataDir() . '/registrations.db';
        $pdo = new PDO('sqlite:' . $dbFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $pdo->exec('
            CREATE TABLE IF NOT EXISTS registrations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ref_id TEXT NOT NULL UNIQUE,
                submitted_at TEXT NOT NULL,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT NOT NULL,
                dob TEXT NOT NULL,
                gender TEXT NOT NULL,
                blood_group TEXT,
                usn TEXT NOT NULL,
                program TEXT NOT NULL,
                semester TEXT NOT NULL,
                college TEXT NOT NULL,
                cgpa TEXT NOT NULL,
                track TEXT NOT NULL,
                mode TEXT NOT NULL,
                skills TEXT,
                city TEXT NOT NULL,
                address TEXT NOT NULL,
                sop TEXT NOT NULL
            )
        ');
        return $pdo;
    } catch (Throwable $e) {
        $pdo = null;
        return null;
    }
}

function getStorageEngine(): string {
    return getPdo() ? 'SQLite (data/registrations.db)' : 'JSON (data/submissions.json)';
}

function insertSubmission(array $r): bool {
    $skillsStr = is_array($r['skills'] ?? null) ? implode(', ', $r['skills']) : (string)($r['skills'] ?? '');
    $pdo = getPdo();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO registrations
                (ref_id, submitted_at, full_name, email, phone, dob, gender, blood_group, usn, program, semester, college, cgpa, track, mode, skills, city, address, sop)
                VALUES
                (:ref_id, :submitted_at, :full_name, :email, :phone, :dob, :gender, :blood_group, :usn, :program, :semester, :college, :cgpa, :track, :mode, :skills, :city, :address, :sop)
            ');
            return $stmt->execute([
                ':ref_id'       => $r['ref_id'],
                ':submitted_at' => $r['submitted_at'],
                ':full_name'    => $r['full_name'],
                ':email'        => $r['email'],
                ':phone'        => $r['phone'],
                ':dob'          => $r['dob'],
                ':gender'       => $r['gender'],
                ':blood_group'  => $r['blood_group'],
                ':usn'          => $r['usn'],
                ':program'      => $r['program'],
                ':semester'     => $r['semester'],
                ':college'      => $r['college'],
                ':cgpa'         => $r['cgpa'],
                ':track'        => $r['track'],
                ':mode'         => $r['mode'],
                ':skills'       => $skillsStr,
                ':city'         => $r['city'],
                ':address'      => $r['address'],
                ':sop'          => $r['sop'],
            ]);
        } catch (Throwable $e) {
            // fall through to JSON
        }
    }

    // Fallback JSON store
    $file = getDataDir() . '/submissions.json';
    if (!is_writable(getDataDir())) return false;
    $existing = [];
    if (file_exists($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) $existing = $decoded;
    }
    $r['skills'] = $skillsStr;
    $existing[] = $r;
    return @file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
}

function getAllSubmissions(): array {
    $pdo = getPdo();
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM registrations ORDER BY id DESC');
            return $stmt->fetchAll();
        } catch (Throwable $e) {
            // fall through
        }
    }
    $file = getDataDir() . '/submissions.json';
    if (!file_exists($file)) return [];
    $decoded = json_decode((string)file_get_contents($file), true);
    if (!is_array($decoded)) return [];
    return array_reverse($decoded);
}

function deleteSubmissionByRef(string $refId): bool {
    $pdo = getPdo();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare('DELETE FROM registrations WHERE ref_id = :ref_id');
            return $stmt->execute([':ref_id' => $refId]);
        } catch (Throwable $e) {
            // fall through
        }
    }
    $file = getDataDir() . '/submissions.json';
    if (!file_exists($file)) return false;
    $decoded = json_decode((string)file_get_contents($file), true);
    if (!is_array($decoded)) return false;
    $filtered = array_values(array_filter($decoded, fn($row) => ($row['ref_id'] ?? '') !== $refId));
    return @file_put_contents($file, json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
}
