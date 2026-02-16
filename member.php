<?php
require_once "User.php";

class Member extends User {

    // polymorphism (override)
    public function getRole(){
        return "Member";
    }

    // method khusus member
    public function viewProfile(){
        return "Member melihat profil.";
    }
}
?>
