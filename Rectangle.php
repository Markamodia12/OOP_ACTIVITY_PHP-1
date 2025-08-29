<?php

class Rectangle {
    private $width;
    private $height;
    
    public function __construct($width = 1.0, $height = 1.0) {
        $this->width = (double)$width;
        $this->height = (double)$height;
    }
    
    public function getWidth() {
        return $this->width;
    }
    
    public function getHeight() {
        return $this->height;
    }
    
    public function setWidth($width) {
        $this->width = (double)$width;
    }
    
    public function setHeight($height) {
        $this->height = (double)$height;
    }
    
    public function getArea() {
        return $this->width * $this->height;
    }
    
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
    
    public function displayInfo() {
        echo "<strong>Rectangle Information:</strong><br>";
        echo "Width: " . $this->width . "<br>";
        echo "Height: " . $this->height . "<br>";
        echo "Area: " . $this->getArea() . "<br>";
        echo "Perimeter: " . $this->getPerimeter() . "<br><br>";
    }
}

if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    echo "<h2>Testing Rectangle Class:</h2>";
    
    $rect1 = new Rectangle();
    echo "<h3>Rectangle 1 (default):</h3>";
    $rect1->displayInfo();
    
    $rect2 = new Rectangle(5.0, 3.0);
    echo "<h3>Rectangle 2 (5.0 x 3.0):</h3>";
    $rect2->displayInfo();
    
    $rect3 = new Rectangle(7.5, 4.2);
    echo "<h3>Rectangle 3 (7.5 x 4.2):</h3>";
    $rect3->displayInfo();
}

?>
