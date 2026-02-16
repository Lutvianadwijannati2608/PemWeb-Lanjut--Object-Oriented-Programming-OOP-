<?php

abstract class User {

    protected $username;
    private $password; // encapsulation

    // constructor
    public function __construct($username, $password){
        $this->username = $username;
        $this->setPassword($password);
    }

    // setter
    public function setPassword($password){
        $this->password = $password;
    }

    // getter
    public function getPassword(){
        return $this->password;
    }

    // method login (polymorphism call getRole)
    public function login(){
        return "Login berhasil sebagai " . $this->getRole();
    }

    // abstract method
    abstract public function getRole();
    }
?>
