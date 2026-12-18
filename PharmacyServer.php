<?php
/** CIS 344 — Pharmacy Portal 2.0 controller and router. */
require_once __DIR__ . '/PharmacyDatabase.php';
require_once __DIR__ . '/templates/_helpers.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';
        $routes = ['home', 'addPrescription', 'viewPrescription', 'viewInventory',
            'addUser', 'patientHistory', 'lowStock', 'processSale'];
        if (!is_string($action) || !in_array($action, $routes, true)) {
            $action = 'home';
        }

        try {
            if ($this->isPost()) {
                $token = $_POST['csrf_token'] ?? '';
                if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                    throw new InvalidArgumentException('Please reload the form and try again.');
                }
            }
            switch ($action) {
                case 'addPrescription': $this->addPrescription(); break;
                case 'viewPrescription': $this->viewPrescriptions(); break;
                case 'viewInventory': $this->viewInventory(); break;
                case 'addUser': $this->addUser(); break;
                case 'patientHistory': $this->patientHistory(); break;
                case 'lowStock': $this->lowStock(); break;
                case 'processSale': $this->processSale(); break;
                default: $this->home();
            }
        } catch (InvalidArgumentException | DomainException $error) {
            http_response_code(400);
            $message = $error->getMessage();
            include __DIR__ . '/templates/error.php';
        } catch (Throwable $error) {
            error_log($error->getMessage());
            http_response_code(500);
            $message = 'Unable to complete the request. Check the server configuration and try again.';
            include __DIR__ . '/templates/error.php';
        }
    }

    private function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    private function inputInt(array $input, string $key, int $min = 1): int
    {
        $value = filter_var($input[$key] ?? null, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => $min, 'max_range' => 2147483647]]);
        if ($value === false) {
            throw new InvalidArgumentException('Enter a valid whole number for ' . str_replace('_', ' ', $key) . '.');
        }
        return $value;
    }

    private function postText(string $key): string
    {
        $value = $_POST[$key] ?? '';
        if (!is_string($value)) {
            throw new InvalidArgumentException('Invalid form input.');
        }
        return trim($value);
    }

    private function redirect(string $action, string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: index.php?action=' . $action, true, 303);
        exit;
    }

    /** Provided homepage route. */
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    /** Provided prescription listing example. */
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    private function addPrescription(): void
    {
        if (!$this->isPost()) {
            include __DIR__ . '/templates/addPrescription.php';
            return;
        }
        $id = $this->db->addPrescription(
            $this->postText('patient_username'),
            $this->inputInt($_POST, 'medication_id'),
            $this->postText('dosage_instructions'),
            $this->inputInt($_POST, 'quantity')
        );
        $this->redirect('viewPrescription', 'Prescription #' . $id . ' created successfully.');
    }

    private function viewInventory(): void
    {
        $inventory = $this->db->medicationInventory();
        include __DIR__ . '/templates/viewInventory.php';
    }

    private function addUser(): void
    {
        if (!$this->isPost()) {
            include __DIR__ . '/templates/addUser.php';
            return;
        }
        $id = $this->db->addUser($this->postText('user_name'),
            $this->postText('contact_info'), $this->postText('user_type'));
        $this->redirect('addUser', 'User #' . $id . ' created successfully.');
    }

    private function patientHistory(): void
    {
        $patientId = null;
        $history = null;
        if (array_key_exists('patient_id', $_GET)) {
            $patientId = $this->inputInt($_GET, 'patient_id');
            $history = $this->db->getPatientPrescriptionHistory($patientId);
        }
        include __DIR__ . '/templates/patientHistory.php';
    }

    private function lowStock(): void
    {
        $threshold = array_key_exists('threshold', $_GET)
            ? $this->inputInt($_GET, 'threshold', 0) : 10;
        $inventory = $this->db->getLowStockMedications($threshold);
        include __DIR__ . '/templates/lowStock.php';
    }

    private function processSale(): void
    {
        if (!$this->isPost()) {
            include __DIR__ . '/templates/processSale.php';
            return;
        }
        $this->db->processSale($this->inputInt($_POST, 'prescription_id'),
            $this->inputInt($_POST, 'quantity_sold'));
        $this->redirect('processSale', 'Sale processed successfully. Inventory updated.');
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
try {
    $portal = new PharmacyPortal();
    $portal->handleRequest();
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    $action = 'home';
    $message = 'Could not connect to the database. Start MySQL and confirm the database setup.';
    include __DIR__ . '/templates/error.php';
}
