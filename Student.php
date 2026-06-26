<?php

require 'db.php'; // tatawagin ang database parameters

class Student {
    private $db; // ito ang database variable

    public function __construct() { // Kelangan dalawang underscore __
        $this->db = (new Database())->connect(); // ito ang database connection
    }

    public function store($name, $course, $age) { // function para magsave na may 3 parameters

        // sa baba ang query para makapag save sauluin maigi ang syntax
        // INSERT INTO student (name, course, age) VALUES (?, ?, ?)

        // ito naman ang php code para makapag save
        $stmt = $this->db->prepare("INSERT INTO student (name, course, age) VALUES (?, ?, ?) ");

        // bind_param magbibigay ng value sa question mark; 
        // ito din ay para sa secuirty ma avoid ang sql injection
        $stmt->bind_param("ssi", $name, $course, $age);

        // $stmt->execute() ito naman ay tinatawag para pagahin ang code above
        if ($stmt->execute()) { // Nagsasabi if success or failed ung insert 
            // if nagsave ito ang babasahin
            echo 'saved'; 
        } else {
            // if error ito ang babasahin
            echo "Execute Error: " . $stmt->error;
        }
    }

}