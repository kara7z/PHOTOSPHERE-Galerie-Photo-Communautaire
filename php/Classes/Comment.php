<?php
class Comment{
    private int $id;
    private string $content;
    private DateTime $creation_date;
    private DateTime $update_date;
    private bool $isArchive = false;

    public function __construct($id,$content,$creation_date){
        $this->id = $id;
        $this->content = $content;
        $this->creation_date = $creation_date;
    }
}










?>