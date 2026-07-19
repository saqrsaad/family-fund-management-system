<?php
// models/MemberModel.php
require_once __DIR__ . '/../config/database.php';

class MemberModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addMember($data) {

        $sql = "INSERT INTO members (
            full_name, birth_date, national, national_id, marital_status,
            street, city, postal_code, country,
            phone_primary, phone_secondary, email,
            education_level, employment_status,employer_name ,monthly_income,
            declaration_accepted, submission_date, status
        ) VALUES (
            :full_name, :birth_date, :national, :national_id, :marital_status,
            :street, :city, :postal_code, :country,
            :phone_primary, :phone_secondary, :email,
            :education_level, :employment_status,:employer_name , :monthly_income,
            :declaration_accepted, :submission_date, :status
        )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':full_name'            => $data['full_name'],
            ':birth_date'           => $data['birth_date'],
            ':national'             => $data['national'],
            ':national_id'          => $data['national_id'],
            ':marital_status'       => $data['marital_status'],

            ':street'               => $data['street'],
            ':city'                 => $data['city'],
            ':postal_code'          => $data['postal_code'],
            ':country'              => $data['country'],

            ':phone_primary'        => $data['phone_primary'],
            ':phone_secondary'      => $data['phone_secondary'],
            ':email'                => $data['email'],

            ':education_level'      => $data['education_level'],
            ':employment_status'    => $data['employment_status'],
            ':employer_name'    => $data['employer_name'],

            ':monthly_income'       => $data['monthly_income'],

            ':declaration_accepted' => $data['declaration_accepted'],
            ':submission_date'      => date('Y-m-d H:i:s'),
            ':status'               => 'pending'
        ]);
          if ($success) {
        return $this->conn->lastInsertId(); // ← إعادة ID العضو الجديد
    }
    return false;
    }
    
}
?>
