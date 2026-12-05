<?php

// Item.php is a class represents one record of the table items

//===============================
class Item{
    // Attributes
    private $id;
    private $name;
    private $category;
    private $type;      // Lost or Found
    private $location;
    private $date;
    private $image;
    private $description;
    private $status;  // Active or Returned
    private $userId;

    // Constructor
    public function __construct($id,$name,$category,$type,$location,$date,$image,$description,$status)
    {
        $this->id = $id;
        $this->name = $name;
        $this->category = $category;
        $this->type = $type;
        $this->location = $location;
        $this->date = $date;
        $this->image = $image;
        $this->description = $description;
        $this->status = $status;
    }
    // Getter methods
    public function getId(){return $this->id;}
    public function getName() {return $this->name;}
    public function getCategory(){return $this->category;}
    public function getType(){return $this->type;}
    public function getLocation(){return $this->location;}
    public function getDate(){return $this->date;}
    public function getImage(){return $this->image;}
    public function getDescription(){return $this->description;}
    public function getStatus(){return $this->status;}
    public function getUserId(){return $this->userId;}

    //Setter methods
    public function setName($name){$this->name = $name;}
    public function setLocation($location){$this->location = $location;}
    public function setDescription($description){$this->description = $description;}
    public function setStatus($status){$this->status = $status;}

    // true when the item is returned to its owner
    public function isReturned(){
        return $this->status === "Returned";
    }

    // Turns 2026-12-03 into "3 Dec 2026"
    public function getFormattedDate(){
        return date("j M Y", strtotime($this->date));
    }

}
