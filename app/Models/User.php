<?php

class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    /* ==================================================
       LOGIN (ambil user berdasarkan username saja)
       ================================================== */
    public function login($username)
    {
        $sql = "SELECT * FROM $this->table WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc(); // return data user jika ada
    }

    /* ==================================================
       CEK USER (untuk forgot password)
       ================================================== */
    public function checkUser($username)
    {
        $sql = "SELECT * FROM $this->table WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /* ==================================================
       RESET PASSWORD (hash password)
       ================================================== */
    public function resetPassword($username, $newPassword)
    {
        $sql = "UPDATE $this->table SET password = ? WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $newPassword, $username);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }


    
}
