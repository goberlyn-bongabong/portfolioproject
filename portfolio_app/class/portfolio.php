<?php
class Profile {
    private $conn;
    public $profile_data;
    public $contact_data;
    public $skills_data;

    public function __construct($db) {
        $this->conn = $db;
        
        // Default fallback array for About Me
        $this->profile_data = [
            'full_name' => 'Goberlyn B. Bongabong',
            'age' => '21',
            'course_year' => 'BSCS - 3A',
            'occupation' => 'Student'
        ];

        // Default fallback array for Contact
        $this->contact_data = [
            'email' => 'goberlynbongs2004@gmail.com',
            'phone_number' => '09368529321'
        ];

        $this->fetchProfile();
        $this->fetchContact();
        $this->fetchSkills();
    }

    private function fetchProfile() {
        if ($this->conn) {
            try {
                $stmt = $this->conn->query("SELECT * FROM Profiles LIMIT 1");
                if ($stmt) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        $this->profile_data['full_name'] = $row['full_name'] ?? $this->profile_data['full_name'];
                        $this->profile_data['age'] = $row['age'] ?? $this->profile_data['age'];
                        $this->profile_data['course_year'] = $row['course_year'] ?? $this->profile_data['course_year'];
                        $this->profile_data['occupation'] = $row['occupation'] ?? ($row['job_title'] ?? $this->profile_data['occupation']);
                    }
                }
            } catch (Exception $e) {
                // Uses fallback silently if table/columns don't exist yet
            }
        }
    }

    private function fetchContact() {
        if ($this->conn) {
            try {
                $stmt = $this->conn->query("SELECT * FROM Contacts LIMIT 1");
                if ($stmt) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        $this->contact_data['email'] = $row['email'] ?? $this->contact_data['email'];
                        $this->contact_data['phone_number'] = $row['phone_number'] ?? ($row['mobile'] ?? $this->contact_data['phone_number']);
                    }
                }
            } catch (Exception $e) {
                // Uses fallback silently if Contacts table isn't created yet
            }
        }
    }

    private function fetchSkills() {
        if ($this->conn) {
            try {
                // Default fallback array just in case
                $this->skills_data = [
                    ['category' => 'Programming', 'details' => 'PHP, Python, JavaScript (Basic)'],
                    ['category' => 'Databases', 'details' => 'MariaDB, MySQL, XAMPP, phpMyAdmin, SQL Queries'],
                    ['category' => 'Web & Design', 'details' => 'HTML, CSS, Visual Studio Code, Git, Responsive Layouts']
                ];

                $stmt = $this->conn->query("SELECT * FROM Skills LIMIT 1");
                if ($stmt) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        $this->skills_data = [
                            ['category' => 'Programming', 'details' => $row['programming'] ?? ($row['Programming'] ?? $this->skills_data[0]['details'])],
                            ['category' => 'Databases', 'details' => $row['databases'] ?? ($row['Databases'] ?? $this->skills_data[1]['details'])],
                            ['category' => 'Web & Design', 'details' => $row['web_design'] ?? ($row['Web_Design'] ?? $this->skills_data[2]['details'])]
                        ];
                    }
                }
            } catch (Exception $e) {
                // Uses fallback silently
            }
        }  
    }

    // --- ADD THIS METHOD HERE TO SAVE CHANGES FROM THE CMS FORM ---
    public function updatePortfolio($data) {
        if (!$this->conn) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            // 1. Update Profiles table (Assuming a single record row or ID = 1)
            $stmt1 = $this->conn->prepare("UPDATE Profiles SET full_name = ?, age = ?, course_year = ?, occupation = ? LIMIT 1");
            $stmt1->execute([
                $data['full_name'], 
                $data['age'], 
                $data['course_year'], 
                $data['occupation']
            ]);

            // 2. Update Contacts table
            $stmt2 = $this->conn->prepare("UPDATE Contacts SET email = ?, phone_number = ? LIMIT 1");
            $stmt2->execute([
                $data['email'], 
                $data['phone_number']
            ]);

            // 3. Update Skills table
            $stmt3 = $this->conn->prepare("UPDATE Skills SET programming = ?, databases = ?, web_design = ? LIMIT 1");
            $stmt3->execute([
                $data['programming'], 
                $data['databases'], 
                $data['web_design']
            ]);

            $this->conn->commit();
            return true;

                   } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>