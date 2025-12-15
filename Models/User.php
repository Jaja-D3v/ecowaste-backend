<?php
class UserModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    } 

    // pang fetch ng user by email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // para sa fetch ng user by id
      public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // para sa register user
    public function registerUser($fullName, $email, $password, $contact, $address,$role = 'user', $status = 'pending') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (full_name, email, password, phone, address, role, status) VALUES (:full_name, :email, :password, :phone, :address, :role, :status)");
        $stmt->bindParam(':full_name', $fullName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':phone', $contact);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    //para sa update user info
    public function updateUserInfo($id, $fullName, $phone, $address) {
        $stmt = $this->db->prepare("
            UPDATE users SET
                full_name = :full_name,
                phone = :phone,
                address = :address,
                updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->bindParam(':full_name', $fullName);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    //para sa update password
    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare("
            UPDATE users SET
                password = :password,
                updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

   // para sa log update history
    public function logUpdateHistory($userId, $field, $oldValue, $newValue, $updatedBy) {
        $stmt = $this->db->prepare("
            INSERT INTO user_update_history
            (user_id, field_name, old_value, new_value, updated_by)
            VALUES
            (:user_id, :field_name, :old_value, :new_value, :updated_by)
        ");

        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':field_name', $field);
        $stmt->bindParam(':old_value', $oldValue);
        $stmt->bindParam(':new_value', $newValue);
        $stmt->bindParam(':updated_by', $updatedBy);

        return $stmt->execute();
    }


}