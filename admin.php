<?php
require_once "User.php";

class Admin extends User {

    // polymorphism (override)
    public function getRole(){
        return "Admin";
    }

    // method khusus admin
    public function manageUser(){
        return "Admin dapat mengelola user.";
    }
}
?>
