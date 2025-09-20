<?php

class Movie {
    private $title;
    private $availableCopies;

    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    // Get the Tittle
    public function getTitle() {
        return $this->title;
    }

    // Get avilable copy of movies 
    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    // Sale movies
    public function rentMovie() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
        } else {
            echo "No copies available for {$this->title}" . PHP_EOL;
        }
    }

    // return to the movies
    public function returnMovie() {
        $this->availableCopies++;
    }
}

class Customer {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    // get the customer name
    public function getName() {
        return $this->name;
    }

    // sale movies
    public function rentMovie(Movie $movie) {
        $movie->rentMovie();
    }

    // return movie
    public function returnMovie(Movie $movie) {
        $movie->returnMovie();
    }
}

// Usage:

// Create 2 movies
$movie1 = new Movie("Inception", 4);
$movie2 = new Movie("Interstellar", 2);

// Create 2 customers
$customer1 = new Customer("Alice");
$customer2 = new Customer("Bob");

// Apply rentMovie method to each customer
$customer1->rentMovie($movie1);
$customer2->rentMovie($movie2);

// Print Available Copies
echo "<h2>Available Copies of '{$movie1->getTitle()}' : {$movie1->getAvailableCopies()}</h2>" . PHP_EOL;
echo "<h2>Available Copies of '{$movie2->getTitle()}' : {$movie2->getAvailableCopies()}</h2>" . PHP_EOL;

?>
