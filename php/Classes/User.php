<?php

include 'Post.php';
class User
{
    protected int $id;
    protected string $username;
    protected string $email;
    protected string $password;
    protected DateTime  $creation_date;
    protected DateTime  $lastLogin;
    protected string $bio;
    protected string $img_url;

    public function __construct($id, $username, $email, $password, $creation_date, $lastLogin, $bio, $img_url)
    {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->creation_date = $creation_date;
        $this->lastLogin = $lastLogin;
        $this->bio = $bio;
        $this->img_url = $img_url;
    }
    
}

class BasicUser extends User
{
    private string $role = 'basic';
    private int $uploadCount;
    private int $maxUploadCount = 10;
    
}
class ProUser extends User {
    private DateTime $sub_start;
    private DateTime $sub_end;
}
class Moderator extends User{}
class Administrator extends User{}
