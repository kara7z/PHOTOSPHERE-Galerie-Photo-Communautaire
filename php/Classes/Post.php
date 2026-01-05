<?php
class Post
{
    private int $id;
    private string $title;
    private string $description;
    private string $img_url;
    private int  $likeCount=0;
    private int $view_count=0;
    private ?DateTime  $publish_date=null;
    private ?DateTime  $update_date=null;
    private int $user_id;
    private string $status;
    private string $img_size ='';
    private string $img_width ='';
    private string $img_height='';
    private int $tag_name;



    public function __construct($title,$description,$img_url,$user_id,$status,$tag_name)
    {
        $this->title = $title;
        $this->description = $description;
        $this->img_url = $img_url;
        $this->user_id= $user_id;
        $this->publish_date = $publish_date ?? new DateTime();
        $this->update_date = $update_date ?? new DateTime();
        $this->status= $status;
        $this->tag_name= $tag_name;

    }


}


?>