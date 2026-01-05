<?php
require_once 'php/Classes/User.php';
require_once 'php/Classes/Post.php';
require_once 'php/Classes/Comment.php';



class UserManager
{
    private array $users = [];
    private array $current_user = [];
    public bool $loginStatus;
    public function login($email, $password)
    {
        foreach ($this->users as $user) {
            if ($user['email'] == $email && $user['password'] == $password) {
                $loginStatus = true;
                return $user['id'];
            }
        }
    }
    public function logout($user_id)
    {
        foreach ($this->users as $user) {
            if ($user['id'] == $user_id) {
                $this->loginStatus = false;
                $this->current_user = [];
            }
        }
    }
    public function addUser(User $user)
    {
        $this->users[] = $user;
    }
    public function getUsers()
    {
        return $this->users;
    }
    public function deleteUser($user_id)
    {
        foreach ($this->users as $user) {
            if ($user['id'] == $user_id) {
                unset($user);
                $this->users = array_values($this->users);
            }
        }
    }
}
class PostManager
{
    private array $posts = [];
    public function publishPost($title, $description, $img_url, $user_id, $status, $tag_name)
    {
        $post = new Post($title, $description, $img_url, $user_id, 'publish', $tag_name);
        $this->posts[] = $post;
    }
    public function archivePost($post_id)
    {
        foreach ($this->posts as $post) {
            if ($post_id == $post['id']) {
                $post['status'] = 'archive';
            }
        }
    }
    public function getPosts()
    {
        return $this->posts;
    }
    public function addComment() {}
}
class CommentManager
{
    private array $comments = [];
    private array $archivedComments = [];

    public function addComment()
    {
        // $comment = new Comment();
        // $this->comments = $comment;

    }
}
